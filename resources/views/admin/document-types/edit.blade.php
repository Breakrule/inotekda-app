<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Tipe Dokumen
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800 shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8">
                    <form method="POST" action="{{ route('admin.document-types.update', $documentType) }}">
                        @csrf
                        @method('PATCH')
                        <!-- Nama Dokumen -->
                        <div>
                            <x-input-label for="name" value="Nama Dokumen" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name"
                                :value="old('name', $documentType->name)" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                        <!-- Nilai -->
                        <div class="mt-4">
                            <x-input-label for="score" value="Nilai" />
                            <x-text-input id="score" class="block mt-1 w-full" type="number" name="score"
                                :value="old('score', $documentType->score)" min="0" required />
                            <x-input-error :messages="$errors->get('score')" class="mt-2" />
                        </div>
                        <!-- Status Wajib -->
                        <div class="mt-4">
                            <label for="is_mandatory" class="inline-flex items-center">
                                <input id="is_mandatory" type="checkbox" name="is_mandatory" value="1"
                                    @checked(old('is_mandatory', $documentType->is_mandatory))
                                    class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800">
                                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">Jadikan Dokumen Wajib</span>
                            </label>
                        </div>
                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('admin.document-types.index') }}"
                                class="text-sm text-gray-600 dark:text-gray-400 hover:underline">Batal</a>
                            <x-primary-button class="ms-4">Update</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
