{{-- resources/views/guest/index.blade.php --}}
<x-guest-layout class="layout" style="margin: 60%">
    <h1 class="text-2xl font-bold mb-4 mx-10">Lowongan Pekerjaan</h1>
    
    <div class="overflow-x-auto">
        <table class="table-auto w-full border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="px-4 py-2 border">No</th>
                    <th class="px-4 py-2 border">Posisi</th>
                    <th class="px-4 py-2 border">Deskripsi</th>
                    <th class="px-4 py-2 border">Quota</th>
                    <th class="px-4 py-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lowongans as $index => $l)
                <tr class="text-center align-top">
                    <td class="px-4 py-2 border">{{ $index + 1 }}</td>
                    <td class="px-4 py-2 border">{{ $l->posisi }}</td>
                    <td class="px-4 py-2 border text-left break-words" style="max-width: 800px;">
                        {{ $l->deskripsi }}
                    </td>
                    <td class="px-4 py-2 border">{{ $l->quota }}</td>
                    <td class="px-4 py-2 border">
                        <a href="{{ route('login') }}" class="text-blue-600 hover:underline">
                            Mendaftar
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-guest-layout>

