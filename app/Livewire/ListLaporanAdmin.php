<?php

namespace App\Livewire;

use App\Models\Laporan;
use Livewire\Component;

class ListLaporanAdmin extends Component
{
    // Properti untuk menyimpan data laporan
    public $laporans;

    // Properti untuk menampung status baru saat diubah
    public $newStatus;

    // Properti untuk melakukan inisialisasi data
    public function mount()
    {
        // Ambil semua data laporan saat komponen dimuat
        // Order by 'tanggal' terbaru
        $this->laporans = Laporan::orderBy('tanggal', 'desc')->get();
    }

    // Metode untuk mengubah status laporan
    public function updateStatus($laporanId, $newStatus)
    {
        $laporan = Laporan::find($laporanId);

        if ($laporan) {
            $laporan->status = $newStatus;
            $laporan->save();

            // Refresh data setelah perubahan
            $this->laporans = Laporan::orderBy('tanggal', 'desc')->get();

            // Tambahkan notifikasi/flash message
            session()->flash('message', 'Status laporan berhasil diupdate.');
        }
    }

    public function render()
    {
        return view('livewire.list-laporan-admin');
    }
}
