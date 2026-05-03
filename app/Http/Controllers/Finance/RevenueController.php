<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;

class RevenueController extends Controller
{
    public function index() { return view('finance.revenue.index'); }
}
