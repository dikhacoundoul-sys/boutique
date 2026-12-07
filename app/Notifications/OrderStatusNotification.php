<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $message,
        public string $orderNumber,
        public int $orderId,
        public string $type = 'commande'
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'message' => $this->message,
            'order_number' => $this->orderNumber,
            'order_id' => $this->orderId,
            'type' => $this->type,
            'date' => now()->toDateTimeString(),
        ];
    }
}
