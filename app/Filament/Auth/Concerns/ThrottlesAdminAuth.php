<?php

namespace App\Filament\Auth\Concerns;

trait ThrottlesAdminAuth
{
    /**
     * @param  int  $maxAttempts
     * @param  int  $decaySeconds
     * @param  string|null  $method
     * @param  string|null  $component
     */
    protected function rateLimit($maxAttempts, $decaySeconds = 60, $method = null, $component = null)
    {
        $method ??= debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, limit: 2)[1]['function'];

        $configured = match ($method) {
            'authenticate' => [
                (int) config('zaffico.auth.login_max_attempts', 3),
                (int) config('zaffico.auth.login_decay_seconds', 600),
            ],
            'request' => [
                (int) config('zaffico.auth.password_reset_request_max_attempts', 3),
                (int) config('zaffico.auth.password_reset_request_decay_seconds', 600),
            ],
            'resetPassword' => [
                (int) config('zaffico.auth.password_reset_max_attempts', 3),
                (int) config('zaffico.auth.password_reset_decay_seconds', 600),
            ],
            default => null,
        };

        if (is_array($configured)) {
            [$maxAttempts, $decaySeconds] = $configured;
        }

        parent::rateLimit($maxAttempts, $decaySeconds, $method, $component);
    }
}