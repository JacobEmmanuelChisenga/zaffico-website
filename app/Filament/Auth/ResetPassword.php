<?php

namespace App\Filament\Auth;

use App\Filament\Auth\Concerns\ThrottlesAdminAuth;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Auth\Pages\PasswordReset\ResetPassword as BaseResetPassword;
use Filament\Support\Enums\Width;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\RateLimiter;

use function Filament\Support\encode_key_segments;

class ResetPassword extends BaseResetPassword
{
    use ThrottlesAdminAuth;

    protected static string $layout = 'filament.layouts.auth';

    public function getMaxWidth(): Width|string|null
    {
        return Width::Large;
    }

    protected function isResetPasswordRateLimited(?string $email): bool
    {
        if (blank($email)) {
            return false;
        }

        $passwordBroker = Filament::getAuthPasswordBroker() ?? config('auth.defaults.passwords');
        $rateLimitingKey = 'filament:auth:reset_password:rate_limit:'.hash('sha256', encode_key_segments($passwordBroker, $email));

        $maxAttempts = (int) config('zaffico.auth.password_reset_max_attempts', 3);
        $decaySeconds = (int) config('zaffico.auth.password_reset_decay_seconds', 600);

        if (RateLimiter::tooManyAttempts($rateLimitingKey, $maxAttempts)) {
            $this->getRateLimitedNotification(new TooManyRequestsException(
                static::class,
                'resetPassword',
                request()->ip(),
                RateLimiter::availableIn($rateLimitingKey),
            ))?->send();

            return true;
        }

        RateLimiter::hit($rateLimitingKey, $decaySeconds);

        return false;
    }
}