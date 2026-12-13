<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'course_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'assigned_date' => ['required', 'date'],
            'deadline' => ['required', 'date', 'after_or_equal:assigned_date'],
            'priority' => ['required', 'in:Rendah,Sedang,Tinggi'],
            'status' => ['required', 'in:Belum Dikerjakan,Sedang Dikerjakan,Selesai'],
        ];
    }

    public function dashboard(): View
    {
        $tasks = Task::query()->orderBy('deadline')->get();

        return view('dashboard', [
            'tasks' => $tasks,
            'total' => $tasks->count(),
            'pending' => $tasks->where('status', '!=', 'Selesai')->count(),
            'completed' => $tasks->where('status', 'Selesai')->count(),
            'urgent' => $tasks->filter(fn (Task $task) => in_array($task->reminder, [
                'Terlambat', 'Deadline hari ini', 'Deadline besok', 'Segera dikumpulkan',
            ], true))->count(),
            'upcoming' => $tasks->where('status', '!=', 'Selesai')->take(5),
        ]);
    }

    public function index(Request $request): View
    {
        $query = Task::query();
        $search = $request->string('search')->toString();

        if ($search !== '') {
            $query->where(fn ($query) => $query->where('title', 'like', "%{$search}%")
                ->orWhere('course_name', 'like', "%{$search}%"));
        }

        if ($request->filled('course')) {
            $query->where('course_name', $request->string('course')->toString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $sort = $request->input('sort') === 'deadline_desc' ? 'desc' : 'asc';

        return view('tasks.index', [
            'tasks' => $query->orderBy('deadline', $sort)->paginate(10)->withQueryString(),
            'courses' => Task::query()->distinct()->orderBy('course_name')->pluck('course_name'),
        ]);
    }

    public function create(): View
    {
        return view('tasks.form', ['task' => new Task(), 'heading' => 'Tambah tugas']);
    }

    public function store(Request $request): RedirectResponse
    {
        Task::create($request->validate($this->rules()));

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function show(Task $task): View
    {
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        return view('tasks.form', ['task' => $task, 'heading' => 'Edit tugas']);
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $task->update($request->validate($this->rules()));

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus.');
    }

    public function status(Request $request, Task $task): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:Belum Dikerjakan,Sedang Dikerjakan,Selesai'],
        ]);
        $task->update($data);

        return back()->with('success', 'Status tugas diperbarui.');
    }
}
