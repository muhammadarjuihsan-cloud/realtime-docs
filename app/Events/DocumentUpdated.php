<?php

namespace App\Events;

use App\Models\Document;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel; // <--- UBAH: Import PresenceChannel
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DocumentUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $document;

    public function __construct(Document $document)
    {
        $this->document = $document; //[cite: 1]
    }

    public function broadcastOn(): array
    {
        return [
            // UBAH: Gunakan PresenceChannel agar sinkron dengan Echo.join di frontend
            new PresenceChannel('document.' . $this->document->id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'document.updated'; //[cite: 1]
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->document->id, //[cite: 1]
            'title' => $this->document->title, //[cite: 1]
            'content' => $this->document->content, //[cite: 1]
        ];
    }
}
