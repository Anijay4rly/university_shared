<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Worker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WorkerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $workers = Worker::with('user')
            ->when($search, fn ($q) => $q->where('employee_id', 'like', "%{$search}%")
                ->orWhere('contract_duration', 'like', "%{$search}%")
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
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id', 'unique:workers,user_id'],
            'employee_id' => ['required', 'string', 'max:50', 'unique:workers'],
            'department' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'contract_duration' => ['nullable', 'string', 'max:100'],
            'passport' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'],
            'certificate' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'date_of_birth' => ['nullable', 'date'],
            'hire_date' => ['nullable', 'date'],
            'salary' => ['nullable', 'numeric'],
        ]);

        if ($request->hasFile('passport')) {
            $validated['passport'] = $request->file('passport')->store('workers/passports', 'public');
        }

        if ($request->hasFile('certificate')) {
            $validated['certificate'] = $request->file('certificate')->store('workers/certificates', 'public');
        }

        Worker::create($validated);

        return redirect()->route('workers.index')
            ->with('success', 'Worker created successfully.');
    }

    public function show(Worker $worker)
    {
        $worker->load('user');
        return view('workers.show', compact('worker'));
    }

    public function downloadPassport(Worker $worker)
    {
        if (empty($worker->passport) || !Storage::disk('public')->exists($worker->passport)) {
            return back()->with('error', 'No passport file found for this worker.');
        }

        $extension = pathinfo($worker->passport, PATHINFO_EXTENSION);
        $safeId = preg_replace('/[^A-Za-z0-9_-]/', '_', $worker->employee_id ?? 'worker');
        $downloadName = $safeId . '_passport' . ($extension ? '.' . $extension : '');

        return Storage::disk('public')->download($worker->passport, $downloadName);
    }

    public function downloadCertificate(Worker $worker)
    {
        if (empty($worker->certificate) || !Storage::disk('public')->exists($worker->certificate)) {
            return back()->with('error', 'No certificate file found for this worker.');
        }

        $extension = pathinfo($worker->certificate, PATHINFO_EXTENSION);
        $safeId = preg_replace('/[^A-Za-z0-9_-]/', '_', $worker->employee_id ?? 'worker');
        $downloadName = $safeId . '_certificate' . ($extension ? '.' . $extension : '');

        return Storage::disk('public')->download($worker->certificate, $downloadName);
    }

    public function edit(Worker $worker)
    {
        $worker->load('user');
        $users = User::whereDoesntHave('worker')->orWhere('id', $worker->user_id)->get();
        return view('workers.edit', compact('worker', 'users'));
    }

    public function update(Request $request, Worker $worker)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id', 'unique:workers,user_id,' . $worker->id],
            'employee_id' => ['required', 'string', 'max:50', 'unique:workers,employee_id,' . $worker->id],
            'department' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'contract_duration' => ['nullable', 'string', 'max:100'],
            'passport' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'],
            'certificate' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'date_of_birth' => ['nullable', 'date'],
            'hire_date' => ['nullable', 'date'],
            'salary' => ['nullable', 'numeric'],
        ]);

        if ($request->hasFile('passport')) {
            if (!empty($worker->passport) && Storage::disk('public')->exists($worker->passport)) {
                Storage::disk('public')->delete($worker->passport);
            }
            $validated['passport'] = $request->file('passport')->store('workers/passports', 'public');
        }

        if ($request->hasFile('certificate')) {
            if (!empty($worker->certificate) && Storage::disk('public')->exists($worker->certificate)) {
                Storage::disk('public')->delete($worker->certificate);
            }
            $validated['certificate'] = $request->file('certificate')->store('workers/certificates', 'public');
        }

        $worker->update($validated);

        return redirect()->route('workers.index')
            ->with('success', 'Worker updated successfully.');
    }

    public function destroy(Worker $worker)
    {
        if (!empty($worker->passport) && Storage::disk('public')->exists($worker->passport)) {
            Storage::disk('public')->delete($worker->passport);
        }

        if (!empty($worker->certificate) && Storage::disk('public')->exists($worker->certificate)) {
            Storage::disk('public')->delete($worker->certificate);
        }

        $worker->delete();
        return redirect()->route('workers.index')
            ->with('success', 'Worker deleted successfully.');
    }
}