<?php
namespace App\Http\Controllers\Support;
use App\Http\Controllers\Controller;
class UserController extends Controller {
    public function index() { return view('support.users.index'); }
    public function show($u) { return view('support.users.show', ['user' => $u]); }
    public function edit($u) { return view('support.users.edit', ['user' => $u]); }
    public function update($u) { return redirect()->route('support.users.index'); }
}
