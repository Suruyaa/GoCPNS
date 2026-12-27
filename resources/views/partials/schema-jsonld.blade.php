@php
    $schemaList = $schemas ?? ($jsonLd ?? []);
    if (!empty($schemaList) && isset($schemaList['@context'])) {
        $schemaList = [$schemaList];
    }
@endphp

@foreach ($schemaList as $schemaItem)
    @if (is_array($schemaItem) && !empty($schemaItem))
        <script type="application/ld+json">{!! json_encode($schemaItem, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    @endif
@endforeach
