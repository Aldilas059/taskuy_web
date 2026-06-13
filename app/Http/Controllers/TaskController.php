<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // 1. Ambil tanggal dari klik user. Jika baru buka dashboard, gunakan tanggal hari ini.
        $selectedDate = $request->input('date', Carbon::today()->format('Y-m-d'));
        $parsedDate = Carbon::parse($selectedDate);

        // 2. Buat deretan kalender 7 hari (3 hari sebelum & 3 hari sesudah tanggal yang dipilih)
        $calendar = [];
        for ($i = -3; $i <= 3; $i++) {
            $calendar[] = Carbon::parse($selectedDate)->addDays($i);
        }

        // 3. Ambil tugas HANYA yang deadline-nya jatuh pada tanggal yang dipilih
        // whereDate digunakan agar jam/menit diabaikan, murni mencocokkan tanggal
        $tasks = Task::where('user_id', Auth::id())
                    ->whereDate('deadline', $selectedDate)
                    ->orderBy('deadline', 'asc')
                    ->get();
        
        // 4. Kirim data tugas dan kalender ke tampilan dashboard
        return view('dashboard', compact('tasks', 'selectedDate', 'parsedDate', 'calendar'));
    }

    public function allTasks()
    {
        // Ambil semua tugas milik user, urutkan dari deadline terdekat
        $tasks = Task::where('user_id', Auth::id())
                    ->orderBy('deadline', 'asc')
                    ->get();
        
        return view('seluruh-tugas', compact('tasks'));
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Memanggil file resources/views/tambah.blade.php
        return view('tambah');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi data untuk memastikan tidak ada kolom yang kosong
        $request->validate([
            'mata_kuliah' => 'required|string|max:255',
            'jenis_tugas' => 'required|string|max:255',
            'deskripsi'   => 'required|string',
            'deadline'    => 'required|date',
        ]);

        // 2. Simpan data ke dalam database
        Task::create([
            'user_id'     => Auth::id(), // Mengunci tugas ini dengan ID user yang sedang login
            'mata_kuliah' => $request->mata_kuliah,
            'jenis_tugas' => $request->jenis_tugas,
            'deskripsi'   => $request->deskripsi,
            'deadline'    => $request->deadline,
            'is_selesai'  => false, // Default tugas baru pasti belum selesai
        ]);

        // 3. Kembalikan user ke halaman Dashboard
        return redirect()->route('dashboard');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        // Pastikan user hanya melihat tugasnya sendiri
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }
        return view('detail', compact('task'));
    }

    // Fungsi baru untuk menyimpan status checkbox
    public function updateStatus(Request $request, Task $task)
    {
        if ($task->user_id !== Auth::id()) abort(403);

        // Jika checkbox dicentang, nilainya true. Jika tidak, false.
        $task->update([
            'is_selesai' => $request->has('is_selesai')
        ]);

        return redirect()->back(); // Kembali ke halaman detail
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        // Pastikan user hanya bisa mengedit tugasnya sendiri
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }
        return view('edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        // Validasi input data baru
        $request->validate([
            'mata_kuliah' => 'required|string|max:255',
            'jenis_tugas' => 'required|string|max:255',
            'deskripsi'   => 'required|string',
            'deadline'    => 'required|date',
        ]);

        // Proses update ke database
        $task->update([
            'mata_kuliah' => $request->mata_kuliah,
            'jenis_tugas' => $request->jenis_tugas,
            'deskripsi'   => $request->deskripsi,
            'deadline'    => $request->deadline,
        ]);

        // Setelah sukses, lempar kembali ke halaman detail tugas tersebut
        return redirect()->route('detail.tugas', $task->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        if ($task->user_id !== Auth::id()) abort(403);
        
        $task->delete();
        // Setelah dihapus, kembali ke dashboard
        return redirect()->route('dashboard'); 
    }
}
