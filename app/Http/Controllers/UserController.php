<?php

namespace App\Http\Controllers;

use App\Actions\Fortify\CreateNewUser;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Show the user management page (admin only).
     */
    public function index(Request $request)
    {
        if (! Auth::user()?->is_admin) {
            throw new AuthorizationException('Hanya admin yang dapat mengakses halaman ini.');
        }

        $users = User::paginate(15);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show form to create a new user (admin only).
     */
    public function create(Request $request)
    {
        if (! Auth::user()?->is_admin) {
            throw new AuthorizationException('Hanya admin yang dapat membuat user baru.');
        }

        return view('admin.users.create');
    }

    /**
     * Store a newly created user (admin only).
     */
    public function store(Request $request)
    {
        if (! Auth::user()?->is_admin) {
            throw new AuthorizationException('Hanya admin yang dapat membuat user baru.');
        }

        $creator = new CreateNewUser;
        $user = $creator->create([
            'name' => $request->input('name'),
            'username' => $request->input('username'),
            'password' => $request->input('password'),
            'password_confirmation' => $request->input('password_confirmation'),
        ]);

        // Set role based on form input
        $isAdmin = (int) $request->input('is_admin');
        $user->update(['is_admin' => $isAdmin]);

        // Log this activity
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'create_user',
            'model_type' => User::class,
            'model_id' => $user->id,
            'changes' => [
                'name' => $user->name,
                'username' => $user->username,
                'is_admin' => $isAdmin,
            ],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $roleText = $isAdmin ? 'Admin' : 'User';
        $adminName = Auth::user()->name;

        return redirect()->route('admin.users.index')
            ->with('success', "User '{$user->username}' berhasil dibuat dengan role {$roleText} oleh {$adminName}.");
    }
}
