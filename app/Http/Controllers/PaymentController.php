<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Payment;
use App\Models\Integration;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource for the authenticated user.
     */
    public function index(Request $request)
    {
        $payments = Payment::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('payments.index', compact('payments'));
    }

    /**
     * Show the form for creating a new payment.
     */
    public function create(Request $request)
    {
        $purposes = [
            'tuition' => 'Tuition Fees',
            'application_fee' => 'Application Fee',
            'exam_fee' => 'Examination Fee',
            'registration' => 'Registration Fee',
            'other' => 'Other',
        ];

        $banking = Integration::where('type', 'banking')->first();

        return view('payments.create', compact('purposes', 'banking'));
    }

    /**
     * Store a newly created payment.
     */
    public function store(Request $request)
    {
        $request->validate([
            'purpose' => ['required', 'string', 'in:tuition,application_fee,exam_fee,registration,other'],
            'amount' => ['required', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'size:3'],
        ]);

        $payment = Payment::create([
            'user_id' => $request->user()->id,
            'reference' => Payment::generateReference($request->purpose),
            'purpose' => $request->purpose,
            'amount' => $request->amount,
            'currency' => $request->currency ?? 'TZS',
            'status' => 'pending',
            'metadata' => ['ip' => $request->ip(), 'user_agent' => $request->userAgent()],
        ]);
        ActivityLog::record('created', 'Finance', 'Created payment reference ' . $payment->reference . ' (' . ($payment->currency ?? 'TZS') . ' ' . number_format((float) $payment->amount, 2) . ')', $payment);

        return redirect()->route('payments.show', $payment)
            ->with('success', 'Payment record created. Proceed to pay using the control number below.');
    }

    /**
     * Display the specified payment.
     */
    public function show(Payment $payment)
    {
        if ($payment->user_id !== auth()->id()) {
            abort(403);
        }

        $banking = Integration::where('type', 'banking')->first();
        $controlNumber = $payment->control_number;

        if (!$controlNumber && $banking) {
            $controlNumber = $banking->generateControlNumber(
                $payment->user_id,
                $payment->id,
                $payment->amount
            );
            $payment->update(['control_number' => $controlNumber]);
        }

        return view('payments.show', compact('payment', 'banking', 'controlNumber'));
    }

    /**
     * Mark a payment as completed (simulated gateway callback).
     */
    public function complete(Request $request, Payment $payment)
    {
        if ($payment->user_id !== auth()->id()) {
            abort(403);
        }

        $payment->update([
            'status' => 'completed',
            'paid_at' => now(),
            'transaction_id' => $request->input('transaction_id', 'TXN-' . Str::random(8)),
        ]);

        return back()->with('success', 'Payment marked as completed.');
    }
}
