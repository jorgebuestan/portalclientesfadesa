<?php

namespace App\Http\Controllers;

use Hydrat\Laravel2FA\Controllers\TwoFactorAuthController as TwoFactorAuthControllerAlias;

class TwoFactorAuthController extends TwoFactorAuthControllerAlias
{
    /**
     * Get the redirect path after successful login.
     *
     * @return string
     */
    protected function redirectPath()
    {
        return route('index');
    }
}
