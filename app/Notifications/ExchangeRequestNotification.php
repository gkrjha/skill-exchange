<?php

namespace App\Notifications;

use App\Models\Exchange;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\BroadcastMessage;

class ExchangeRequestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $exchange;

    public function __construct(Exchange $exchange)
    {
        $this->exchange = $exchange;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('New Exchange Request')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line($this->exchange->requester->name . ' has requested to exchange skills with you.')
            ->line('Skill requested: ' . $this->exchange->requestedSkill->skill->name)
            ->action('View Request', url('/exchanges/' . $this->exchange->id))
            ->line('Thank you for using our platform!');
    }

    public function toDatabase($notifiable)
    {
        return [
            'exchange_id' => $this->exchange->id,
            'requester_id' => $this->exchange->requester_id,
            'requester_name' => $this->exchange->requester->name,
            'skill_name' => $this->exchange->requestedSkill->skill->name,
            'message' => $this->exchange->message,
            'type' => 'exchange_request'
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'id' => $this->id,
            'read_at' => null,
            'data' => [
                'exchange_id' => $this->exchange->id,
                'requester_name' => $this->exchange->requester->name,
                'skill_name' => $this->exchange->requestedSkill->skill->name,
                'message' => 'You have a new exchange request!'
            ]
        ]);
    }

    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}