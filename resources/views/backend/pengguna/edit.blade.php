<x-backend>
    <div class="max">
        <a href="{{ url('backend/pengguna') }}"
            class="text-sm text-slate-500 hover:text-blue-600 flex items-center gap-1 mb-5">
            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali
        </a>
        <div class="card p-7">
            <h2 class="text-lg font-bold text-slate-800 mb-6">Edit pengguna</h2>

            <form action="{{ url('backend/pengguna/update', $pengguna->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="space-y-5">
                    <div>
                        <label class="form-label">NIK Pengguna <span class="text-red-500">*</span></label>
                        <input type="text" name="nik" value="{{ old('nik', $pengguna->nik) }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Nama Pengguna <span class="text-red-500">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama', $pengguna->nama) }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Email Pengguna <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $pengguna->email) }}" class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Password Pengguna <span class="text-red-500">*</span></label>
                        <input type="password" name="password" class="form-input">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Tempat Lahir <span class="text-red-500">*</span></label>
                            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $pengguna->tempat_lahir) }}"
                                class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Tanggal Lahir <span class="text-red-500">*</span></label>
                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pengguna->tanggal_lahir) }}"
                                class="form-input">
                        </div>
                    </div>

                    <div>
                        <label class="form-label">NO Hp Pengguna <span class="text-red-500">*</span></label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $pengguna->no_hp) }}" class="form-input">
                    </div>
                   
                    <div>
                        <label class="form-label">Alamat Pengguna <span class="text-red-500">*</span></label>
                        <input type="text" name="alamat" value="{{ old('alamat', $pengguna->alamat) }}"
                            class="form-input">
                    </div>

                    <div>
                        <label class="form-label">Foto</label>
                        @if ($pengguna->foto)
                            <div class="mb-3">
                                <img src="{{ url("public/$pengguna->foto") }}"
                                    class="rounded-xl h-40 object-cover border border-slate-200">
                                <p class="text-xs text-slate-400 mt-1">Foto saat ini. Upload baru untuk mengganti.</p>
                            </div>
                        @endif
                        <img id="prev" class="mt-3 rounded-xl h-40 object-cover hidden border border-slate-200">
                        <input type="file" name="foto" class="form-input" accept="image/*"
                            onchange="previewImg(this,'prev')">
                        @error('foto')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3 pt-2">
                        <a href="{{ url('backend/pengguna') }}"
                            class="flex-1 py-2.5 text-center rounded-xl border border-slate-200 text-slate-600 font-semibold text-sm hover:bg-slate-50">Batal</a>
                        <button type="submit" class="btn-primary flex-1 justify-center py-2.5">
                            <i class="fa-solid fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>


    @push('scripts')
        <script>
            function previewImg(input, id) {
                if (input.files && input.files[0]) {
                    const r = new FileReader();
                    r.onload = e => {
                        const img = document.getElementById(id);
                        img.src = e.target.result;
                        img.classList.remove('hidden');
                    };
                    r.readAsDataURL(input.files[0]);
                }
            }
        </script>
    @endpush
</x-backend>
