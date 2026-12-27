<?php

namespace App\Policies;

use App\Models\QuizAttempt;
use App\Models\User;

class QuizAttemptPolicy
{
    public function view(?User $user, QuizAttempt $attempt): bool
    {
        return $this->owns($user, $attempt);
    }

    public function answer(?User $user, QuizAttempt $attempt): bool
    {
        return $this->owns($user, $attempt);
    }

    public function flag(?User $user, QuizAttempt $attempt): bool
    {
        return $this->owns($user, $attempt);
    }

    public function finish(?User $user, QuizAttempt $attempt): bool
    {
        return $this->owns($user, $attempt);
    }

    private function owns(?User $user, QuizAttempt $attempt): bool
    {
        if ($attempt->user_id !== null) {
            return $user !== null && (int) $user->id === (int) $attempt->user_id;
        }

        $guestTokenHash = request()->attributes->get('guest_token_hash');

        return is_string($attempt->guest_token_hash)
            && $attempt->guest_token_hash !== ''
            && is_string($guestTokenHash)
            && $guestTokenHash !== ''
            && hash_equals($attempt->guest_token_hash, $guestTokenHash);
    }
}
