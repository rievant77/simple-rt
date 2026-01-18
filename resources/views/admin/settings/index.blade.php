@extends('layouts.admin')

@section('title', 'Pengaturan Surat')
@section('header', 'Pengaturan Template Surat')
@section('subheader', 'Konfigurasi kop surat dan tanda tangan')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
    <span class="mx-2">/</span>
    <span class="text-blue-600">Pengaturan Surat</span>
@endsection

@section('content')
    <div x-data="{ activeTab: 'identity' }">
        <!-- Tabs - Responsive -->
        <div class="mb-6 bg-white rounded-xl shadow-sm border border-gray-200 p-2">
            <div class="flex flex-col sm:flex-row sm:space-x-2 space-y-2 sm:space-y-0">
                <button @click="activeTab = 'identity'"
                    :class="activeTab === 'identity' ? 'bg-blue-600 text-white shadow' : 'text-gray-600 hover:bg-gray-100'"
                    class="flex-1 py-2.5 px-4 rounded-lg text-sm font-medium transition-colors flex items-center justify-center">
                    <i class="fas fa-desktop mr-2"></i>
                    <span class="hidden sm:inline">Identitas Aplikasi</span>
                    <span class="sm:hidden">Identitas</span>
                </button>
                <button @click="activeTab = 'surat'"
                    :class="activeTab === 'surat' ? 'bg-blue-600 text-white shadow' : 'text-gray-600 hover:bg-gray-100'"
                    class="flex-1 py-2.5 px-4 rounded-lg text-sm font-medium transition-colors flex items-center justify-center">
                    <i class="fas fa-mail-bulk mr-2"></i>
                    <span class="hidden sm:inline">Pengaturan Surat</span>
                    <span class="sm:hidden">Surat</span>
                </button>
                <button @click="activeTab = 'umum'"
                    :class="activeTab === 'umum' ? 'bg-blue-600 text-white shadow' : 'text-gray-600 hover:bg-gray-100'"
                    class="flex-1 py-2.5 px-4 rounded-lg text-sm font-medium transition-colors flex items-center justify-center">
                    <i class="fas fa-sliders-h mr-2"></i>
                    <span class="hidden sm:inline">Pengaturan Umum</span>
                    <span class="sm:hidden">Umum</span>
                </button>
            </div>
        </div>

        <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Tab: Identitas Aplikasi -->
            <div x-show="activeTab === 'identity'" class="space-y-6">
                <!-- App Identity -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
                    <h3 class="text-lg font-bold text-gray-900 border-b pb-3 mb-5">
                        <i class="fas fa-id-card mr-2 text-blue-500"></i>Identitas Website
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Website (Login)</label>
                            <input type="text" name="app_name" value="{{ $settings['app_name'] ?? config('app.name') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                   placeholder="Contoh: Sistem Informasi RT">
                            <p class="text-xs text-gray-500 mt-1">Ditampilkan di halaman login dan title browser.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Singkat (Sidebar)</label>
                            <input type="text" name="app_alias" value="{{ $settings['app_alias'] ?? 'SI-RT' }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                   placeholder="Contoh: SI-RT">
                            <p class="text-xs text-gray-500 mt-1">Ditampilkan di sidebar saat di-collapse / mobile.</p>
                        </div>
                    </div>
                </div>

                <!-- App Logos -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
                    <h3 class="text-lg font-bold text-gray-900 border-b pb-3 mb-5">
                        <i class="fas fa-images mr-2 text-purple-500"></i>Logo & Ikon
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                        <!-- Login Logo -->
                        <div class="space-y-3" x-data="{
                            preview: '{{ !empty($settings['app_logo_login']) ? asset($settings['app_logo_login']) : '' }}',
                            hasFile: {{ !empty($settings['app_logo_login']) ? 'true' : 'false' }},
                            handleFile(e) {
                                const file = e.target.files[0];
                                if (file) {
                                    this.preview = URL.createObjectURL(file);
                                    this.hasFile = true;
                                }
                            }
                        }">
                            <label class="block text-sm font-medium text-gray-700">Logo Login (Besar)</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:bg-gray-50 transition relative"
                                 :class="{ 'border-green-400 bg-green-50': hasFile }">
                                <template x-if="preview">
                                    <div>
                                        <img :src="preview" class="h-20 mx-auto object-contain mb-2">
                                        <p class="text-xs text-green-600 mb-2">Logo Terpasang</p>
                                    </div>
                                </template>
                                <template x-if="!preview">
                                    <div class="h-20 bg-gray-100 rounded flex items-center justify-center mb-2">
                                        <i class="fas fa-image text-gray-400 text-2xl"></i>
                                    </div>
                                </template>
                                <input type="file" name="app_logo_login" accept="image/*"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                       @change="handleFile($event)">
                                <span class="text-xs text-gray-500">Klik untuk upload (PNG/JPG)</span>
                            </div>
                        </div>

                        <!-- Sidebar Logo -->
                        <div class="space-y-3" x-data="{
                            preview: '{{ !empty($settings['app_logo_sidebar']) ? asset($settings['app_logo_sidebar']) : '' }}',
                            hasFile: {{ !empty($settings['app_logo_sidebar']) ? 'true' : 'false' }},
                            handleFile(e) {
                                const file = e.target.files[0];
                                if (file) {
                                    this.preview = URL.createObjectURL(file);
                                    this.hasFile = true;
                                }
                            }
                        }">
                            <label class="block text-sm font-medium text-gray-700">Logo Sidebar (Kecil)</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:bg-gray-50 transition relative"
                                 :class="{ 'border-green-400 bg-green-50': hasFile }">
                                <template x-if="preview">
                                    <div>
                                        <img :src="preview" class="h-10 mx-auto object-contain mb-2 bg-blue-600 rounded p-1">
                                        <p class="text-xs text-green-600 mb-2">Logo Terpasang</p>
                                    </div>
                                </template>
                                <template x-if="!preview">
                                    <div class="h-10 bg-gray-100 rounded flex items-center justify-center mb-2">
                                        <i class="fas fa-image text-gray-400"></i>
                                    </div>
                                </template>
                                <input type="file" name="app_logo_sidebar" accept="image/*"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                       @change="handleFile($event)">
                                <span class="text-xs text-gray-500">Klik untuk upload (PNG/JPG)</span>
                            </div>
                        </div>

                        <!-- Favicon -->
                        <div class="space-y-3" x-data="{
                            preview: '{{ !empty($settings['app_favicon']) ? asset($settings['app_favicon']) : '' }}',
                            hasFile: {{ !empty($settings['app_favicon']) ? 'true' : 'false' }},
                            handleFile(e) {
                                const file = e.target.files[0];
                                if (file) {
                                    this.preview = URL.createObjectURL(file);
                                    this.hasFile = true;
                                }
                            }
                        }">
                            <label class="block text-sm font-medium text-gray-700">Favicon (Browser Tab)</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:bg-gray-50 transition relative"
                                 :class="{ 'border-green-400 bg-green-50': hasFile }">
                                <template x-if="preview">
                                    <div>
                                        <img :src="preview" class="h-8 w-8 mx-auto object-contain mb-2">
                                        <p class="text-xs text-green-600 mb-2">Terpasang</p>
                                    </div>
                                </template>
                                <template x-if="!preview">
                                    <div class="h-8 w-8 mx-auto bg-gray-100 rounded flex items-center justify-center mb-2">
                                        <i class="fas fa-globe text-gray-400"></i>
                                    </div>
                                </template>
                                <input type="file" name="app_favicon" accept="image/*"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                       @change="handleFile($event)">
                                <span class="text-xs text-gray-500">Klik untuk upload (.ico/png)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab: Pengaturan Surat -->
            <div x-show="activeTab === 'surat'" class="space-y-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Identitas RT/RW -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
                        <h3 class="text-lg font-bold text-gray-900 border-b pb-3 mb-5">
                            <i class="fas fa-building mr-2 text-blue-500"></i>Identitas RT/RW
                        </h3>

                        <div class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama RT <span class="text-red-500">*</span></label>
                                    <input type="text" name="nama_rt" value="{{ $settings['nama_rt'] ?? 'RT 03' }}" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                           placeholder="RT 03">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama RW <span class="text-red-500">*</span></label>
                                    <input type="text" name="nama_rw" value="{{ $settings['nama_rw'] ?? 'RW 03' }}" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                           placeholder="RW 03">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kelurahan <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_kelurahan" value="{{ $settings['nama_kelurahan'] ?? 'Gasol' }}" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                       placeholder="Gasol">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kecamatan <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_kecamatan" value="{{ $settings['nama_kecamatan'] ?? 'Cugenang' }}" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                       placeholder="Cugenang">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kota/Kabupaten <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_kota" value="{{ $settings['nama_kota'] ?? 'Cianjur' }}" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                       placeholder="Cianjur">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Sekretariat <span class="text-red-500">*</span></label>
                                <input type="text" name="alamat_sekretariat" value="{{ $settings['alamat_sekretariat'] ?? '' }}" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                       placeholder="Jl. Mawar No. 12, Kode Pos 12345">
                            </div>
                        </div>
                    </div>

                    <!-- Tanda Tangan & Gaya -->
                    <div class="space-y-6">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
                            <h3 class="text-lg font-bold text-gray-900 border-b pb-3 mb-5">
                                <i class="fas fa-signature mr-2 text-green-500"></i>Tanda Tangan
                            </h3>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ketua RT <span class="text-red-500">*</span></label>
                                    <input type="text" name="nama_penandatangan" value="{{ $settings['nama_penandatangan'] ?? '' }}" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                           placeholder="Nama lengkap Ketua RT">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan Ketua RT <span class="text-red-500">*</span></label>
                                    <input type="text" name="jabatan_penandatangan" value="{{ $settings['jabatan_penandatangan'] ?? '' }}" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                           placeholder="Ketua RT 03 RW 03">
                                </div>

                                <hr class="my-4 border-gray-200">

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Wakil RT</label>
                                    <input type="text" name="nama_wakil_rt" value="{{ $settings['nama_wakil_rt'] ?? '' }}"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                           placeholder="Nama lengkap Wakil Ketua RT">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan Wakil RT</label>
                                    <input type="text" name="jabatan_wakil_rt" value="{{ $settings['jabatan_wakil_rt'] ?? 'Wakil Ketua RT' }}"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                           placeholder="Wakil Ketua RT 03 RW 03">
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
                            <h3 class="text-lg font-bold text-gray-900 border-b pb-3 mb-5">
                                <i class="fas fa-font mr-2 text-purple-500"></i>Gaya Surat
                            </h3>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Huruf (Font)</label>
                                    <select name="font_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        <option value="Times New Roman" {{ ($settings['font_type'] ?? '') == 'Times New Roman' ? 'selected' : '' }}>Times New Roman</option>
                                        <option value="Arial" {{ ($settings['font_type'] ?? '') == 'Arial' ? 'selected' : '' }}>Arial</option>
                                        <option value="Georgia" {{ ($settings['font_type'] ?? '') == 'Georgia' ? 'selected' : '' }}>Georgia</option>
                                        <option value="Verdana" {{ ($settings['font_type'] ?? '') == 'Verdana' ? 'selected' : '' }}>Verdana</option>
                                        <option value="Courier New" {{ ($settings['font_type'] ?? '') == 'Courier New' ? 'selected' : '' }}>Courier New</option>
                                    </select>
                                </div>

                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Format Nomor Surat Personal</label>
                                        <input type="text" name="format_nomor_surat" value="{{ $settings['format_nomor_surat'] ?? '{no}/{rt}/{rw}/{bulan}/{tahun}' }}"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 font-mono text-sm"
                                               placeholder="{no}/{rt}/{rw}/{bulan}/{tahun}">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Format Nomor Surat Publik</label>
                                        <input type="text" name="format_nomor_surat_publik" value="{{ $settings['format_nomor_surat_publik'] ?? '{no}/UND/{rt}/{bulan}/{tahun}' }}"
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 font-mono text-sm"
                                               placeholder="{no}/UND/{rt}/{bulan}/{tahun}">
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Ukuran Font</label>
                                        <select name="font_size" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                            @foreach([10, 11, 12, 13, 14, 16] as $size)
                                            <option value="{{ $size }}" {{ ($settings['font_size'] ?? '12') == $size ? 'selected' : '' }}>{{ $size }} pt</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Ukuran Kertas</label>
                                        <select name="paper_size" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                            <option value="A4" {{ ($settings['paper_size'] ?? 'A4') == 'A4' ? 'selected' : '' }}>A4</option>
                                            <option value="F4" {{ ($settings['paper_size'] ?? '') == 'F4' ? 'selected' : '' }}>F4/Folio</option>
                                            <option value="Letter" {{ ($settings['paper_size'] ?? '') == 'Letter' ? 'selected' : '' }}>Letter</option>
                                            <option value="Legal" {{ ($settings['paper_size'] ?? '') == 'Legal' ? 'selected' : '' }}>Legal</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Ukuran Logo Kop <span class="text-gray-400">(px)</span></label>
                                    <input type="range" name="logo_size" min="40" max="120" step="5" value="{{ $settings['logo_size'] ?? '80' }}"
                                           class="w-full"
                                           oninput="
                                                document.getElementById('logoSizeValue').textContent = this.value + 'px';
                                                var scaledSize = this.value * 0.6;
                                                var logo = document.getElementById('previewLogo');
                                                var spacer = document.getElementById('previewSpacer');
                                                if(logo) { logo.style.width = scaledSize + 'px'; logo.style.height = scaledSize + 'px'; }
                                                if(spacer) { spacer.style.width = scaledSize + 'px'; }
                                           ">
                                    <div class="flex justify-between text-xs text-gray-500 mt-1">
                                        <span>40px</span>
                                        <span id="logoSizeValue">{{ $settings['logo_size'] ?? '80' }}px</span>
                                        <span>120px</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6" x-data="{
                            preview: '{{ !empty($settings['logo_surat']) ? asset($settings['logo_surat']) : '' }}',
                            hasFile: {{ !empty($settings['logo_surat']) ? 'true' : 'false' }},
                            fileName: '',
                            handleFile(e) {
                                const file = e.target.files[0];
                                if (file) {
                                    this.preview = URL.createObjectURL(file);
                                    this.hasFile = true;
                                    this.fileName = file.name;
                                }
                            }
                        }">
                            <h3 class="text-lg font-bold text-gray-900 border-b pb-3 mb-5">
                                <i class="fas fa-image mr-2 text-orange-500"></i>Logo Kop Surat
                            </h3>

                            <div class="space-y-4">
                                <template x-if="preview">
                                    <div class="flex items-center space-x-4 p-3 bg-gray-50 rounded-lg border-2"
                                         :class="fileName ? 'border-green-400 bg-green-50' : 'border-gray-200'">
                                        <img :src="preview" alt="Logo" class="h-16 object-contain">
                                        <div class="flex-1">
                                            <p class="text-sm text-gray-600" x-text="fileName ? 'Preview: ' + fileName : 'Logo saat ini'"></p>
                                            <template x-if="fileName">
                                                <p class="text-xs text-green-600">File baru akan diupload saat disimpan</p>
                                            </template>
                                        </div>
                                    </div>
                                </template>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1" x-text="hasFile && !fileName ? 'Ganti Logo' : 'Upload Logo'"></label>
                                    <input type="file" name="logo_surat" accept="image/*"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700"
                                           @change="handleFile($event)">
                                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG. Maks 2MB</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab: Pengaturan Umum -->
            <div x-show="activeTab === 'umum'" class="space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6">
                    <h3 class="text-lg font-bold text-gray-900 border-b pb-3 mb-5">
                        <i class="fas fa-shield-alt mr-2 text-green-500"></i>Pengaturan Ronda
                    </h3>

                    <div class="space-y-4">
                        <div class="max-w-md" x-data="{
                            rawValue: {{ $settings['nominal_denda_ronda'] ?? 10000 }},
                            get formattedValue() {
                                return new Intl.NumberFormat('id-ID').format(this.rawValue);
                            },
                            updateValue(e) {
                                let val = e.target.value.replace(/\D/g, '');
                                this.rawValue = val ? parseInt(val) : 0;
                                e.target.value = this.formattedValue;
                            }
                        }">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nominal Denda Ronda (Rp)</label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">Rp</span>
                                <input type="text"
                                       :value="formattedValue"
                                       @input="updateValue($event)"
                                       class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                       placeholder="10.000">
                                <input type="hidden" name="nominal_denda_ronda" :value="rawValue">
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Nominal denda untuk warga yang Alpa (tidak hadir tanpa keterangan) saat ronda.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-end space-y-3 sm:space-y-0 sm:space-x-3 mt-6">
                <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition text-center">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                    <i class="fas fa-save mr-2"></i>
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

    <!-- Preview Section - Hidden on Mobile -->
    <div class="mt-8 bg-white rounded-xl shadow-sm border border-gray-200 p-4 sm:p-6 hidden sm:block">
        <h3 class="text-lg font-bold text-gray-900 border-b pb-3 mb-5">
            <i class="fas fa-eye mr-2 text-blue-500"></i>Preview Kop Surat
        </h3>

        <div class="bg-gray-50 p-4 sm:p-8 rounded-lg overflow-x-auto">
            <div class="bg-white min-w-[400px] max-w-lg mx-auto p-6 sm:p-8 shadow border-b-4 border-double border-black" style="font-family: '{{ $settings['font_type'] ?? 'Times New Roman' }}', serif;">
                <div class="flex items-center justify-center">
                    @if(!empty($settings['logo_surat']))
                    <div class="flex-shrink-0 mr-3">
                        <img id="previewLogo" src="{{ asset($settings['logo_surat']) }}" alt="Logo"
                             style="height: {{ ($settings['logo_size'] ?? 80) * 0.6 }}px; width: {{ ($settings['logo_size'] ?? 80) * 0.6 }}px; object-fit: contain;"
                             onerror="this.src='https://ui-avatars.com/api/?name=Logo&background=random&size=64'">
                    </div>
                    @endif
                    <div class="text-center flex-1">
                        <h2 class="text-base sm:text-lg font-bold uppercase">RUKUN TETANGGA {{ str_replace('RT ', '', $settings['nama_rt'] ?? '03') }} RUKUN WARGA {{ str_replace('RW ', '', $settings['nama_rw'] ?? '03') }}</h2>
                        <h3 class="text-sm sm:text-base font-bold uppercase">{{ strtoupper($settings['nama_kelurahan'] ?? 'KELURAHAN') }} {{ strtoupper($settings['nama_kecamatan'] ?? 'KECAMATAN') }}</h3>
                        <p class="text-xs sm:text-sm">Sekretariat: {{ $settings['alamat_sekretariat'] ?? 'Alamat Sekretariat' }}</p>
                    </div>
                    @if(!empty($settings['logo_surat']))
                    <div class="flex-shrink-0 ml-3">
                        <div id="previewSpacer" style="width: {{ ($settings['logo_size'] ?? 80) * 0.6 }}px;"></div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Preview Toggle -->
    <div class="mt-8 sm:hidden">
        <div x-data="{ showPreview: false }">
            <button type="button" @click="showPreview = !showPreview"
                    class="w-full px-4 py-3 bg-white rounded-xl shadow-sm border border-gray-200 flex items-center justify-between">
                <span class="font-medium text-gray-700">
                    <i class="fas fa-eye mr-2 text-blue-500"></i>Lihat Preview Kop Surat
                </span>
                <i class="fas" :class="showPreview ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
            </button>
            <div x-show="showPreview" x-transition class="mt-3 bg-white rounded-xl shadow-sm border border-gray-200 p-4 overflow-x-auto">
                <div class="bg-white min-w-[320px] p-4 shadow border-b-4 border-double border-black" style="font-family: '{{ $settings['font_type'] ?? 'Times New Roman' }}', serif;">
                    <div class="text-center">
                        <h2 class="text-sm font-bold uppercase">RT {{ str_replace('RT ', '', $settings['nama_rt'] ?? '03') }} RW {{ str_replace('RW ', '', $settings['nama_rw'] ?? '03') }}</h2>
                        <h3 class="text-xs font-bold uppercase">{{ strtoupper($settings['nama_kelurahan'] ?? 'KELURAHAN') }}</h3>
                        <p class="text-xs">{{ $settings['alamat_sekretariat'] ?? 'Alamat' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
