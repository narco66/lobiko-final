<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;

class FinanceReportController extends Controller
{
    public function index() { return view('finance.reports.index'); }
}
