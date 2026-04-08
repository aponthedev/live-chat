<?php

namespace App\Events;

use App\Lib\AiAutoReply;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PusherChatConversation implements ShouldBroadcastNow {
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $visitorUID;
    public $sender; // 'visitor' or 'admin'
    public $senderId; // 'visitor' or 'admin'
    public $organizationId; // optional, for admin private channel

    /**
     * Create a new event instance.
     */
    public function __construct($visitorUID, $senderId, $message, $organizationId, $sender = 'visitor') {
        configBroadcasting();

        $this->visitorUID = $visitorUID;
        $this->senderId   = $senderId;
        $this->message    = $message;
        $this->sender     = $sender;
        $this->organizationId    = $organizationId;

        dispatch(function () {
            try {
                AiAutoReply::handleFromEvent(
                    sender: (string) $this->sender,
                    message: $this->message,
                    visitorUID: (string) $this->visitorUID,
                    organizationId: (int) $this->organizationId
                );
            } catch (\Throwable $th) {
                info('AI auto reply trigger failed', [
                    'organization_id' => $this->organizationId,
                    'message' => $th->getMessage(),
                ]);
            }
        })->afterResponse();
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array {
        $channels = [];

        if ($this->sender == 'visitor') {
            // Send to all admins (admin-chat)
            $channels[] = new PrivateChannel('admin-chat-' . $this->organizationId);
        }

        if ($this->sender == 'admin') {
            // Send to target user
            $channels[] = new PrivateChannel('chat-' . $this->visitorUID);

            // Send to the replying admin private channel (so all admins can see their own copy)
            $channels[] = new PrivateChannel('admin-chat-' . $this->organizationId);
        }

        return $channels;
    }

    /**
     * Data to broadcast
     */
    public function broadcastWith() {
        $conversation = $this->message;
        if($conversation->chat?->visitor ?? false) {
            $conversation->chat->visitor->last_activity_at_number = strtotime($conversation->chat->visitor->last_activity_at);
            $conversation->chat->visitor->session_started_at_number = strtotime($conversation->chat->visitor->session_started_at);
        }
        return [
            'visitorUID' => $this->visitorUID,
            'message'    => $conversation,
            'sender'     => $this->sender,
            'senderId'   => $this->senderId,
            'organizationId'    => $this->organizationId,
        ];
    }

    public function broadcastAs(): string {
        return 'PusherChatConversation';
    }

}
