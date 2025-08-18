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
        $mail = (new MailMessage)
            ->subject('Código de confirmación de turno')
            ->greeting('Hola ' . $notifiable->name)
            ->line('📝 Tu código de confirmación es: **' . $this->token . '**')
            ->line('📍 Localidad: ' . ($this->details['localidad'] ?? '-'))
            ->line('🚪 Andén: ' . ($this->details['anden'] ?? '-'))
            ->line('🕒 Hora del turno: ' . ($this->details['hora'] ?? '-'));

        // → Agrega el detalle de productos si viene
        if (!empty($this->details['products']) && is_array($this->details['products'])) {
            $mail->line('🧾 Detalle de productos:');
            foreach ($this->details['products'] as $idx => $p) {
                $po   = $p['purchase_order'] ?? '-';
                $sku  = $p['sku_customer']   ?? '-';
                $name = $p['name']           ?? '-';
                $qty  = $p['quantity']       ?? '-';
                $unit = $p['unit']           ?? '-';
                $mk   = $p['market']         ?? '-';

                // • Nombre (SKU) — Cantidad Unidad — OC: X — Mercado: Y
                $mail->line(sprintf(
                    '• %s (%s) — %s %s — OC: %s — Mercado: %s',
                    $name, $sku, $qty, $unit, $po, $mk
                ));
            }
        }

        return $mail
            ->line('🔗 Recuerda notificar al transportista que debe ingresar sus datos en el siguiente enlace:')
            ->action('Formulario del Transportista', 'https://portalclientesfadesa.com/transportist/create')
            ->line('URL directa: https://portalclientesfadesa.com/transportist/create')
            ->line('⚠️ Si no solicitaste este turno, puedes ignorar este mensaje.');
    }
}
