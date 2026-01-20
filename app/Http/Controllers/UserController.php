<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'admin')->paginate(10);
        return view('admin.user.admin.index', compact('users'));
    }
    public function destroy()
    {
        return redirect('');
    }
}
