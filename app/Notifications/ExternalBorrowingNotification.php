<?php

namespace App\Notifications;

use App\Models\PinjamEksternal;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ExternalBorrowingNotification extends Notification
{
    use Queueable;

    protected PinjamEksternal $pinjam;
    protected string $type;

    /**
     * Create a new notification instance.
     * 
     * @param PinjamEksternal $pinjam
     * @param string $type Type of notification: 'new', 'approval_needed', 'approved', 'rejected'
     */
    public function __construct(PinjamEksternal $pinjam, string $type = 'new')
    {
        $this->pinjam = $pinjam;
        $this->type = $type;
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
            'type' => 'external_borrowing',
            'action' => $this->type,
            'pinjam_id' => $this->pinjam->id,
            'title' => $this->getTitle(),
            'message' => $this->getMessage(),
            'peminjam' => $this->pinjam->nama_peminjam,
            'instansi' => $this->pinjam->instansi,
            'alat' => $this->pinjam->inventaris->nama_inventaris ?? 'Alat',
            'url' => route('admin.pinjam-eksternal.show', $this->pinjam->id),
        ];
    }

    /**
     * Get notification title based on type
     */
    protected function getTitle(): string
    {
        $titles = [
            'new' => 'Peminjaman Eksternal Baru',
            'approval_needed' => 'Persetujuan Peminjaman Eksternal',
            'approved' => 'Peminjaman Eksternal Disetujui',
            'rejected' => 'Peminjaman Eksternal Ditolak',
        ];

        return $titles[$this->type] ?? 'Notifikasi Peminjaman Eksternal';
    }

    /**
     * Get notification message based on type
     */
    protected function getMessage(): string
    {
        $peminjam = $this->pinjam->nama_peminjam;
        $instansi = $this->pinjam->instansi ? " dari {$this->pinjam->instansi}" : '';
        $alat = $this->pinjam->inventaris->nama_inventaris ?? 'alat';

        $messages = [
            'new' => "{$peminjam}{$instansi} mengajukan peminjaman {$alat}",
            'approval_needed' => "Peminjaman {$alat} oleh {$peminjam}{$instansi} menunggu persetujuan Anda",
            'approved' => "Peminjaman {$alat} oleh {$peminjam}{$instansi} telah disetujui",
            'rejected' => "Peminjaman {$alat} oleh {$peminjam}{$instansi} ditolak",
        ];

        return $messages[$this->type] ?? "Update peminjaman {$alat}";
    }
}
