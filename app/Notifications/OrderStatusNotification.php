<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Notifications\Notification;

class OrderStatusNotification extends Notification
{
    public function __construct(
        protected Order $order,
        protected string $status,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $statusLabels = [
            'diproses' => 'sedang diproses',
            'siap' => 'siap diambil',
            'selesai' => 'telah selesai',
            'dibatalkan' => 'dibatalkan',
        ];

        $statusIcons = [
            'diproses' => 'solar:chef-hat-minimalistic-linear',
            'siap' => 'solar:bell-bing-linear',
            'selesai' => 'solar:check-circle-linear',
            'dibatalkan' => 'solar:close-circle-linear',
        ];

        $label = $statusLabels[$this->status] ?? $this->status;
        $icon = $statusIcons[$this->status] ?? 'solar:bell-linear';
        $standName = $this->order->stand ? $this->order->stand->name : '-';

        return [
            'order_id' => $this->order->id,
            'order_code' => $this->order->order_code,
            'status' => $this->status,
            'message' => "Pesanan {$this->order->order_code} {$label}",
            'icon' => $icon,
            'stand_name' => $standName,
        ];
    }
}
