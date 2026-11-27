<?php

namespace App\Filament\Auth;

use App\Filament\Auth\Concerns\ThrottlesAdminAuth;
use Filament\Auth\Pages\PasswordReset\RequestPasswordReset as BaseRequestPasswordReset;
use Filament\Support\Enums\Width;
use Illuminate\Contracts\Support\Htmlable;

class RequestPasswordReset extends BaseRequestPasswordReset
{
    use ThrottlesAdminAuth;

    protected static string $layout = 'filament.layouts.auth';

    public function getMaxWidth(): Width|string|null
    {
        return Width::Large;
    }

    public function getHeading(): string|Htmlable|null
    {
        return 'Reset your password';
    }

    public function getSubHeading(): string|Htmlable|null
    {
        return 'We will email you a link to choose a new password.';
    }
}
