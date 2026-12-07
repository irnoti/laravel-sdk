<?php

use Illuminate\Notifications\Notification;
use Irnoti\Laravel\Notifications\IrnotiMessage;

class OrderShipped extends Notification
{
    public function via($notifiable): array
    {
        return ['irnoti'];
    }

    public function toIrnoti($notifiable): IrnotiMessage
    {
        return IrnotiMessage::create('Your order has shipped!');
    }
}

// On the User model:
//   public function routeNotificationForIrnoti($notification) { return $this->mobile; }
// Then: $user->notify(new OrderShipped());
