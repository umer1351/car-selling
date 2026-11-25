<?php

namespace App\Notifications;

use App\Models\ListingOffer;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdvertisementOfferSubmitted extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public ListingOffer $offer) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $car = $this->offer->listing->car;
        $dealerName = $this->offer->dealer->dealerProfile?->business_name ?? $this->offer->dealer->name;

        return (new MailMessage)
            ->subject('New dealer offer on your advertisement')
            ->line("{$dealerName} submitted an offer on your {$car->year} advertisement.")
            ->line('Amount: '.number_format($this->offer->amount).' PKR')
            ->action('View received offers', route('listings.offers.index', $this->offer->listing));
    }
}