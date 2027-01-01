<?php

namespace App\Notifications;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PaymentStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Payment $payment,
        public string $title,
        public string $message
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'payment_id' => $this->payment->id,
            'payment_type' => $this->payment->payment_type,
            'payment_status' => $this->payment->status,
            'order_id' => $this->payment->order_id,
            'order_number' => $this->payment->order->order_number,
            'url' => route(
                'customer.orders.show',
                $this->payment->order_id
            ),
        ];
    }
}
