<?php

namespace App\Services;

use App\Models\LibraryResource;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpKernel\Exception\HttpException;

class LibraryFileService
{
    /**
     * Strict allowlist of safe document, video, image, and archive MIME types.
     * Executables and active script/web formats are permanently excluded.
     *
     * @var list<string>
     */
    public const ALLOWED_MIME_TYPES = [
        'application/pdf',
        'video/mp4',
        'video/x-matroska',
        'video/webm',
        'audio/mpeg',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'application/vnd.ms-powerpoint',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-excel',
        'image/jpeg',
        'image/png',
        'image/webp',
        'text/plain',
        'application/rtf',
        'text/rtf',
        'application/zip',
        'application/x-rar-compressed',
        'application/vnd.rar',
    ];

    /**
     * Inline-viewable MIME types (rendered in browser PDF/video/image viewer).
     *
     * @var list<string>
     */
    public const INLINE_MIME_TYPES = [
        'application/pdf',
        'video/mp4',
        'video/x-matroska',
        'video/webm',
        'audio/mpeg',
        'image/jpeg',
        'image/png',
        'image/webp',
        'text/plain',
    ];

    /**
     * Extensions that must NEVER be resolved or served under any circumstance.
     *
     * @var list<string>
     */
    public const FORBIDDEN_EXTENSIONS = [
        'exe', 'bat', 'cmd', 'com', 'msi', 'dll', 'sh', 'bash',
        'php', 'phtml', 'phar', 'js', 'mjs', 'html', 'htm', 'svg',
    ];

    /**
     * Resolve a DB-registered LibraryResource strictly inside CPNS_SOURCE_DIR.
     */
    public function resolveSafePath(LibraryResource $resource): string
    {
        if (! $resource->is_published) {
            throw new HttpException(404, 'Berkas arsip tidak tersedia.');
        }

        if (! in_array($resource->mime_type, self::ALLOWED_MIME_TYPES, true)) {
            throw new HttpException(403, 'Tipe berkas tidak diizinkan untuk disajikan.');
        }

        $relativePath = (string) $resource->relative_path;

        if ($relativePath === '' || str_contains($relativePath, "\0")) {
            throw new HttpException(403, 'Path berkas tidak valid.');
        }

        $normalized = str_replace('\\', '/', $relativePath);
        if (str_starts_with($normalized, '/') || preg_match('#(^|/)\.\.(/|$)#', $normalized) === 1) {
            throw new HttpException(403, 'Akses path tidak diizinkan.');
        }

        $ext = strtolower(pathinfo($normalized, PATHINFO_EXTENSION));
        if ($ext !== '' && in_array($ext, self::FORBIDDEN_EXTENSIONS, true)) {
            throw new HttpException(403, 'Ekstensi berkas diblokir demi keamanan.');
        }

        $sourceDir = (string) config('gocpns.source_dir', storage_path('cpns-source'));
        $realBase = $sourceDir !== '' ? realpath($sourceDir) : false;
        if ($realBase === false || ! is_dir($realBase)) {
            $fallbackBase = realpath(storage_path('cpns-source'));
            $realBase = ($fallbackBase !== false && is_dir($fallbackBase)) ? $fallbackBase : false;
        }
        if ($realBase === false || ! is_dir($realBase)) {
            throw new HttpException(404, 'Direktori sumber arsip belum terpasang.');
        }

        $candidate = $realBase . DIRECTORY_SEPARATOR . $normalized;
        $realFile = realpath($candidate);

        if ($realFile === false || ! is_file($realFile) || ! is_readable($realFile)) {
            throw new HttpException(404, 'Berkas fisik tidak ditemukan pada arsip.');
        }

        $basePrefix = rtrim($realBase, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        if (! str_starts_with($realFile, $basePrefix)) {
            throw new HttpException(403, 'Akses berkas di luar direktori sumber ditolak.');
        }

        return $realFile;
    }

    /**
     * Check whether the physical file for a registered resource is safely readable on disk.
     */
    public function isAvailable(LibraryResource $resource): bool
    {
        try {
            $this->resolveSafePath($resource);

            return true;
        } catch (HttpException) {
            return false;
        }
    }

    /**
     * Stream a validated library resource with HTTP Range support for MP4/MKV videos and PDFs.
     */
    public function streamResource(LibraryResource $resource, Request $request, bool $forceDownload = false): StreamedResponse
    {
        $realFile = $this->resolveSafePath($resource);
        $fileSize = (int) filesize($realFile);
        $mimeType = $resource->mime_type;

        $safeFilename = preg_replace('/[^A-Za-z0-9._ -]/', '_', basename((string) $resource->original_filename)) ?: 'arsip-cpns';
        $dispositionType = (! $forceDownload && in_array($mimeType, self::INLINE_MIME_TYPES, true))
            ? 'inline'
            : 'attachment';

        $start = 0;
        $end = max(0, $fileSize - 1);
        $status = 200;

        $headers = [
            'Content-Type' => $mimeType,
            'Content-Disposition' => sprintf('%s; filename="%s"', $dispositionType, $safeFilename),
            'Accept-Ranges' => 'bytes',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=3600',
        ];

        $rangeHeader = $request->headers->get('Range');
        if ($fileSize > 0 && is_string($rangeHeader) && preg_match('/bytes=(\d*)-(\d*)/', $rangeHeader, $matches) === 1) {
            $rangeStart = $matches[1] !== '' ? (int) $matches[1] : null;
            $rangeEnd = $matches[2] !== '' ? (int) $matches[2] : null;

            if ($rangeStart === null && $rangeEnd !== null) {
                $start = max(0, $fileSize - $rangeEnd);
                $end = $fileSize - 1;
            } else {
                $start = $rangeStart ?? 0;
                $end = $rangeEnd !== null ? min($rangeEnd, $fileSize - 1) : ($fileSize - 1);
            }

            if ($start > $end || $start >= $fileSize) {
                return new StreamedResponse(static function (): void {}, 416, [
                    'Content-Range' => "bytes */{$fileSize}",
                ]);
            }

            $status = 206;
            $headers['Content-Range'] = "bytes {$start}-{$end}/{$fileSize}";
        }

        $length = $fileSize > 0 ? ($end - $start + 1) : 0;
        $headers['Content-Length'] = (string) $length;

        return new StreamedResponse(static function () use ($realFile, $start, $length): void {
            if ($length <= 0) {
                return;
            }

            $handle = fopen($realFile, 'rb');
            if ($handle === false) {
                return;
            }

            try {
                if ($start > 0) {
                    fseek($handle, $start);
                }

                $remaining = $length;
                $chunkSize = 65536;

                while ($remaining > 0 && ! feof($handle)) {
                    $readLength = min($chunkSize, $remaining);
                    $buffer = fread($handle, $readLength);
                    if ($buffer === false || $buffer === '') {
                        break;
                    }
                    echo $buffer;
                    $remaining -= strlen($buffer);

                    if (connection_aborted() !== 0) {
                        break;
                    }
                }
            } finally {
                fclose($handle);
            }
        }, $status, $headers);
    }
}
