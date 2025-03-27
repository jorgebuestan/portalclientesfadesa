<?php

namespace Src\Users\Infrastructure\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Hydrat\Laravel2FA\Notifications\TwoFactorToken;

class TwoFactorTokenNew extends TwoFactorToken
{

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Tu código de dos factores.')
            ->greeting('¡Hola!')
            ->line('Tu código de dos factores es ' . $this->token)
            // ->action('Verifica aquí', route('auth.2fa.index'))
            ->line("Este código expirará en" . config('laravel-2fa.options.token_lifetime') . "  minutos")
            ->line('Si no has intentado iniciar sesión, por favor cambia tu contraseña inmediatamente.');
    }

}
