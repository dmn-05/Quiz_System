<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    public function index()
  {

    if (!Auth::check() || Auth::user()->role != 'admin') {
      abort(403, 'Không có quyền truy cập');
    }

    $users = User::all();
    return view('admin.user.index', compact('users'));
  }
}
