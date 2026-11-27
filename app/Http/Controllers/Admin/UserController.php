<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SuspendService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $role = $request->string('role')->toString();
        $search = $request->string('q')->toString();

        $query = User::query()
            ->withCount(['venues', 'bookings'])
            ->latest();

        if ($role !== '') {
            $query->where('role', $role);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            });
        }

        return view('admin.users.index', [
            'users' => $query->paginate(15)->withQueryString(),
            'role' => $role,
            'search' => $search,
            'roles' => UserRole::cases(),
        ]);
    }

    public function suspend(Request $request, User $user, SuspendService $suspend): RedirectResponse
    {
        abort_if($user->id === $request->user()->id, 403, 'Anda tidak dapat men-suspend akun sendiri.');
        abort_if($user->isAdmin(), 403, 'Akun Admin tidak dapat disuspend dari halaman ini.');

        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $suspend->suspendUser($user, $request->user(), $validated['reason']);

        return back()->with('status', 'Akun disuspend dan booking aktif terkait dibatalkan.');
    }

    public function activate(Request $request, User $user, SuspendService $suspend): RedirectResponse
    {
        $suspend->activateUser($user, $request->user());

        return back()->with('status', 'Akun diaktifkan kembali.');
    }
}
