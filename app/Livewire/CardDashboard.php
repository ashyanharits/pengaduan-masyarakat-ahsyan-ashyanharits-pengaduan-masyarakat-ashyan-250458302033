<?php

namespace App\Livewire;

use App\Models\Laporan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Date;
use Livewire\Component;

class CardDashboard extends Component
{
    public function render()
    {
        $dataWarga = User::where( "role", "=", "warga")->get();

        $data = $dataWarga->count();

        $dataLaporanAll = Laporan::all()->count();

        $dataLaporanToday = Laporan::where( "tanggal", "=", Date::today())
                          ->get()
                          ->count();

        $endDate = Carbon::now();
        $startDate = Carbon::now()->subDay(6);

        $dataLaporanWeek = Laporan::whereBetween( "tanggal", [$startDate, $endDate],)
                         ->count();

        return view('livewire.card-dashboard', [
            'data'=> $data,
            'dataLaporanAll' => $dataLaporanAll,
            'dataLaporanToday' => $dataLaporanToday,
            'dataLaporanWeek' => $dataLaporanWeek,
        ]);
    }
}
