<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NotifikasiEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $notifikasi;

    public function __construct($notifikasi)
    {
        $this->notifikasi = $notifikasi;
    }

    public function broadcastOn()
    {
        return new Channel("notifikasi-channel");
    }

    public function broadcastAs()
    {
        return 'notifikasi-event';
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->notifikasi->id,
            'nama_mini_pc' => $this->notifikasi->mini_pc->nama_mini_pc,
            'mini_pc_id' => $this->notifikasi->mini_pc_id,
            'wilayah_id' => $this->notifikasi->wilayah_id
        ];
    }
}
