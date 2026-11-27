<?php

namespace App\Filament\Auth;

use App\Filament\Auth\Concerns\ThrottlesAdminAuth;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Support\Enums\Width;
use Illuminate\Contracts\Support\Htmlable;

class Login extends BaseLogin
{
    use ThrottlesAdminAuth;

    protected static string $layout = 'filament.layouts.auth';

    public function getMaxWidth(): Width|string|null
    {
        return Width::Large;
    }

    public function getHeading(): string|Htmlable|null
    {
        if (filled($this->userUndertakingMultiFactorAuthentication)) {
            return parent::getHeading();
        }

        return 'Welcome back';
    }

    public function getSubHeading(): string|Htmlable|null
    {
        if (filled($this->userUndertakingMultiFactorAuthentication)) {
            return parent::getSubHeading();
        }

        return 'Use your work email and password to continue.';
    }
}
