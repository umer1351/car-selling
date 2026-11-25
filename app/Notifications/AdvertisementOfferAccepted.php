<?php

namespace App\Notifications;

use App\Models\ListingOffer;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdvertisementOfferAccepted extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public ListingOffer $offer) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $this->offer->loadMissing(['listing.car.maker', 'listing.car.model']);
        $car = $this->offer->listing->car;

        return (new MailMessage)
            ->subject('Your advertisement offer was accepted')
            ->line("The customer accepted your offer on the {$car->year} {$car->maker->name} {$car->model->name} advertisement.")
            ->line('Amount: '.number_format($this->offer->amount).' PKR')
            ->action('View your offers', route('dealer.advertisement-offers.my-offers'));
    }
}