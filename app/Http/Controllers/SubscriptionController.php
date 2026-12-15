<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $subscriptions = Subscription::query()
            ->with(['package', 'user'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . trim($request->input('search')) . '%';
                $q->where(function ($w) use ($term) {
                    $w->where('institution_name', 'like', $term)
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $term)->orWhere('email', 'like', $term))
                      ->orWhereHas('package', fn ($p) => $p->where('name', 'like', $term));
                });
            })
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('status', $request->input('status'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('subscriptions.index', [
            'subscriptions' => $subscriptions,
            'statuses'      => Subscription::STATUSES,
        ]);
    }

    public function create()
    {
        return view('subscriptions.create', [
            'packages' => Package::active()->orderBy('sort_order')->orderBy('name')->get(),
            'users'    => User::orderBy('name')->get(),
            'statuses' => Subscription::STATUSES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        $subscription = Subscription::create($data);

        return redirect()->route('subscriptions.show', $subscription)
            ->with('success', 'Subscription created successfully.');
    }

    public function show(Subscription $subscription)
    {
        $subscription->load(['package', 'user', 'payments.recordedBy', 'createdBy', 'updatedBy']);

        return view('subscriptions.show', [
            'subscription' => $subscription,
            'totalPaid'    => $subscription->totalPaid(),
        ]);
    }

    public function edit(Subscription $subscription)
    {
        return view('subscriptions.edit', [
            'subscription' => $subscription,
            'packages'     => Package::active()->orderBy('sort_order')->orderBy('name')->get(),
            'users'        => User::orderBy('name')->get(),
            'statuses'     => Subscription::STATUSES,
        ]);
    }

    public function update(Request $request, Subscription $subscription)
    {
        $data = $this->validated($request, $subscription);
        $data['updated_by'] = auth()->id();

        $subscription->update($data);

        return redirect()->route('subscriptions.show', $subscription)
            ->with('success', 'Subscription updated successfully.');
    }

    public function destroy(Subscription $subscription)
    {
        $subscription->delete();

        return redirect()->route('subscriptions.index')
            ->with('success', 'Subscription deleted successfully.');
    }

    private function validated(Request $request, ?Subscription $subscription = null): array
    {
        $data = $request->validate([
            'user_id'          => ['required', 'exists:users,id'],
            'package_id'       => ['required', 'exists:packages,id'],
            'institution_name' => ['nullable', 'string', 'max:255'],
            'status'           => ['nullable', Rule::in(array_keys(Subscription::STATUSES))],
            'started_at'       => ['nullable', 'date'],
            'ends_at'          => ['nullable', 'date', 'after_or_equal:started_at'],
            'trial_ends_at'    => ['nullable', 'date'],
            'notes'            => ['nullable', 'string'],
        ]);

        $data['status'] = $data['status'] ?? 'trialing';
        $data['started_at'] = !empty($data['started_at']) ? Carbon::parse($data['started_at']) : now();

        $package = Package::find($data['package_id']);

        if (empty($data['trial_ends_at']) && $data['status'] === 'trialing' && $package) {
            $data['trial_ends_at'] = $data['started_at']->copy()->addDays((int) $package->trial_days);
        }

        if (empty($data['ends_at']) && $data['status'] === 'active' && $package) {
            $data['ends_at'] = match ($package->billing_cycle) {
                'monthly' => $data['started_at']->copy()->addMonth(),
                'yearly'  => $data['started_at']->copy()->addYear(),
                default   => null,
            };
        }

        return $data;
    }
}
