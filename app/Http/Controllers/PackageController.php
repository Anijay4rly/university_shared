<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $packages = Package::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->input('search') . '%';
                $q->where(function ($w) use ($term) {
                    $w->where('name', 'like', $term)
                      ->orWhere('slug', 'like', $term);
                });
            })
            ->when($request->filled('billing_cycle'), function ($q) use ($request) {
                $q->where('billing_cycle', $request->input('billing_cycle'));
            })
            ->withCount('subscriptions')
            ->paginate(10)
            ->withQueryString();

        return view('packages.index', [
            'packages' => $packages,
            'cycles'   => Package::CYCLES,
        ]);
    }

    public function create()
    {
        return view('packages.create', [
            'cycles' => Package::CYCLES,
        ]);
    }

    public function store(Request $request)
    {
        $package = Package::create($this->validated($request));

        return redirect()->route('packages.show', $package)
            ->with('success', 'Package created successfully.');
    }

    public function show(Package $package)
    {
        $package->loadCount('subscriptions');

        return view('packages.show', compact('package'));
    }

    public function edit(Package $package)
    {
        return view('packages.edit', [
            'package' => $package,
            'cycles'  => Package::CYCLES,
        ]);
    }

    public function update(Request $request, Package $package)
    {
        $package->update($this->validated($request, $package));

        return redirect()->route('packages.show', $package)
            ->with('success', 'Package updated successfully.');
    }

    public function destroy(Package $package)
    {
        if ($package->subscriptions()->exists()) {
            return back()->with('error', 'This package has subscriptions and cannot be deleted.');
        }

        $package->delete();

        return redirect()->route('packages.index')
            ->with('success', 'Package deleted successfully.');
    }

    private function validated(Request $request, ?Package $package = null): array
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'slug'          => ['nullable', 'string', 'alpha_dash', 'max:255', Rule::unique('packages', 'slug')->ignore($package)],
            'description'   => ['nullable', 'string'],
            'price'         => ['required', 'numeric', 'min:0'],
            'currency'      => ['nullable', 'string', 'max:10'],
            'billing_cycle' => ['required', Rule::in(array_keys(Package::CYCLES))],
            'trial_days'    => ['nullable', 'integer', 'min:0', 'max:365'],
            'features_text' => ['nullable', 'string'],
            'sort_order'    => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug'] ?? $data['name']) : Str::slug($data['name']);
        $data['currency'] = strtoupper($data['currency'] ?: 'TZS');
        $data['trial_days'] = (int) ($data['trial_days'] ?? 14);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        $data['features'] = array_values(array_filter(array_map(
            'trim',
            explode("\n", str_replace("\r\n", "\n", $request->input('features_text', '')))
        )));

        unset($data['features_text']);

        return $data;
    }
}
