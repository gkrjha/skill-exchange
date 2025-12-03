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

class ExchangeStatusUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $exchange;
    public $oldStatus;

    public function __construct(Exchange $exchange, $oldStatus)
    {
        $this->exchange = $exchange;
        $this->oldStatus = $oldStatus;
    }

    public function broadcastOn()
    {
        $channels = [
            new PrivateChannel('user.' . $this->exchange->requester_id),
            new PrivateChannel('user.' . $this->exchange->provider_id)
        ];

        return $channels;
    }

    public function broadcastAs()
    {
        return 'exchange.status.updated';
    }

    public function broadcastWith()
    {
        return [
            'exchange_id' => $this->exchange->id,
            'new_status' => $this->exchange->status,
            'old_status' => $this->oldStatus,
            'message' => 'Exchange status has been updated to ' . $this->exchange->status
        ];
    }
}
