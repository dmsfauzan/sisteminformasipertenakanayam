<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()->when($request->search, fn ($q, $v) => $q->where(fn ($q) => $q->where('name', 'like', "%{$v}%")->orWhere('email', 'like', "%{$v}%")))->when($request->role, fn ($q, $v) => $q->where('role', $v))->when($request->filled('active'), fn ($q) => $q->where('is_active', $request->boolean('active')))->latest()->paginate(15)->withQueryString();

        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        return view('users.form', ['user' => new User]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        User::create($request->validated());

        return redirect()->route('users.index')->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('users.form', compact('user'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $isLastSuperAdmin = $user->isSuperAdmin() && $user->is_active && User::where('role', 'super_admin')->where('is_active', true)->count() === 1;
        if ($isLastSuperAdmin && (! $request->boolean('is_active') || $request->role !== 'super_admin')) {
            return back()->withErrors(['is_active' => 'Super Admin aktif terakhir tidak dapat dinonaktifkan atau diubah perannya.'])->withInput();
        } $data = $request->safe()->except(['password', 'password_confirmation']);
        if ($request->filled('password')) {
            $data['password'] = $request->password;
        } $user->update($data);

        return redirect()->route('users.index')->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->is(auth()->user())) {
            return back()->withErrors(['user' => 'Akun sendiri tidak dapat dihapus.']);
        }

        if ($user->isSuperAdmin() && User::where('role', 'super_admin')->where('is_active', true)->whereKeyNot($user->id)->doesntExist()) {
            return back()->withErrors(['user' => 'Super Admin aktif terakhir tidak dapat dihapus.']);
        }

        $user->delete();

        return back()->with('success', 'Akun berhasil dihapus.');
    }
}
