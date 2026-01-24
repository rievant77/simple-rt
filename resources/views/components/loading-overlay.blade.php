<!-- Loading Overlay Component -->
<div id="loading-overlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[9999] hidden items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-sm w-full mx-4 text-center">
        <!-- Spinner -->
        <div class="relative w-20 h-20 mx-auto mb-6">
            <div class="absolute inset-0 border-4 border-blue-200 rounded-full"></div>
            <div class="absolute inset-0 border-4 border-blue-600 rounded-full animate-spin border-t-transparent"></div>
            <div class="absolute inset-2 border-4 border-indigo-200 rounded-full"></div>
            <div class="absolute inset-2 border-4 border-indigo-600 rounded-full animate-spin border-b-transparent" style="animation-direction: reverse; animation-duration: 0.8s;"></div>
        </div>

        <!-- Title -->
        <h3 id="loading-title" class="text-lg font-bold text-gray-900 mb-2">Memproses...</h3>

        <!-- Message -->
        <p id="loading-message" class="text-sm text-gray-500">Mohon tunggu sebentar</p>

        <!-- Progress bar (optional) -->
        <div id="loading-progress" class="mt-4 hidden">
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div id="loading-progress-bar" class="bg-gradient-to-r from-blue-500 to-indigo-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
            </div>
            <p id="loading-progress-text" class="text-xs text-gray-400 mt-1"></p>
        </div>
    </div>
</div>

<script>
// Loading Overlay Functions
const LoadingOverlay = {
    show: function(title = 'Memproses...', message = 'Mohon tunggu sebentar') {
        const overlay = document.getElementById('loading-overlay');
        const titleEl = document.getElementById('loading-title');
        const messageEl = document.getElementById('loading-message');

        if (titleEl) titleEl.textContent = title;
        if (messageEl) messageEl.textContent = message;

        if (overlay) {
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
        }
    },

    hide: function() {
        const overlay = document.getElementById('loading-overlay');
        if (overlay) {
            overlay.classList.add('hidden');
            overlay.classList.remove('flex');
        }
    },

    updateProgress: function(percent, text = '') {
        const progressContainer = document.getElementById('loading-progress');
        const progressBar = document.getElementById('loading-progress-bar');
        const progressText = document.getElementById('loading-progress-text');

        if (progressContainer) {
            progressContainer.classList.remove('hidden');
        }
        if (progressBar) {
            progressBar.style.width = percent + '%';
        }
        if (progressText && text) {
            progressText.textContent = text;
        }
    }
};

// Auto-attach to forms with loading indicator
document.addEventListener('DOMContentLoaded', function() {
    // Forms with data-loading attribute
    document.querySelectorAll('form[data-loading]').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const title = form.dataset.loadingTitle || 'Memproses...';
            const message = form.dataset.loadingMessage || 'Mohon tunggu sebentar';
            LoadingOverlay.show(title, message);
        });
    });

    // Links with data-loading attribute
    document.querySelectorAll('a[data-loading]').forEach(function(link) {
        link.addEventListener('click', function(e) {
            const title = link.dataset.loadingTitle || 'Mengunduh...';
            const message = link.dataset.loadingMessage || 'Menyiapkan file';
            LoadingOverlay.show(title, message);

            // Auto-hide after some time for download links
            if (link.hasAttribute('download') || link.href.includes('export') || link.href.includes('download')) {
                setTimeout(function() {
                    LoadingOverlay.hide();
                }, 5000);
            }
        });
    });
});

// Global function for easy access
window.showLoading = LoadingOverlay.show;
window.hideLoading = LoadingOverlay.hide;
</script>

<style>
@keyframes pulse-ring {
    0% { transform: scale(0.8); opacity: 0.5; }
    50% { transform: scale(1); opacity: 0.3; }
    100% { transform: scale(0.8); opacity: 0.5; }
}
</style>
