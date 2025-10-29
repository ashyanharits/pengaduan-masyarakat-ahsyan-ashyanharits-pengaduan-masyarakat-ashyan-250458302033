<?php

namespace App\Livewire;

use App\Models\Laporan;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ListLaporan extends Component
{
    public function render()
    {

        $pelapor_id = Auth::user()->id;


        $data = Laporan::where('pelapor_id', $pelapor_id)->get();
        return view('livewire.list-laporan',compact('data'));
    }
}