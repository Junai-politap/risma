<x-backend>
    <div class="card p-5 mb-6">

        <form action="{{ url('backend/fasilitas-utama') }}" method="GET">

            <div class="flex flex-col md:flex-row gap-3">

                {{-- Search --}}
                <div class="relative flex-1">

                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>

                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama atau komentar..."
                        class="w-full rounded-xl border border-slate-300 bg-white pl-12 pr-4 py-3
                           focus:border-blue-500 focus:ring-4 focus:ring-blue-100
                           transition duration-200">

                </div>

                {{-- Tombol --}}
                <div class="flex gap-2">

                    <button type="submit"
                        class="px-6 py-3 rounded-xl bg-blue-600 text-white font-semibold
                           hover:bg-blue-700 transition">

                        <i class="fa-solid fa-magnifying-glass mr-2"></i>
                        Cari

                    </button>

                    @if (request('search'))
                        <a href="{{ url('backend/fasilitas-utama') }}"
                            class="px-6 py-3 rounded-xl border border-red-300
                              bg-red-50 text-red-600 font-semibold
                              hover:bg-red-100 transition">

                            <i class="fa-solid fa-rotate-left mr-2"></i>
                            Reset

                        </a>
                    @endif

                </div>

            </div>

        </form>

    </div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Kelola Fasilitas Utama</h2>

        </div>
        <a href="{{ url('backend/fasilitas-utama/create') }}" class="btn-primary">
            <i class="fa-solid fa-plus"></i> Tambah Fasilitas
        </a>
    </div>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="tbl-head">
                    <tr>
                        <th class="text-left">No</th>
                        <th class="text-center">Aksi</th>
                        <th class="text-center">Foto</th>
                        <th class="text-left">Nama Fasilitas</th>
                        <th class="text-left">Kapasitas</th>
                        <th class="text-left">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($list_fasilitas as $fasilitas)
                        <tr class="tbl-row">
                            <td class="text-slate-400 text-xs">{{ $loop->iteration }}</td>
                            <td>
                                <div class="flex items-center justify-center gap-2">
                                    {{-- Detail --}}
                                    <a href="{{ url('backend/fasilitas-utama/show', $fasilitas->id) }}"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-blue-50 text-blue-600 hover:bg-blue-100 transition"
                                        title="Lihat Detail">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    {{-- Edit --}}
                                    <a href="{{ url('backend/fasilitas-utama/edit', $fasilitas->id) }}"
                                        class="btn-warning" title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    {{-- Hapus --}}
                                    <a onclick="return confirm('Apakah Anda Yakin Ingin Menghapus Data Ini?')"
                                        href="{{ url("backend/fasilitas-utama/delete/$fasilitas->id") }}')"
                                        class="btn-danger" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center gap-3">
                                    @if ($fasilitas->foto)
                                        <img src="{{ url("public/$fasilitas->foto") }}"
                                            class="w-10 h-10 rounded-lg object-cover border border-slate-200">
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                                            <i class="fa-solid fa-building text-blue-500 text-sm"></i>
                                        </div>
                                    @endif

                                </div>
                            </td>
                            <td class="text-slate-400 text-xs">{{ $fasilitas->nama }}</td>
                            <td class="text-slate-400 text-xs">{{ $fasilitas->kapasitas }}</td>
                            <td class="text-slate-400 text-xs">{{ $fasilitas->status }}</td>

                        </tr>
                    @endforeach

                </tbody>
            </table>
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $list_fasilitas->links() }}
            </div>
        </div>

    </div>
</x-backend>
