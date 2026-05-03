<?php
namespace App\Http\Controllers\Assurance;
use App\Http\Controllers\Controller;
class InvoiceController extends Controller {
    public function index() { return view('assurance.invoices.index'); }
    public function show($i) { return view('assurance.invoices.show', ['invoice' => $i]); }
}
