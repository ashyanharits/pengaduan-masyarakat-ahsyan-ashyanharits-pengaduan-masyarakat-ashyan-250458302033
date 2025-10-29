@extends('layouts.dashboard')

@section('judul', 'MABAR')

@section('content')
<div class="w-full h-screen bg-white">
    <section>
        @livewire('card-dashboard')
    </section>
</div>
    
@endsection

