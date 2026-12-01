<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.pengelola.index', ['users' => User::orderBy('name')->paginate(15)]);
    }

    public function create(): View
    {
        return view('admin.pengelola.form', ['user' => new User()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['password'] = bcrypt($data['password']);
        $user = User::create($data);

        ActivityLog::record('user.created', $user, ['role' => $user->role, 'via' => 'admin']);

        return redirect()->route('admin.pengelola.index')->with('status', 'Akun berhasil dibuat.');
    }

    public function edit(User $user): View
    {
        return view('admin.pengelola.form', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validated($request, $user);
        if (($data['password'] ?? null) === null) {
            unset($data['password']);
        } else {
            $data['password'] = bcrypt($data['password']);
        }
        // admin terakhir tidak boleh di-downgrade/mengubah role sendiri
        if ($user->id === $request->user()->id && isset($data['role']) && $data['role'] !== 'admin') {
            return back()->with('status', 'Tidak bisa mengubah role akun sendiri.');
        }
        $user->update($data);

        ActivityLog::record('user.updated', $user, ['role' => $user->role]);

        return redirect()->route('admin.pengelola.index')->with('status', 'Akun berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('status', 'Tidak bisa menghapus akun sendiri.');
        }
        $user->delete();
        ActivityLog::record('user.deleted', $user, ['email' => $user->email]);

        return redirect()->route('admin.pengelola.index')->with('status', 'Akun dihapus.');
    }

    private function validated(Request $request, ?User $user = null): array
    {
        $passwordRules = $user ? ['nullable', 'string', 'min:10'] : ['required', 'string', 'min:10'];

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'role' => ['required', Rule::in(['admin', 'pengelola'])],
            'password' => $passwordRules,
        ]);
    }
}
