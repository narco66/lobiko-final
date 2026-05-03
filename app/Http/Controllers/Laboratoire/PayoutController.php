<?php
namespace App\Http\Controllers\Laboratoire;
use App\Http\Controllers\Controller;
class PayoutController extends Controller {
    public function index() { return view('laboratoire.payouts.index'); }
    public function store() { return back()->with('success', 'Demande de reversement soumise.'); }
}
