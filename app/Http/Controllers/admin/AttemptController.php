<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Attempt;
use Illuminate\Support\Facades\Auth;


class AttemptController extends Controller
{
  public function index()
  {

    if (!Auth::check() || Auth::user()->role != 'admin') {
      abort(403, 'Không có quyền truy cập');
    }

    $attempts = Attempt::all();
    return view('admin.attempt.index', compact('attempts'));
  }
}


