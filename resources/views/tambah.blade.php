<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight" style="color: #018592;">
            {{ __('Tambah Tugas Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg transition-colors duration-300">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <form action="{{ route('simpan.tugas') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-2" style="color: #018592;">Mata Kuliah</label>
                            <input type="text" name="mata_kuliah" class="shadow appearance-none border dark:border-gray-600 rounded w-full py-2 px-3 text-gray-700 dark:text-gray-100 bg-white dark:bg-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-cyan-600 focus:ring-cyan-600" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-2" style="color: #018592;">Jenis Tugas</label>
                            <input type="text" name="jenis_tugas" class="shadow appearance-none border dark:border-gray-600 rounded w-full py-2 px-3 text-gray-700 dark:text-gray-100 bg-white dark:bg-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-cyan-600 focus:ring-cyan-600" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-2" style="color: #018592;">Deskripsi</label>
                            <textarea name="deskripsi" rows="3" class="shadow appearance-none border dark:border-gray-600 rounded w-full py-2 px-3 text-gray-700 dark:text-gray-100 bg-white dark:bg-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-cyan-600 focus:ring-cyan-600" required></textarea>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-bold mb-2" style="color: #018592;">Deadline</label>
                            <input type="datetime-local" name="deadline" class="shadow appearance-none border dark:border-gray-600 rounded w-full py-2 px-3 text-gray-700 dark:text-gray-100 bg-white dark:bg-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-cyan-600 focus:ring-cyan-600" required>
                        </div>

                        <div class="flex items-center justify-between mt-8">
                            <a href="{{ route('dashboard') }}" class="text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 font-bold">
                                Batal
                            </a>
                            <button type="submit" class="text-white font-bold py-2 px-8 rounded focus:outline-none focus:shadow-outline hover:bg-cyan-700 transition" style="background-color: #018592;">
                                Simpan Tugas
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>