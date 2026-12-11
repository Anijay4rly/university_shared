<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Models\Worker;
use Illuminate\Http\Request;

class WorkerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $workers = Worker::with('user')
            ->when($search, fn ($q) => $q->where('employee_id', 'like', "%{$search}%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")))
            ->latest()->paginate(10)->appends(['search' => $search]);
        return view('workers.index', compact('workers', 'search'));
    }

    public function create()
    {
        $users = User::whereDoesntHave('worker')->get();
        return view('workers.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => ['required', 'exists:users,id', 'unique:workers,user_id'],
            'employee_id' => ['required', 'string', 'max:50', 'unique:workers'],
            'department' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'date_of_birth' => ['nullable', 'date'],
            'hire_date' => ['nullable', 'date'],
            'salary' => ['nullable', 'numeric'],
        ]);

        $worker = Worker::create($request->all());

        return redirect()->route('workers.index')
            ->with('success', 'Worker created successfully.');
    }

    public function show(Worker $worker)
    {
        $worker->load('user');
        return view('workers.show', compact('worker'));
    }

    public function edit(Worker $worker)
    {
        $worker->load('user');
        $users = User::whereDoesntHave('worker')->orWhere('id', $worker->user_id)->get();
        return view('workers.edit', compact('worker', 'users'));
    }

    public function update(Request $request, Worker $worker)
    {
        $request->validate([
            'user_id' => ['required', 'exists:users,id', 'unique:workers,user_id,' . $worker->id],
            'employee_id' => ['required', 'string', 'max:50', 'unique:workers,employee_id,' . $worker->id],
            'department' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'date_of_birth' => ['nullable', 'date'],
            'hire_date' => ['nullable', 'date'],
            'salary' => ['nullable', 'numeric'],
        ]);

        $worker->update($request->all());

        return redirect()->route('workers.index')
            ->with('success', 'Worker updated successfully.');
    }

    public function destroy(Worker $worker)
    {
        $worker->delete();
        return redirect()->route('workers.index')
            ->with('success', 'Worker deleted successfully.');
    }
}
