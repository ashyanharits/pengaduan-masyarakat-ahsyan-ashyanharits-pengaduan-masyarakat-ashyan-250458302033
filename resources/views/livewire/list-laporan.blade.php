<div class="font-sans border border-gray-200 rounded-lg shadow-md p-4 bg-gray-50">
    @foreach ($data as $laporan)
        <div class="flex flex-col border-b border-gray-200 pb-4 mb-4 last:border-b-0 last:mb-0 last:pb-0">
        <div class="flex justify-between items-center mb-2">
            <div class="flex items-center gap-3">
                <h3 class="text-xl font-semibold text-gray-800">{{$laporan->judul}}</h3>
                <span
                    class="bg-green-200 text-green-800 text-xs font-semibold px-2 py-1 rounded-full uppercase">{{$laporan->status}}</span>
            </div>
            <span class="text-sm text-gray-500 whitespace-nowrap">{{$laporan->tanggal}}</span>
        </div>
        <div class="flex items-start gap-4">
            <div class="flex-shrink-0">
                <img src="{{ asset('storage/' . $laporan->foto) }}" alt="Foto Laporan 1"
                    class="w-24 h-24 object-cover rounded-md">
            </div>
            <p class="text-base text-gray-600 leading-relaxed">
               {{$laporan->detail}}
            </p>
        </div>
    </div>
    @endforeach
</div>