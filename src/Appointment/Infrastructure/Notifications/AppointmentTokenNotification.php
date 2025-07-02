<?php

namespace Src\Appointment\Infrastructure\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class AppointmentTokenNotification extends Notification
{
    protected string $token;
    protected array $details;

    public function __construct(string $token, array $details)
    {
        $this->token = $token;
        $this->details = $details;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Código de confirmación de turno')
            ->greeting('Hola ' . $notifiable->name)
            ->line('📝 Tu código de confirmación es: **' . $this->token . '**')
            ->line('📍 Localidad: ' . $this->details['localidad'])
            ->line('🚪 Andén: ' . $this->details['anden'])
            ->line('🕒 Hora del turno: ' . $this->details['hora'])
            ->line('🔗 Recuerda notificar al transportista que debe ingresar sus datos en el siguiente enlace:')
            ->action('Formulario del Transportista', 'https://portalclientesfadesa.com/transportist/create')
            ->line('⚠️ Si no solicitaste este turno, puedes ignorar este mensaje.');
    }
}
