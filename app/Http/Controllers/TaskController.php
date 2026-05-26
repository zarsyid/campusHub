<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    // READ
    public function index()
    {
        $tasks = Task::latest()->get();

        return view('index', compact('tasks'));
    }

    public function admin()
    {
        $tasks = Task::latest()->get();

        return view('admin', compact('tasks'));
    }

    // CREATE PAGE
    public function create()
    {
        return view('create');
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'judul_tugas' => 'required',
            'deskripsi_tugas' => 'required',
            'mata_kuliah' => 'required',
            'tanggal_deadline' => 'required',
            'link_tugas' => 'required|url',
            'link_pengumpulan' => 'required|url',
        ]);

        Task::create([
            'judul_tugas' => $request->judul_tugas,
            'deskripsi_tugas' => $request->deskripsi_tugas,
            'mata_kuliah' => $request->mata_kuliah,
            'tanggal_deadline' => $request->tanggal_deadline,
            'link_tugas' => $request->link_tugas,
            'link_pengumpulan' => $request->link_pengumpulan,
        ]);

        return redirect('/admin')
            ->with('success', 'Task berhasil ditambahkan');
    }

    // EDIT PAGE
    public function edit($id)
    {
        $task = Task::findOrFail($id);

        return view('edit', compact('task'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_tugas' => 'required',
            'deskripsi_tugas' => 'required',
            'mata_kuliah' => 'required',
            'tanggal_deadline' => 'required',
            'link_tugas' => 'required|url',
            'link_pengumpulan' => 'required|url',
        ]);

        $task = Task::findOrFail($id);

        $task->update([
            'judul_tugas' => $request->judul_tugas,
            'deskripsi_tugas' => $request->deskripsi_tugas,
            'mata_kuliah' => $request->mata_kuliah,
            'tanggal_deadline' => $request->tanggal_deadline,
            'link_tugas' => $request->link_tugas,
            'link_pengumpulan' => $request->link_pengumpulan,
        ]);

        return redirect('/admin')
            ->with('success', 'Task berhasil diupdate');
    }

    // DELETE
    public function destroy($id)
    {
        $task = Task::findOrFail($id);

        $task->delete();

        return redirect('/admin')
            ->with('success', 'Task berhasil dihapus');
    }
}