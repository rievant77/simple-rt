@extends('layouts.admin')

@section('title', 'Edit Warga')
@section('header', 'Edit Data Warga')
@section('subheader', 'Perbarui data ' . $warga->nama_lengkap)

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <a href="{{ route('warga.index') }}" class="hover:text-blue-600">Data Warga</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Edit</span>
@endsection

@section('content')
    <form action="{{ route('warga.update', $warga) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Data Pribadi -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-user text-blue-500 mr-2"></i>
                Data Pribadi
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <!-- KK -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. KK <span class="text-red-500">*</span></label>
                    <select name="kartu_keluarga_id" required class="select2 w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        @foreach($kartuKeluarga as $kk)
                            <option value="{{ $kk->id }}" {{ old('kartu_keluarga_id', $warga->kartu_keluarga_id) == $kk->id ? 'selected' : '' }}>
                                {{ $kk->no_kk }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- NIK -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NIK <span class="text-red-500">*</span></label>
                    <input type="text" name="nik" value="{{ old('nik', $warga->nik) }}" maxlength="16" required
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 {{ $errors->has('nik') ? 'border-red-500' : 'border-gray-300' }}">
                    @error('nik')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Nama Depan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Depan <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_depan" value="{{ old('nama_depan', $warga->nama_depan) }}" required maxlength="100"
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 {{ $errors->has('nama_depan') ? 'border-red-500' : 'border-gray-300' }}"
                           placeholder="Nama depan">
                    @error('nama_depan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Nama Belakang -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Belakang</label>
                    <input type="text" name="nama_belakang" value="{{ old('nama_belakang', $warga->nama_belakang) }}" maxlength="100"
                           class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 {{ $errors->has('nama_belakang') ? 'border-red-500' : 'border-gray-300' }}"
                           placeholder="Nama belakang (opsional)">
                    @error('nama_belakang')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Nama Alias / Panggilan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Panggilan / Alias</label>
                    <input type="text" name="nama_alias" value="{{ old('nama_alias', $warga->nama_alias) }}" maxlength="100"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                           placeholder="Contoh: Pak RT, Om Joko">
                    <p class="text-xs text-gray-500 mt-1">Nama panggilan yang dikenal di lingkungan RT</p>
                </div>

                <!-- Jenis Kelamin -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                    <div class="flex space-x-4 mt-2">
                        <label class="flex items-center">
                            <input type="radio" name="jenis_kelamin" value="L" {{ old('jenis_kelamin', $warga->jenis_kelamin) == 'L' ? 'checked' : '' }} required class="mr-2">
                            <i class="fas fa-male text-blue-500 mr-1"></i> Laki-laki
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="jenis_kelamin" value="P" {{ old('jenis_kelamin', $warga->jenis_kelamin) == 'P' ? 'checked' : '' }} class="mr-2">
                            <i class="fas fa-female text-pink-500 mr-1"></i> Perempuan
                        </label>
                    </div>
                </div>

                <!-- Tempat Lahir -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir <span class="text-red-500">*</span></label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $warga->tempat_lahir) }}" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Tanggal Lahir -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                    <input type="text" name="tanggal_lahir" value="{{ old('tanggal_lahir', $warga->tanggal_lahir->format('Y-m-d')) }}" required
                           class="datepicker w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Pilih tanggal">
                </div>

                <!-- No HP -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $warga->no_hp) }}" maxlength="15"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Foto Profil dengan Crop -->
                <div>
                    <x-image-cropper
                        name="foto"
                        label="Foto Profil"
                        :aspectRatio="1"
                        :maxWidth="300"
                        :existingImage="$warga->foto ? asset('uploads/' . $warga->foto) : null"
                    />
                    @error('foto')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <!-- Status Tinggal -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Tinggal <span class="text-red-500">*</span></label>
                    <select name="status_tinggal" required class="select2 w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="tetap" {{ old('status_tinggal', $warga->status_tinggal) == 'tetap' ? 'selected' : '' }}>Tetap</option>
                        <option value="kontrak" {{ old('status_tinggal', $warga->status_tinggal) == 'kontrak' ? 'selected' : '' }}>Kontrak</option>
                    </select>
                </div>

                <!-- Status Kawin -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Perkawinan <span class="text-red-500">*</span></label>
                    <select name="status_kawin" required class="select2 w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="belum_kawin" {{ old('status_kawin', $warga->status_kawin) == 'belum_kawin' ? 'selected' : '' }}>Belum Kawin</option>
                        <option value="kawin" {{ old('status_kawin', $warga->status_kawin) == 'kawin' ? 'selected' : '' }}>Kawin</option>
                        <option value="cerai_hidup" {{ old('status_kawin', $warga->status_kawin) == 'cerai_hidup' ? 'selected' : '' }}>Cerai Hidup</option>
                        <option value="cerai_mati" {{ old('status_kawin', $warga->status_kawin) == 'cerai_mati' ? 'selected' : '' }}>Cerai Mati</option>
                    </select>
                </div>

                <!-- Agama -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Agama <span class="text-red-500">*</span></label>
                    <select name="agama" required class="select2 w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="Islam" {{ old('agama', $warga->agama) == 'Islam' ? 'selected' : '' }}>Islam</option>
                        <option value="Kristen" {{ old('agama', $warga->agama) == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                        <option value="Katolik" {{ old('agama', $warga->agama) == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                        <option value="Hindu" {{ old('agama', $warga->agama) == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                        <option value="Buddha" {{ old('agama', $warga->agama) == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                        <option value="Konghucu" {{ old('agama', $warga->agama) == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                    </select>
                </div>

                <!-- Hubungan Keluarga -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hubungan dalam KK <span class="text-red-500">*</span></label>
                    <select name="hubungan_keluarga" required class="select2 w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="kepala" {{ old('hubungan_keluarga', $warga->hubungan_keluarga) == 'kepala' ? 'selected' : '' }}>Kepala Keluarga</option>
                        <option value="istri" {{ old('hubungan_keluarga', $warga->hubungan_keluarga) == 'istri' ? 'selected' : '' }}>Istri</option>
                        <option value="anak" {{ old('hubungan_keluarga', $warga->hubungan_keluarga) == 'anak' ? 'selected' : '' }}>Anak</option>
                        <option value="menantu" {{ old('hubungan_keluarga', $warga->hubungan_keluarga) == 'menantu' ? 'selected' : '' }}>Menantu</option>
                        <option value="cucu" {{ old('hubungan_keluarga', $warga->hubungan_keluarga) == 'cucu' ? 'selected' : '' }}>Cucu</option>
                        <option value="orang_tua" {{ old('hubungan_keluarga', $warga->hubungan_keluarga) == 'orang_tua' ? 'selected' : '' }}>Orang Tua</option>
                        <option value="lainnya" {{ old('hubungan_keluarga', $warga->hubungan_keluarga) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <!-- Is Kepala Keluarga -->
                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_kepala_keluarga" value="1" {{ old('is_kepala_keluarga', $warga->is_kepala_keluarga) ? 'checked' : '' }}
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Kepala Keluarga</span>
                    </label>
                </div>

                <!-- Alamat -->
                <div class="md:col-span-2 lg:col-span-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                    <textarea name="alamat" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">{{ old('alamat', $warga->alamat) }}</textarea>
                </div>
            </div>
        </div>

        <!-- Data Ekonomi -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-briefcase text-green-500 mr-2"></i>
                Data Ekonomi
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan</label>
                    <select name="pekerjaan" class="select2 w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih...</option>
                        <option value="Belum/Tidak Bekerja" {{ old('pekerjaan', $warga->pekerjaan) == 'Belum/Tidak Bekerja' ? 'selected' : '' }}>Belum/Tidak Bekerja</option>
                        <option value="Pelajar/Mahasiswa" {{ old('pekerjaan', $warga->pekerjaan) == 'Pelajar/Mahasiswa' ? 'selected' : '' }}>Pelajar/Mahasiswa</option>
                        <option value="Mengurus Rumah Tangga" {{ old('pekerjaan', $warga->pekerjaan) == 'Mengurus Rumah Tangga' ? 'selected' : '' }}>Mengurus Rumah Tangga</option>
                        <option value="PNS" {{ old('pekerjaan', $warga->pekerjaan) == 'PNS' ? 'selected' : '' }}>PNS</option>
                        <option value="TNI/Polri" {{ old('pekerjaan', $warga->pekerjaan) == 'TNI/Polri' ? 'selected' : '' }}>TNI/Polri</option>
                        <option value="Karyawan Swasta" {{ old('pekerjaan', $warga->pekerjaan) == 'Karyawan Swasta' ? 'selected' : '' }}>Karyawan Swasta</option>
                        <option value="Wiraswasta" {{ old('pekerjaan', $warga->pekerjaan) == 'Wiraswasta' ? 'selected' : '' }}>Wiraswasta</option>
                        <option value="Buruh Harian Lepas" {{ old('pekerjaan', $warga->pekerjaan) == 'Buruh Harian Lepas' ? 'selected' : '' }}>Buruh Harian Lepas</option>
                        <option value="Petani/Pekebun" {{ old('pekerjaan', $warga->pekerjaan) == 'Petani/Pekebun' ? 'selected' : '' }}>Petani/Pekebun</option>
                        <option value="Pensiunan" {{ old('pekerjaan', $warga->pekerjaan) == 'Pensiunan' ? 'selected' : '' }}>Pensiunan</option>
                        <option value="Lainnya" {{ old('pekerjaan', $warga->pekerjaan) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Pekerjaan</label>
                    <select name="status_pekerjaan" class="select2 w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih...</option>
                        <option value="tetap" {{ old('status_pekerjaan', $warga->status_pekerjaan) == 'tetap' ? 'selected' : '' }}>Tetap</option>
                        <option value="tidak_tetap" {{ old('status_pekerjaan', $warga->status_pekerjaan) == 'tidak_tetap' ? 'selected' : '' }}>Tidak Tetap</option>
                        <option value="pengangguran" {{ old('status_pekerjaan', $warga->status_pekerjaan) == 'pengangguran' ? 'selected' : '' }}>Pengangguran/Belum Kerja</option>
                        <option value="pelajar" {{ old('status_pekerjaan', $warga->status_pekerjaan) == 'pelajar' ? 'selected' : '' }}>Pelajar/Mahasiswa</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Penghasilan Bulanan</label>
                    <select name="penghasilan" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih...</option>
                        <option value="<500000" {{ old('penghasilan', $warga->penghasilan) == '<500000' ? 'selected' : '' }}>< Rp 500.000</option>
                        <option value="500000-1000000" {{ old('penghasilan', $warga->penghasilan) == '500000-1000000' ? 'selected' : '' }}>Rp 500.000 - 1.000.000</option>
                        <option value="1000000-2500000" {{ old('penghasilan', $warga->penghasilan) == '1000000-2500000' ? 'selected' : '' }}>Rp 1.000.000 - 2.500.000</option>
                        <option value=">2500000" {{ old('penghasilan', $warga->penghasilan) == '>2500000' ? 'selected' : '' }}>> Rp 2.500.000</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Rumah</label>
                    <select name="status_rumah" class="select2 w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih...</option>
                        <option value="milik_sendiri" {{ old('status_rumah', $warga->status_rumah) == 'milik_sendiri' ? 'selected' : '' }}>Milik Sendiri</option>
                        <option value="milik_orang_tua" {{ old('status_rumah', $warga->status_rumah) == 'milik_orang_tua' ? 'selected' : '' }}>Milik Orang Tua</option>
                        <option value="sewa" {{ old('status_rumah', $warga->status_rumah) == 'sewa' ? 'selected' : '' }}>Sewa/Kontrak</option>
                        <option value="dinas" {{ old('status_rumah', $warga->status_rumah) == 'dinas' ? 'selected' : '' }}>Dinas</option>
                        <option value="menumpang" {{ old('status_rumah', $warga->status_rumah) == 'menumpang' ? 'selected' : '' }}>Menumpang</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kepemilikan Kendaraan</label>
                    <select name="kendaraan" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Pilih...</option>
                        <option value="tidak_ada" {{ old('kendaraan', $warga->kendaraan) == 'tidak_ada' ? 'selected' : '' }}>Tidak Ada</option>
                        <option value="motor" {{ old('kendaraan', $warga->kendaraan) == 'motor' ? 'selected' : '' }}>Motor</option>
                        <option value="mobil" {{ old('kendaraan', $warga->kendaraan) == 'mobil' ? 'selected' : '' }}>Mobil</option>
                        <option value="motor_mobil" {{ old('kendaraan', $warga->kendaraan) == 'motor_mobil' ? 'selected' : '' }}>Motor & Mobil</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Tanggungan</label>
                    <input type="number" name="jumlah_tanggungan" value="{{ old('jumlah_tanggungan', $warga->jumlah_tanggungan) }}" min="0"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
        </div>

        <!-- Data Kondisi Khusus -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-heart text-red-500 mr-2"></i>
                Kondisi Khusus
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi Kesehatan</label>
                    <select name="kondisi_khusus" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="sehat" {{ old('kondisi_khusus', $warga->kondisi_khusus) == 'sehat' ? 'selected' : '' }}>Sehat</option>
                        <option value="hamil" {{ old('kondisi_khusus', $warga->kondisi_khusus) == 'hamil' ? 'selected' : '' }}>Sedang Hamil</option>
                        <option value="menyusui" {{ old('kondisi_khusus', $warga->kondisi_khusus) == 'menyusui' ? 'selected' : '' }}>Menyusui</option>
                        <option value="sakit_kronis" {{ old('kondisi_khusus', $warga->kondisi_khusus) == 'sakit_kronis' ? 'selected' : '' }}>Sakit Kronis</option>
                    </select>
                </div>

                <div class="flex items-center space-x-6">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_disabilitas" value="1" {{ old('is_disabilitas', $warga->is_disabilitas) ? 'checked' : '' }}
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Penyandang Disabilitas</span>
                    </label>
                </div>

                <div class="flex items-center">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="is_janda_duda" value="1" {{ old('is_janda_duda', $warga->is_janda_duda) ? 'checked' : '' }}
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Janda/Duda</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-end space-x-3">
            <a href="{{ route('warga.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                Batal
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-save mr-2"></i>
                Simpan Perubahan
            </button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    // Auto Title Case - capitalize first letter of each word
    function toTitleCase(str) {
        return str.toLowerCase().replace(/(?:^|\s)\S/g, function(char) {
            return char.toUpperCase();
        });
    }

    // Debounce function to delay API calls
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Apply auto title case to specific inputs
    document.addEventListener('DOMContentLoaded', function() {
        const titleCaseFields = [
            'input[name="nama_depan"]',
            'input[name="nama_belakang"]',
            'input[name="nama_alias"]',
            'input[name="tempat_lahir"]',
            'textarea[name="alamat"]'
        ];

        titleCaseFields.forEach(function(selector) {
            const element = document.querySelector(selector);
            if (element) {
                element.addEventListener('input', function(e) {
                    const start = this.selectionStart;
                    const end = this.selectionEnd;
                    this.value = toTitleCase(this.value);
                    this.setSelectionRange(start, end);
                });
            }
        });

        // NIK Validation
        const nikInput = document.querySelector('input[name="nik"]');
        const currentWargaId = {{ $warga->id }};

        if (nikInput) {
            // Create feedback element
            const feedbackEl = document.createElement('p');
            feedbackEl.className = 'text-xs mt-1 hidden';
            feedbackEl.id = 'nik-feedback';
            nikInput.parentNode.appendChild(feedbackEl);

            // Create loading indicator
            const loadingEl = document.createElement('span');
            loadingEl.className = 'absolute right-3 top-1/2 transform -translate-y-1/2 hidden';
            loadingEl.id = 'nik-loading';
            loadingEl.innerHTML = '<i class="fas fa-spinner fa-spin text-gray-400"></i>';
            nikInput.parentNode.style.position = 'relative';
            nikInput.parentNode.appendChild(loadingEl);

            const checkNik = debounce(function(nik) {
                if (nik.length !== 16) {
                    feedbackEl.classList.add('hidden');
                    nikInput.classList.remove('border-red-500', 'border-green-500');
                    nikInput.classList.add('border-gray-300');
                    return;
                }

                loadingEl.classList.remove('hidden');

                fetch(`{{ route('warga.check-nik') }}?nik=${nik}&exclude_id=${currentWargaId}`)
                    .then(response => response.json())
                    .then(data => {
                        loadingEl.classList.add('hidden');
                        feedbackEl.classList.remove('hidden');

                        if (data.exists) {
                            nikInput.classList.remove('border-gray-300', 'border-green-500');
                            nikInput.classList.add('border-red-500');
                            feedbackEl.className = 'text-xs mt-1 text-red-500';
                            feedbackEl.innerHTML = '<i class="fas fa-exclamation-circle mr-1"></i>' + data.message;
                        } else if (data.valid) {
                            nikInput.classList.remove('border-gray-300', 'border-red-500');
                            nikInput.classList.add('border-green-500');
                            feedbackEl.className = 'text-xs mt-1 text-green-500';
                            feedbackEl.innerHTML = '<i class="fas fa-check-circle mr-1"></i>NIK tersedia';
                        }
                    })
                    .catch(error => {
                        loadingEl.classList.add('hidden');
                        console.error('Error checking NIK:', error);
                    });
            }, 500);

            nikInput.addEventListener('input', function(e) {
                // Only allow numbers
                this.value = this.value.replace(/[^0-9]/g, '');
                checkNik(this.value);
            });
        }
    });
</script>
@endpush
