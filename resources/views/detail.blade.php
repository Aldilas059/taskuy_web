<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center">
            <a href="{{ route('dashboard') }}" class="mr-4 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Detail Tugas') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg transition-colors duration-300">
                <div class="p-8 text-gray-900 dark:text-gray-100">
                    
                    <h1 class="text-3xl font-bold mb-2" style="color: #018592;">{{ $task->mata_kuliah }}</h1>
                    <p class="text-lg text-gray-700 dark:text-gray-300 mb-6">Jenis Tugas: {{ $task->jenis_tugas }}</p>
                    
                    <div class="mb-6">
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Deadline:</p>
                        <p class="text-lg font-bold text-red-500 dark:text-red-400">
                            {{ \Carbon\Carbon::parse($task->deadline)->format('d-m-Y H:i') }}
                        </p>
                    </div>

                    <div class="mb-10">
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Deskripsi:</p>
                        <p class="text-md text-gray-800 dark:text-gray-200 whitespace-pre-wrap">{{ $task->deskripsi }}</p>
                    </div>

                    <form action="{{ route('status.tugas', $task->id) }}" method="POST" class="mb-4">
                        @csrf
                        @method('PATCH')
                        <div class="flex items-center justify-between bg-gray-50 dark:bg-gray-700 p-4 rounded-lg mb-6 border border-gray-200 dark:border-gray-600">
                            <label for="is_selesai" class="text-lg font-bold cursor-pointer dark:text-gray-200">Tandai Selesai</label>
                            <input type="checkbox" id="is_selesai" name="is_selesai" value="1" 
                                   class="w-6 h-6 text-cyan-600 bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600 rounded focus:ring-cyan-500 cursor-pointer"
                                   {{ $task->is_selesai ? 'checked' : '' }}>
                        </div>
                        
                        <button type="submit" class="w-full text-white font-bold py-3 px-4 rounded-lg shadow hover:opacity-90 transition mb-3" style="background-color: #018592;">
                            Simpan Status
                        </button>
                    </form>

                    <a href="{{ route('edit.tugas', $task->id) }}" class="block w-full text-center text-white font-bold py-3 px-4 rounded-lg shadow hover:opacity-90 transition mb-3 bg-yellow-500">
                        Edit
                    </a>

                    <form action="{{ route('hapus.tugas', $task->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus tugas ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full text-white font-bold py-3 px-4 rounded-lg shadow hover:opacity-90 transition bg-red-500">
                            Hapus
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>