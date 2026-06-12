<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight" style="color: #018592;">
            {{ __('Tambah Tugas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('simpan.tugas') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-2" style="color: #018592;">Mata Kuliah</label>
                            <input type="text" name="mata_kuliah" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-cyan-600 focus:ring-cyan-600" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-2" style="color: #018592;">Jenis Tugas</label>
                            <input type="text" name="jenis_tugas" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-cyan-600 focus:ring-cyan-600" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-bold mb-2" style="color: #018592;">Deskripsi</label>
                            <textarea name="deskripsi" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-cyan-600 focus:ring-cyan-600" required></textarea>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-bold mb-2" style="color: #018592;">Deadline</label>
                            <input type="datetime-local" name="deadline" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-cyan-600 focus:ring-cyan-600" required>
                        </div>

                        <div class="flex items-center justify-between mt-8">
                            <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700 font-bold">
                                Batal
                            </a>
                            <button type="submit" class="text-white font-bold py-2 px-8 rounded focus:outline-none focus:shadow-outline hover:bg-cyan-700" style="background-color: #018592;">
                                Save
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>