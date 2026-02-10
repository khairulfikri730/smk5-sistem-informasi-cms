<?php

namespace App\Notifications;

use App\Models\Laporan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DamageReportNotification extends Notification
{
    use Queueable;

    protected Laporan $laporan;

    /**
     * Create a new notification instance.
     */
    public function __construct(Laporan $laporan)
    {
        $this->laporan = $laporan;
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
            'type' => 'damage_report',
            'laporan_id' => $this->laporan->id,
            'title' => 'Laporan Kerusakan Baru',
            'message' => $this->getMessage(),
            'tingkat' => $this->laporan->tingkat_kerusakan,
            'pelapor' => $this->laporan->nama_pelapor,
            'alat' => $this->laporan->nama_alat,
            'url' => route('admin.kelola.laporan'),
        ];
    }

    /**
     * Get notification message based on severity
     */
    protected function getMessage(): string
    {
        $tingkat = ucfirst($this->laporan->tingkat_kerusakan ?? 'ringan');
        $alat = $this->laporan->nama_alat ?? 'Alat';
        $pelapor = $this->laporan->nama_pelapor ?? 'Seseorang';

        return "{$pelapor} melaporkan kerusakan {$tingkat} pada {$alat}";
    }
}
