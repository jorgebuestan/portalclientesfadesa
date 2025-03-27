<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Laravel\Fortify\Fortify;
use Hydrat\Laravel2FA\TwoFactorAuth;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Actions\Fortify\CreateNewUser;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use Illuminate\Support\Facades\RateLimiter;
use Laravel\Fortify\Contracts\LoginResponse;
use Illuminate\Validation\ValidationException;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Hydrat\Laravel2FA\Controllers\TwoFactorAuthController;
use App\Http\Controllers\TwoFactorAuthController as TwoFactorAuthControllerAlias;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->instance(TwoFactorAuthController::class, new TwoFactorAuthControllerAlias());
        $this->app->instance(LoginResponse::class, new class implements LoginResponse
        {
            public function toResponse($request)
            {
                $user = Auth::user() ?? User::find($request->user()->id);
                return TwoFactorAuth::getDriver()->trigger($request, $user);
            }
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        $this->customAutentication();

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())) . '|' . $request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });
    }
    protected function customAutentication()
    {
        Fortify::authenticateUsing(function (Request $request) {
            $field = filter_var($request->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
            $user = User::where($field, $request->email)->first();
            if (!$user) {
                throw ValidationException::withMessages([
                    Fortify::email() => "Usuario no registrado en la base de datos.",
                ]);
            } else if ($user->status != "activo") {
                throw ValidationException::withMessages([
                    Fortify::email() => "Usuario desactivado, contacte con un administrador para tener más información",
                ]);
            } else if (!Hash::check($request->password, $user->password)) {
                throw ValidationException::withMessages([
                    'password' => "Credenciales incorrectas.",
                ]);
            }
            return $user;
        });
        Fortify::registerView(function () {
            return view('auth.register');
        });
        Fortify::loginView(function () {
            return view('auth.login');
        });
    }
}
