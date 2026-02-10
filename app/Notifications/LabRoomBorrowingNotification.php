<?php

namespace App\Notifications;

use App\Models\PinjamLabor;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LabRoomBorrowingNotification extends Notification
{
    use Queueable;

    protected $pinjam;

    /**
     * Create a new notification instance.
     */
    public function __construct(PinjamLabor $pinjam)
    {
        $this->pinjam = $pinjam;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'room_borrowing',
            'pinjam_id' => $this->pinjam->id,
            'title' => 'Permintaan Pinjam Ruangan',
            'message' => $this->getMessage(),
            'peminjam' => $this->pinjam->nama,
            'labor' => $this->pinjam->labor->nama_labor ?? 'Laboratorium',
            'tanggal' => $this->pinjam->tanggal,
            'waktu' => $this->pinjam->waktu,
            'url' => route('admin.pinjam-labor.index'),
        ];
    }

    /**
     * Get notification message
     */
    protected function getMessage(): string
    {
        $nama = $this->pinjam->nama;
        $labor = $this->pinjam->labor->nama_labor ?? 'Laboratorium';
        return "Guru {$nama} mengajukan peminjaman ruangan {$labor}";
    }
}
