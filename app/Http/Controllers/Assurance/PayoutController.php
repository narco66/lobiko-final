<?php
namespace App\Http\Controllers\Assurance;
use App\Http\Controllers\Controller;
class PayoutController extends Controller {
    public function index() { return view('assurance.payouts.index'); }
    public function store() { return back()->with('success', 'Demande de reversement soumise.'); }
}
