<?php
namespace App\Http\Controllers\Laboratoire;
use App\Http\Controllers\Controller;
class InvoiceController extends Controller {
    public function index() { return view('laboratoire.invoices.index'); }
    public function show($i) { return view('laboratoire.invoices.show', ['invoice' => $i]); }
}
