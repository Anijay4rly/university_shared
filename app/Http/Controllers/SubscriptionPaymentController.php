<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubscriptionPaymentController extends Controller
{
    public function store(Request $request, Subscription $subscription)
    {
        $data = $request->validate([
            'amount'    => ['required', 'numeric', 'min:0.01'],
            'currency'  => ['nullable', 'string', 'max:10'],
            'method'    => ['nullable', Rule::in(array_keys(SubscriptionPayment::METHODS))],
            'reference' => ['nullable', 'string', 'max:255', Rule::unique('subscription_payments', 'reference')],
            'paid_at'   => ['nullable', 'date'],
            'status'    => ['nullable', Rule::in(array_keys(SubscriptionPayment::STATUSES))],
            'notes'     => ['nullable', 'string'],
        ]);

        $data['currency'] = strtoupper($data['currency'] ?: ($subscription->package?->currency ?? 'TZS'));
        $data['method'] = $data['method'] ?? 'bank_transfer';
        $data['status'] = $data['status'] ?? 'pending';
        $data['recorded_by'] = auth()->id();

        $subscription->payments()->create($data);

        return redirect()->route('subscriptions.show', $subscription)
            ->with('success', 'Payment recorded successfully.');
    }

    public function complete(Subscription $subscription, SubscriptionPayment $payment)
    {
        abort_unless((int) $payment->subscription_id === (int) $subscription->id, 404);

        $payment->update([
            'status'  => 'completed',
            'paid_at' => $payment->paid_at ?? now(),
        ]);

        $subscription->update(['updated_by' => auth()->id()]);

        return redirect()->route('subscriptions.show', $subscription)
            ->with('success', 'Payment marked as completed.');
    }

    public function destroy(Subscription $subscription, SubscriptionPayment $payment)
    {
        abort_unless((int) $payment->subscription_id === (int) $subscription->id, 404);

        $payment->delete();

        return redirect()->route('subscriptions.show', $subscription)
            ->with('success', 'Payment deleted.');
    }
}
