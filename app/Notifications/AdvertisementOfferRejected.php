<?php

namespace App\Notifications;

use App\Models\ListingOffer;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdvertisementOfferRejected extends Notification implements ShouldQueue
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
            ->subject('Advertisement offer update')
            ->line("An offer on the {$car->maker->name} {$car->model->name} advertisement was not accepted.")
            ->line('Status: '.$this->offer->status->label())
            ->action('View your offers', route('dealer.advertisement-offers.my-offers'));
    }
}