<?php

namespace App\Notifications;

use App\Models\ListingOffer;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdvertisementOfferWithdrawn extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public ListingOffer $offer) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $dealerName = $this->offer->dealer->dealerProfile?->business_name ?? $this->offer->dealer->name;
        $car = $this->offer->listing->car;

        return (new MailMessage)
            ->subject('Dealer withdrew an advertisement offer')
            ->line("{$dealerName} withdrew their offer on your {$car->year} advertisement.")
            ->action('View listing', route('listings.show', $this->offer->listing));
    }
}