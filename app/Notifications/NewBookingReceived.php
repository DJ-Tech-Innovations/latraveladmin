<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewBookingReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Booking $booking) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Booking Request — '.$this->booking->name)
            ->greeting('New booking request received')
            ->line('Package: '.$this->booking->package_label)
            ->line('Name: '.$this->booking->name)
            ->line('Email: '.$this->booking->email)
            ->line('Phone: '.$this->booking->phone)
            ->line('Departure: '.$this->booking->departure_city.' on '.$this->booking->departure_date->toFormattedDateString())
            ->line('Travelers: '.$this->booking->adults.' adult(s), '.$this->booking->children.' child(ren), '.$this->booking->infants.' infant(s)')
            ->action('View Bookings', url('/bookings'));
    }
}
