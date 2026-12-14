<?php

namespace App\Http\Controllers;

use App\Models\Integration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class IntegrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $integrations = Integration::when($search, fn ($q) => $q->where('name', 'like', "%{$search}%")
            ->orWhere('type', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10)
            ->appends(['search' => $search]);

        return view('integrations.index', compact('integrations', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('integrations.create', ['types' => Integration::TYPES]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'type'         => 'required|string|max:50|unique:integrations,type',
            'endpoint_url' => 'nullable|string|max:500|url',
            'api_key'      => 'nullable|string|max:255',
            'api_secret'   => 'nullable|string|max:255',
            'config'       => 'nullable|string',
            'is_active'    => 'boolean',
        ]);

        $config = $request->input('config');
        if ($config) {
            $config = json_decode($config, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return back()->withErrors(['config' => 'Invalid JSON config.'])->withInput();
            }
        }

        Integration::create([
            'name'         => $request->name,
            'type'         => $request->type,
            'endpoint_url' => $request->endpoint_url,
            'api_key'      => $request->api_key,
            'api_secret'   => $request->api_secret,
            'config'       => $config,
            'is_active'    => $request->boolean('is_active'),
        ]);

        return redirect()->route('integrations.index')
            ->with('success', 'Integration created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Integration $integration)
    {
        return view('integrations.show', compact('integration'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Integration $integration)
    {
        return view('integrations.edit', ['integration' => $integration, 'types' => Integration::TYPES]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Integration $integration)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'type'         => 'required|string|max:50|unique:integrations,type,' . $integration->id,
            'endpoint_url' => 'nullable|string|max:500|url',
            'api_key'      => 'nullable|string|max:255',
            'api_secret'   => 'nullable|string|max:255',
            'config'       => 'nullable|string',
            'is_active'    => 'boolean',
        ]);

        $config = $request->input('config');
        if ($config) {
            $config = json_decode($config, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return back()->withErrors(['config' => 'Invalid JSON config.'])->withInput();
            }
        }

        $integration->update([
            'name'         => $request->name,
            'type'         => $request->type,
            'endpoint_url' => $request->endpoint_url,
            'api_key'      => $request->api_key,
            'api_secret'   => $request->api_secret,
            'config'       => $config,
            'is_active'    => $request->boolean('is_active'),
        ]);

        return redirect()->route('integrations.index')
            ->with('success', 'Integration updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Integration $integration)
    {
        $integration->delete();

        return redirect()->route('integrations.index')
            ->with('success', 'Integration deleted successfully.');
    }

    /**
     * Generate a control number for payments.
     */
    public function generateControlNumber(Request $request, Integration $integration)
    {
        $request->validate([
            'student_id'  => 'required|string|max:50',
            'semester_id' => 'required|string|max:50',
            'amount'      => 'required|numeric|min:0',
        ]);

        $controlNumber = $integration->generateControlNumber(
            $request->student_id,
            $request->semester_id,
            $request->amount
        );

        return response()->json([
            'integration'   => $integration->type,
            'control_number'=> $controlNumber,
            'amount'        => $request->amount,
            'generated_at'  => now()->toISOString(),
        ]);
    }

    /**
     * Test an integration endpoint connection.
     */
    public function testConnection(Integration $integration)
    {
        if (!$integration->endpoint_url) {
            return response()->json([
                'success' => false,
                'message' => 'No endpoint URL configured.',
            ], 400);
        }

        try {
            $response = Http::withToken($integration->api_key)
                ->timeout(10)
                ->get($integration->endpoint_url);

            return response()->json([
                'success'  => true,
                'status'   => $response->status(),
                'message'  => 'Connection successful.',
            ]);
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to connect to the endpoint.',
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
