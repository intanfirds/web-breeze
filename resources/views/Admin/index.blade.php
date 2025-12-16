<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">Admin Dashboard</h1>

    {{-- Form Input Lowongan Baru --}}
    <div class="mb-6 p-4 bg-white shadow rounded">
        <h2 class="text-xl font-semibold mb-2">Tambah Lowongan Baru</h2>
        <form action="{{ route('admin.create') }}" method="POST">
            @csrf
            <div class="mb-2">
                <label class="block mb-1">Posisi</label>
                <input type="text" name="posisi" class="w-full border px-2 py-1 rounded" required>
            </div>
            <div class="mb-2">
                <label class="block mb-1">Deskripsi</label>
                <textarea name="deskripsi" class="w-full border px-2 py-1 rounded" rows="3" required></textarea>
            </div>
            <div class="mb-2">
                <label class="block mb-1">Quota</label>
                <input type="number" name="quota" class="w-full border px-2 py-1 rounded" required>
            </div>
            <div class="mb-4">
                <label class="block mb-1">Departement</label>
                <select name="dept_id" class="w-full border px-2 py-1 rounded" required>
                    @foreach($departements as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->nama }}</option>
                    @endforeach
                </select>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Tambah Lowongan
            </button>
        </form>
    </div>

    {{-- Tabel Daftar Lowongan --}}
    <div class="mb-6 p-4 bg-white shadow rounded overflow-x-auto">
        <h2 class="text-xl font-semibold mb-2">Daftar Lowongan</h2>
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
                    <td class="px-4 py-2 border text-left break-words">{{ $l->deskripsi }}</td>
                    <td class="px-4 py-2 border">{{ $l->quota }}</td>
                    <td class="px-4 py-2 border">
                        <form action="{{ route('admin.delete', $l->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lowongan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                Hapus
                            </button>
                        </form>
                    </td> 
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Tabel Pendaftar --}}
    <div class="p-4 bg-white shadow rounded overflow-x-auto">
        <h2 class="text-xl font-semibold mb-2">Daftar Pendaftar</h2>
        <table class="table-auto w-full border border-gray-300">
            <thead>
                <tr class="bg-gray-200">
                    <th class="px-4 py-2 border">No</th>
                    <th class="px-4 py-2 border">Nama</th>
                    <th class="px-4 py-2 border">Email</th>
                    <th class="px-4 py-2 border">Posisi</th>
                    <th class="px-4 py-2 border">Tanggal Daftar</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendaftars as $index => $p)
                <tr class="text-center align-top">
                    <td class="px-4 py-2 border">{{ $index + 1 }}</td>
                    <td class="px-4 py-2 border">{{ $p->user->name }}</td>
                    <td class="px-4 py-2 border">{{ $p->user->email }}</td>
                    <td class="px-4 py-2 border">{{ $p->lowongan->posisi }}</td>
                    <td class="px-4 py-2 border">{{ $p->created_at->format('d-m-Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</x-app-layout>
