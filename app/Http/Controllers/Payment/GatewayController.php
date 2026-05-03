<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Notifications\PaymentReceivedNotification;
use App\Services\Payment\GatewayManager;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GatewayController extends Controller
{
    public function initiate(Request $request)
    {
        $validated = $request->validate([
            'invoice_id' => ['required', 'exists:invoices,id'],
            'gateway'    => ['required', 'in:mtn_momo,airtel_money,orange_money'],
            'phone'      => ['required', 'string', 'min:8', 'max:20'],
        ]);

        $invoice = Invoice::findOrFail($validated['invoice_id']);

        // Patient can only pay their own invoice
        if (auth()->user()->hasRole('patient')) {
            abort_unless(auth()->user()->patient?->id === $invoice->patient_id, 403);
        }

        $amountDue = (int) $invoice->amount_due;
        abort_if($amountDue <= 0, 422, 'Cette facture est déjà réglée.');

        $internalRef = 'INV-' . $invoice->id . '-' . strtoupper(Str::random(6));

        $gateway  = GatewayManager::driver($validated['gateway']);
        $result   = $gateway->initiate([
            'amount'             => $amountDue,
            'phone'              => $validated['phone'],
            'internal_reference' => $internalRef,
            'description'        => 'Paiement facture ' . $invoice->number,
        ]);

        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        // Record pending payment
        Payment::create([
            'uuid'              => Str::uuid(),
            'reference'         => $internalRef,
            'payer_id'          => auth()->id(),
            'payable_type'      => Invoice::class,
            'payable_id'        => $invoice->id,
            'amount'            => $amountDue,
            'currency'          => 'XAF',
            'gateway'           => $validated['gateway'],
            'gateway_reference' => $result['reference'],
            'gateway_status'    => 'pending',
            'status'            => 'pending',
        ]);

        // Orange Money provides a redirect URL
        if (isset($result['redirect_url'])) {
            return redirect()->away($result['redirect_url']);
        }

        // MTN/Airtel: push notification sent to phone — show pending confirmation page
        return redirect()->route('payment.pending', ['reference' => $internalRef]);
    }

    public function pending(Request $request)
    {
        $payment = Payment::where('reference', $request->reference)
            ->where('payer_id', auth()->id())
            ->firstOrFail();

        return view('payment.pending', compact('payment'));
    }

    public function check(Request $request)
    {
        $payment = Payment::where('reference', $request->reference)
            ->where('payer_id', auth()->id())
            ->firstOrFail();

        if ($payment->status === 'success') {
            return response()->json(['status' => 'success']);
        }

        $gateway = GatewayManager::driver($payment->gateway);
        $result  = $gateway->verify($payment->gateway_reference);

        if ($result['status'] === 'success') {
            $this->confirmPayment($payment);
        } elseif ($result['status'] === 'failed') {
            $payment->update(['status' => 'failed', 'gateway_status' => 'failed', 'gateway_response' => $result['raw'] ?? null]);
        }

        return response()->json(['status' => $payment->fresh()->status]);
    }

    public function callback(Request $request, string $gateway)
    {
        $reference = $request->input('order_id') ?? $request->input('reference');
        if (!$reference) {
            return redirect()->route('patient.invoices.index')->with('error', 'Référence de paiement introuvable.');
        }

        $payment = Payment::where('gateway_reference', $reference)
            ->orWhere('reference', $reference)
            ->first();

        if (!$payment) {
            return redirect()->route('patient.invoices.index')->with('error', 'Paiement introuvable.');
        }

        if ($request->input('status') === 'cancelled') {
            $payment->update(['status' => 'failed', 'gateway_status' => 'cancelled']);
            return redirect()->route('patient.invoices.show', $payment->payable_id)->with('error', 'Paiement annulé.');
        }

        $driver = GatewayManager::driver($gateway);
        $result = $driver->verify($payment->gateway_reference);

        if ($result['status'] === 'success') {
            $this->confirmPayment($payment);
            return redirect()->route('patient.invoices.show', $payment->payable_id)->with('success', 'Paiement confirmé avec succès !');
        }

        return redirect()->route('payment.pending', ['reference' => $payment->reference]);
    }

    public function webhook(Request $request, string $gateway)
    {
        $body = $request->all();

        // Identify payment by various gateway reference fields
        $ref = $body['transactionId'] ?? $body['referenceId'] ?? $body['reference'] ?? $body['order_id'] ?? null;
        if (!$ref) {
            return response()->json(['ok' => false], 400);
        }

        $payment = Payment::where('gateway_reference', $ref)->orWhere('reference', $ref)->first();
        if (!$payment) {
            return response()->json(['ok' => false], 404);
        }

        $driver = GatewayManager::driver($gateway);
        $result = $driver->verify($payment->gateway_reference);

        if ($result['status'] === 'success') {
            $this->confirmPayment($payment);
        } elseif ($result['status'] === 'failed') {
            $payment->update(['status' => 'failed', 'gateway_status' => 'failed', 'gateway_response' => $result['raw'] ?? null]);
        }

        return response()->json(['ok' => true]);
    }

    private function confirmPayment(Payment $payment): void
    {
        if ($payment->status === 'success') return;

        $payment->update(['status' => 'success', 'gateway_status' => 'success', 'paid_at' => now()]);

        $payment->payer?->notify(new PaymentReceivedNotification($payment));

        $invoice = $payment->payable;
        if ($invoice instanceof Invoice) {
            $newPaid = $invoice->amount_paid + $payment->amount;
            $newDue  = max(0, $invoice->amount_due - $payment->amount);
            $status  = $newDue <= 0 ? 'paid' : 'partial';
            $invoice->update([
                'amount_paid' => $newPaid,
                'amount_due'  => $newDue,
                'status'      => $status,
                'paid_at'     => $status === 'paid' ? now() : $invoice->paid_at,
            ]);
        }
    }
}
