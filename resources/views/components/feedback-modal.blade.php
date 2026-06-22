{{-- Reusable Livewire feedback modal --}}
<div x-data="{ show: false, message: '', type: 'success' }"
    @show-feedback.window="
        message = $event.detail.message;
        type = $event.detail.type;
        show = true;
        setTimeout(() => show = false, 3000);
    "
    x-show="show" x-transition x-cloak wire:ignore.self
    class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-gray-900 bg-opacity-75"></div>
    <div @click.outside="show = false"
        class="relative bg-white dark:bg-slate-800 rounded-lg shadow-xl p-6 w-full max-w-sm text-center">
        <div x-show="type === 'success'"
            class="w-12 h-12 rounded-full bg-green-100 dark:bg-green-800/50 p-2 flex items-center justify-center mx-auto">
            <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        <div x-show="type === 'error'"
            class="w-12 h-12 rounded-full bg-red-100 dark:bg-red-800/50 p-2 flex items-center justify-center mx-auto">
            <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </div>
        <h3 class="mt-4 text-lg font-medium"
            :class="type === 'success' ? 'text-gray-900 dark:text-gray-100' : 'text-red-600 dark:text-red-400'"
            x-text="type === 'success' ? 'Berhasil!' : 'Gagal!'"></h3>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400" x-text="message"></p>
        <div class="mt-6">
            <button @click="show = false" type="button"
                class="w-full px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-500">
                Tutup
            </button>
        </div>
    </div>
</div>
