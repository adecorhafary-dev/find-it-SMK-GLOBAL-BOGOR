<x-layouts.student title="Buat laporan">
    <div class="mx-auto max-w-3xl">
        <div class="mb-8">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-blue-700">Bagikan informasi</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-tight text-slate-950">Buat laporan barang</h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">Isi detail barang dengan jelas. Laporan akan ditinjau admin sebelum tampil di daftar barang.</p>
        </div>

        <form method="POST" action="{{ route('siswa.laporan.store') }}" enctype="multipart/form-data" class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
            @csrf
            <div>
                <span class="mb-2 block text-sm font-medium text-slate-700">Jenis laporan <span class="text-rose-600">*</span></span>
                <div class="grid gap-3 sm:grid-cols-2">
                    <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-200 p-4 transition has-[:checked]:border-blue-700 has-[:checked]:bg-blue-50/70">
                        <input type="radio" name="jenis_laporan" value="hilang" required @checked(old('jenis_laporan', 'hilang') === 'hilang') class="mt-0.5 h-4 w-4 border-slate-300 text-blue-800 focus:ring-blue-700">
                        <span><span class="block text-sm font-semibold text-slate-900">Barang hilang</span><span class="mt-1 block text-xs leading-5 text-slate-500">Laporkan barang milikmu yang belum ditemukan.</span></span>
                    </label>
                    <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-slate-200 p-4 transition has-[:checked]:border-blue-700 has-[:checked]:bg-blue-50/70">
                        <input type="radio" name="jenis_laporan" value="ditemukan" required @checked(old('jenis_laporan') === 'ditemukan') class="mt-0.5 h-4 w-4 border-slate-300 text-blue-800 focus:ring-blue-700">
                        <span><span class="block text-sm font-semibold text-slate-900">Barang ditemukan</span><span class="mt-1 block text-xs leading-5 text-slate-500">Bantu mengembalikan barang yang kamu temukan.</span></span>
                    </label>
                </div>
                @error('jenis_laporan') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="nama_barang" class="mb-2 block text-sm font-medium text-slate-700">Nama barang <span class="text-rose-600">*</span></label>
                    <input id="nama_barang" name="nama_barang" value="{{ old('nama_barang') }}" required maxlength="255" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10" placeholder="Contoh: botol minum biru">
                    @error('nama_barang') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="kategori" class="mb-2 block text-sm font-medium text-slate-700">Kategori <span class="text-rose-600">*</span></label>
                    <input id="kategori" name="kategori" value="{{ old('kategori') }}" required maxlength="255" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10" placeholder="Contoh: alat tulis">
                    @error('kategori') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="merk" class="mb-2 block text-sm font-medium text-slate-700">Merk <span class="font-normal text-slate-400">(opsional)</span></label>
                    <input id="merk" name="merk" value="{{ old('merk') }}" maxlength="255" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10" placeholder="Nama merk">
                    @error('merk') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="deskripsi" class="mb-2 block text-sm font-medium text-slate-700">Deskripsi barang <span class="text-rose-600">*</span></label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" required maxlength="5000" class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm leading-6 outline-none transition placeholder:text-slate-400 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10" placeholder="Jelaskan warna, ciri khusus, atau informasi yang membantu mengenali barang.">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="lokasi" class="mb-2 block text-sm font-medium text-slate-700">Lokasi kejadian <span class="text-rose-600">*</span></label>
                    <input id="lokasi" name="lokasi" value="{{ old('lokasi') }}" required maxlength="255" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10" placeholder="Contoh: dekat perpustakaan">
                    @error('lokasi') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="tanggal_kejadian" class="mb-2 block text-sm font-medium text-slate-700">Tanggal kejadian <span class="text-rose-600">*</span></label>
                    <input id="tanggal_kejadian" name="tanggal_kejadian" type="date" value="{{ old('tanggal_kejadian') }}" max="{{ now()->toDateString() }}" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10">
                    @error('tanggal_kejadian') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="foto" class="mb-2 block text-sm font-medium text-slate-700">Foto barang <span class="text-rose-600">*</span></label>
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-4 sm:p-5">
                        <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-900 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-white hover:file:bg-blue-800">
                        <p class="mt-2 text-xs leading-5 text-slate-500">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</p>
                        @error('foto') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                        <div data-photo-preview-container class="mt-4 hidden">
                            <img data-photo-preview alt="Pratinjau foto barang" class="max-h-64 rounded-xl border border-slate-200 object-contain">
                            <p data-photo-name class="mt-2 truncate text-xs text-slate-500"></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-7 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
                <x-ui.button :href="route('dashboard.siswa')" variant="secondary">Batal</x-ui.button>
                <x-ui.button type="submit">Kirim untuk ditinjau <span aria-hidden="true">→</span></x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.student>
