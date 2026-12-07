<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->query('role', 'all');
        $search = trim((string) $request->query('search', ''));

        $query = User::with('school')->latest();

        if ($role !== 'all' && in_array($role, ['admin', 'validator', 'school'])) {
            $query->where('role', $role);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('school', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%")
                         ->orWhere('npsn', 'like', "%{$search}%");
                  });
            });
        }

        $users = $query->paginate(20)->withQueryString();

        $counts = [
            'all' => User::count(),
            'admin' => User::where('role', 'admin')->count(),
            'validator' => User::where('role', 'validator')->count(),
            'school' => User::where('role', 'school')->count(),
        ];

        return view('admin.users.index', compact('users', 'role', 'search', 'counts'));
    }
}
