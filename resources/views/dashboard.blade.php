<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Daftar Tugas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg transition-colors duration-300">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <div class="mb-8 flex justify-between items-center">
                        <h3 class="font-bold text-xl" style="color: #018592;">Jadwal Tugas Anda</h3>
                        <a href="{{ route('tambah.tugas') }}" class="inline-block hover:bg-cyan-700 text-white font-bold py-2 px-4 rounded shadow" style="background-color: #018592;">
                            + Tambah Tugas
                        </a>
                    </div>

                    <div class="mb-8 border-b pb-6 border-gray-200 dark:border-gray-700">
                        <div class="flex justify-between space-x-2 overflow-x-auto px-1 py-2">
                            @foreach($calendar as $day)
                                @php
                                    $isActive = $day->format('Y-m-d') === $selectedDate;
                                @endphp
                                
                                <a href="{{ route('dashboard', ['date' => $day->format('Y-m-d')]) }}" 
                                   class="flex flex-col items-center justify-center min-w-[70px] py-3 px-2 rounded-2xl transition duration-300 {{ $isActive ? 'text-white shadow-lg transform scale-105' : 'bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 border border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600' }}"
                                   style="{{ $isActive ? 'background-color: #018592;' : '' }}">
                                    <span class="text-xs font-semibold mb-1 uppercase">{{ $day->format('D') }}</span>
                                    <span class="text-2xl font-bold">{{ $day->format('d') }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-4">
                        <h4 class="text-gray-600 dark:text-gray-300 font-semibold mb-4">
                            Tugas Deadline: <span style="color: #018592;">{{ $parsedDate->format('d F Y') }}</span>
                        </h4>

                        @if($tasks->isEmpty())
                            <div class="text-center py-12 bg-gray-50 dark:bg-gray-700/50 rounded-xl border border-gray-100 dark:border-gray-600 border-dashed">
                                <p class="text-lg text-gray-500 dark:text-gray-300 font-semibold">Yeay! Tidak ada tugas di tanggal ini. 🎉</p>
                                <p class="text-sm text-gray-400 mt-1">Bisa santai sejenak atau cek tanggal lainnya.</p>
                            </div>
                        @else
                            <div class="grid gap-4 grid-cols-1 md:grid-cols-2">
                                @foreach($tasks as $task)
                                    <a href="{{ route('detail.tugas', $task->id) }}" class="block bg-white dark:bg-gray-700 p-5 rounded-xl border border-gray-200 dark:border-gray-600 shadow-sm hover:shadow-md hover:border-cyan-300 dark:hover:border-cyan-500 transition duration-300 relative overflow-hidden group">
                                        <div class="absolute left-0 top-0 bottom-0 w-1" style="background-color: #018592;"></div>
                                        
                                        <h3 class="font-bold text-xl mb-1 ml-2 group-hover:text-cyan-700 dark:group-hover:text-cyan-400 transition" style="color: #018592;">{{ $task->mata_kuliah }}</h3>
                                        <p class="text-sm text-gray-500 dark:text-gray-300 font-semibold mb-3 ml-2">{{ $task->jenis_tugas }}</p>
                                        
                                        <div class="w-full h-px bg-gray-100 dark:bg-gray-600 mb-3"></div>
                                        
                                        <p class="text-gray-700 dark:text-gray-300 text-sm mb-4 line-clamp-3 ml-2">{{ $task->deskripsi }}</p>
                                        
                                        <div class="flex justify-between items-center mt-auto ml-2">
                                            <span class="text-xs text-gray-500 dark:text-gray-400 font-medium flex items-center">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                {{ \Carbon\Carbon::parse($task->deadline)->format('H:i') }} WIB
                                            </span>
                                            
                                            @if($task->is_selesai)
                                                <span class="py-1 px-3 rounded text-xs font-bold bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400">Selesai</span>
                                            @else
                                                <span class="py-1 px-3 rounded text-xs font-bold bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400">Belum</span>
                                            @endif
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>