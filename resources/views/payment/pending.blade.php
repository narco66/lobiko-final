@extends('layouts.dashboard')
@section('title', 'Paiement en attente')
@section('page-title', 'Confirmation de paiement')
@section('content')
<div class="py-12 max-w-md mx-auto text-center space-y-6">
    <div id="status-area">
        <div class="w-20 h-20 rounded-full bg-amber-100 flex items-center justify-center mx-auto mb-4">
            <svg id="icon-pending" class="w-10 h-10 text-amber-500 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
            </svg>
        </div>
        <h2 class="text-xl font-semibold text-gray-900">En attente de confirmation</h2>
        <p class="text-sm text-gray-500 mt-2">
            Une notification de paiement a été envoyée à votre téléphone.<br>
            Veuillez confirmer le paiement sur votre appareil.
        </p>

        <div class="mt-6 bg-white border border-gray-100 rounded-xl shadow-sm p-5 text-left space-y-2">
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Référence</span>
                <span class="font-mono text-gray-800">{{ $payment->reference }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Gateway</span>
                <span class="font-medium text-gray-800">
                    {{ ['mtn_momo'=>'MTN Mobile Money','airtel_money'=>'Airtel Money','orange_money'=>'Orange Money'][$payment->gateway] ?? $payment->gateway }}
                </span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-500">Montant</span>
                <span class="font-bold text-gray-900">{{ format_currency($payment->amount) }}</span>
            </div>
        </div>

        <p id="status-text" class="mt-4 text-xs text-gray-400">Vérification automatique en cours…</p>
    </div>

    <div id="success-area" class="hidden">
        <div class="w-20 h-20 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-4">
            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h2 class="text-xl font-semibold text-green-700">Paiement confirmé !</h2>
        <p class="text-sm text-gray-500 mt-2">Votre paiement a été reçu avec succès.</p>
        <a href="{{ route('patient.invoices.index') }}" class="mt-4 inline-block px-5 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700">
            Voir mes factures
        </a>
    </div>

    <div id="failed-area" class="hidden">
        <div class="w-20 h-20 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
            <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </div>
        <h2 class="text-xl font-semibold text-red-700">Paiement échoué</h2>
        <p class="text-sm text-gray-500 mt-2">Le paiement n'a pas pu être complété.</p>
        <a href="{{ route('patient.invoices.index') }}" class="mt-4 inline-block px-5 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700">
            Retour aux factures
        </a>
    </div>
</div>

<script>
(function () {
    const ref      = @json($payment->reference);
    const checkUrl = @json(route('payment.check'));
    let   attempts = 0;
    const maxAttempts = 20; // ~2 minutes

    function check() {
        if (attempts >= maxAttempts) {
            document.getElementById('status-text').textContent = 'Vérification expirée. Actualisez la page pour vérifier manuellement.';
            return;
        }
        attempts++;

        fetch(checkUrl + '?reference=' + encodeURIComponent(ref), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            if (data.status === 'success') {
                document.getElementById('status-area').classList.add('hidden');
                document.getElementById('success-area').classList.remove('hidden');
            } else if (data.status === 'failed') {
                document.getElementById('status-area').classList.add('hidden');
                document.getElementById('failed-area').classList.remove('hidden');
            } else {
                setTimeout(check, 6000);
            }
        })
        .catch(() => setTimeout(check, 8000));
    }

    setTimeout(check, 5000);
})();
</script>
@endsection
