<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index', [
            'users' => User::query()->orderBy('name')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('admin.users.form', ['account' => new User()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, null);
        $data['password'] = bcrypt($data['password']);

        User::create($data);

        return redirect()->route('admin.akun-pengguna.index')->with('success', 'Akun pengguna berhasil dibuat.');
    }

    public function edit(User $account)
    {
        return view('admin.users.form', ['account' => $account]);
    }

    public function update(Request $request, User $account): RedirectResponse
    {
        $data = $this->validated($request, $account);

        if ($data['password'] === null || $data['password'] === '') {
            unset($data['password']);
        } else {
            $data['password'] = bcrypt($data['password']);
        }

        $account->update($data);

        return redirect()->route('admin.akun-pengguna.index')->with('success', 'Akun pengguna berhasil diperbarui.');
    }

    public function destroy(User $account): RedirectResponse
    {
        if ($account->is(request()->user())) {
            return back()->with('error', 'Anda tidak bisa menghapus akun yang sedang digunakan.');
        }

        $account->delete();

        return redirect()->route('admin.akun-pengguna.index')->with('success', 'Akun pengguna berhasil dihapus.');
    }

    private function validated(Request $request, ?User $account): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email' . ($account ? ',' . $account->id : '')],
            'password' => [$account ? 'nullable' : 'required', 'string', 'min:8', 'max:64'],
            'role' => ['required', 'in:' . implode(',', array_keys(User::ROLES))],
        ];

        $messages = ['unique' => ':attribute sudah dipakai akun lain.'];

        return $request->validate($rules, $messages, [
            'name' => 'nama',
            'email' => 'email',
            'password' => 'kata sandi',
            'role' => 'role',
        ]);
    }
}
