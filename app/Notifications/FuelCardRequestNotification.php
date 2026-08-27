<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\FuelCardPickup;

class FuelCardRequestNotification extends Notification
{
    use Queueable;

    protected $fuelCard;

    /**
     * Create a new notification instance.
     */
    public function __construct(FuelCardPickup $fuelCard)
    {
        $this->fuelCard = $fuelCard;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database']; // You can add 'mail' if needed
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'id' => $this->fuelCard->id,
            'code' => $this->fuelCard->code,
            'amount' => $this->fuelCard->card_amount,
            'admin_name' => $this->fuelCard->admin->name ?? 'Admin',
            'company_name' => $this->fuelCard->company_name ?? 'N/A',
            'message' => 'New Fuel Card Request: ' . $this->fuelCard->code . ' needs approval.',
            'url' => route('director.fuel-cards.show', $this->fuelCard->id),
            'type' => 'fuel_card_request'
        ];
    }
}
