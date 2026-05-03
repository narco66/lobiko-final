<?php
namespace App\Http\Controllers\Pharmacie;
use App\Http\Controllers\Controller;
class PayoutController extends Controller {
    public function index() { return view('pharmacie.payouts.index'); }
    public function store() { return back()->with('success', 'Demande de reversement soumise.'); }
}
