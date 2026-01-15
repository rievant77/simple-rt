@props([
    'name' => 'foto',
    'aspectRatio' => 1,
    'maxWidth' => 300,
    'existingImage' => null,
    'label' => 'Foto Profil'
])

<div x-data="imageCropper('{{ $name }}', {{ $aspectRatio }}, {{ $maxWidth }}, '{{ $existingImage }}')" class="space-y-3">
    <label class="block text-sm font-medium text-gray-700">{{ $label }}</label>

    <!-- Hidden input for cropped image data -->
    <input type="hidden" :name="inputName" x-ref="croppedData" :value="croppedImageData">

    <!-- File input (hidden) -->
    <input type="file" accept="image/*" class="hidden" x-ref="fileInput" @change="handleFileSelect">

    <div class="flex items-center space-x-4">
        <!-- Image Preview -->
        <div class="w-24 h-24 rounded-full border-2 border-dashed border-gray-300 flex items-center justify-center overflow-hidden bg-gray-50"
             :class="{ 'border-solid border-blue-500': croppedImageData || existingImage }">
            <template x-if="croppedImageData">
                <img :src="croppedImageData" class="w-full h-full object-cover">
            </template>
            <template x-if="!croppedImageData && existingImage">
                <img :src="existingImage" class="w-full h-full object-cover">
            </template>
            <template x-if="!croppedImageData && !existingImage">
                <i class="fas fa-user text-4xl text-gray-300"></i>
            </template>
        </div>

        <!-- Buttons -->
        <div class="space-y-2">
            <button type="button" @click="$refs.fileInput.click()"
                    class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50 transition flex items-center">
                <i class="fas fa-camera mr-2"></i>
                <span x-text="croppedImageData || existingImage ? 'Ganti Foto' : 'Pilih Foto'"></span>
            </button>
            <template x-if="croppedImageData">
                <button type="button" @click="removeCroppedImage()"
                        class="px-4 py-2 bg-red-50 border border-red-200 rounded-lg text-sm text-red-600 hover:bg-red-100 transition flex items-center">
                    <i class="fas fa-trash mr-2"></i>Hapus
                </button>
            </template>
        </div>
    </div>
    <p class="text-xs text-gray-400">Format: JPG, PNG. Akan di-crop menjadi {{ $maxWidth }}x{{ $maxWidth }}px</p>

    <!-- Cropper Modal -->
    <div x-show="showModal" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/60" @click="closeModal()"></div>

        <!-- Modal Content -->
        <div class="relative bg-white rounded-2xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-hidden z-10">
            <!-- Header -->
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-blue-600 to-indigo-600">
                <h3 class="text-lg font-semibold text-white flex items-center">
                    <i class="fas fa-crop-alt mr-2"></i>Crop Foto
                </h3>
            </div>

            <!-- Cropper Area -->
            <div class="p-6">
                <div class="w-full h-64 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center">
                    <img x-ref="cropperImage" class="max-w-full max-h-full" style="display: block;">
                </div>
            </div>

            <!-- Footer -->
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <button type="button" @click="zoomIn()" class="p-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50" title="Zoom In">
                        <i class="fas fa-search-plus text-gray-600"></i>
                    </button>
                    <button type="button" @click="zoomOut()" class="p-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50" title="Zoom Out">
                        <i class="fas fa-search-minus text-gray-600"></i>
                    </button>
                    <button type="button" @click="rotate()" class="p-2 bg-white border border-gray-300 rounded-lg hover:bg-gray-50" title="Rotate">
                        <i class="fas fa-redo text-gray-600"></i>
                    </button>
                </div>
                <div class="flex items-center space-x-3">
                    <button type="button" @click="closeModal()"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                        Batal
                    </button>
                    <button type="button" @click="cropImage()"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center">
                        <i class="fas fa-check mr-2"></i>Crop & Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
function imageCropper(inputName, aspectRatio, maxWidth, existingImage) {
    return {
        inputName: inputName,
        aspectRatio: aspectRatio,
        maxWidth: maxWidth,
        existingImage: existingImage || null,
        showModal: false,
        cropper: null,
        croppedImageData: '',

        handleFileSelect(event) {
            const file = event.target.files[0];
            if (!file) return;

            // Validate file type
            if (!file.type.startsWith('image/')) {
                alert('Harap pilih file gambar (JPG, PNG, dll)');
                return;
            }

            // Read and show in modal
            const reader = new FileReader();
            reader.onload = (e) => {
                this.$refs.cropperImage.src = e.target.result;
                this.showModal = true;

                // Initialize cropper after image loads
                this.$nextTick(() => {
                    setTimeout(() => {
                        this.initCropper();
                    }, 100);
                });
            };
            reader.readAsDataURL(file);
        },

        initCropper() {
            if (this.cropper) {
                this.cropper.destroy();
            }

            this.cropper = new Cropper(this.$refs.cropperImage, {
                aspectRatio: this.aspectRatio,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 0.8,
                restore: false,
                guides: true,
                center: true,
                highlight: false,
                cropBoxMovable: true,
                cropBoxResizable: true,
                toggleDragModeOnDblclick: false,
            });
        },

        cropImage() {
            if (!this.cropper) return;

            const canvas = this.cropper.getCroppedCanvas({
                width: this.maxWidth,
                height: this.maxWidth,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });

            this.croppedImageData = canvas.toDataURL('image/jpeg', 0.9);
            this.closeModal();
        },

        closeModal() {
            this.showModal = false;
            if (this.cropper) {
                this.cropper.destroy();
                this.cropper = null;
            }
            // Reset file input
            this.$refs.fileInput.value = '';
        },

        removeCroppedImage() {
            this.croppedImageData = '';
        },

        zoomIn() {
            if (this.cropper) this.cropper.zoom(0.1);
        },

        zoomOut() {
            if (this.cropper) this.cropper.zoom(-0.1);
        },

        rotate() {
            if (this.cropper) this.cropper.rotate(90);
        }
    };
}
</script>
@endpush
@endonce
