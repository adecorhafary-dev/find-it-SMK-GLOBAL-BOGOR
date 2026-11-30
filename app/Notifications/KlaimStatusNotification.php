<?php

namespace App\Notifications;

use App\Models\Klaim;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class KlaimStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Klaim $klaim,
        public string $title,
        public string $message,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'claim_id' => $this->klaim->id,
            'report_id' => $this->klaim->laporan_id,
            'status' => $this->klaim->status_klaim,
            'url' => route('siswa.klaim.index'),
        ];
    }
}
