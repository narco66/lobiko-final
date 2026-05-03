<?php
namespace App\Http\Controllers\Agent;
use App\Http\Controllers\Controller;
class CommissionController extends Controller {
    public function index() { return view('agent.commissions.index'); }
}
