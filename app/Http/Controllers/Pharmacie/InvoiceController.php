<?php
namespace App\Http\Controllers\Pharmacie;
use App\Http\Controllers\Controller;
class InvoiceController extends Controller {
    public function index() { return view('pharmacie.invoices.index'); }
    public function show($i) { return view('pharmacie.invoices.show', ['invoice' => $i]); }
}
