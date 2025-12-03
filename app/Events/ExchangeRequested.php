<?php

namespace App\Events;

use App\Models\Exchange;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ExchangeRequested implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $exchange;

    public function __construct(Exchange $exchange)
    {
        $this->exchange = $exchange;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('user.' . $this->exchange->provider_id);
    }

    public function broadcastAs()
    {
        return 'exchange.requested';
    }

    public function broadcastWith()
    {
        return [
            'exchange_id' => $this->exchange->id,
            'requester_name' => $this->exchange->requester->name,
            'skill_name' => $this->exchange->requestedSkill->skill->name,
            'message' => 'You have a new exchange request!'
        ];
    }
}
