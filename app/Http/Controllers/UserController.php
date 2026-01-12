<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    protected function authorizeUserManagement(): void
    {
        $user = auth()->user();
        if (!$user || !$user->canManageUsers()) {
            abort(403);
        }
    }

    public function index(Request $request)
    {
        $this->authorizeUserManagement();

        $query = User::query();
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $this->authorizeUserManagement();

        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $this->authorizeUserManagement();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:superuser,ketua_rt,sekretaris,bendahara',
            'jabatan' => 'nullable|string|max:255',
            'tanda_tangan' => 'nullable|image|max:2048',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($request->hasFile('tanda_tangan')) {
            $file = $request->file('tanda_tangan');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/tanda-tangan'), $filename);
            $validated['tanda_tangan'] = 'uploads/tanda-tangan/' . $filename;
        }

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        $this->authorizeUserManagement();

        return redirect()->route('users.edit', $user);
    }

    public function edit(User $user)
    {
        $this->authorizeUserManagement();

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeUserManagement();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:superuser,ketua_rt,sekretaris,bendahara',
            'jabatan' => 'nullable|string|max:255',
            'tanda_tangan' => 'nullable|image|max:2048',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($request->hasFile('tanda_tangan')) {
            if ($user->tanda_tangan && file_exists(public_path($user->tanda_tangan))) {
                unlink(public_path($user->tanda_tangan));
            }
            $file = $request->file('tanda_tangan');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/tanda-tangan'), $filename);
            $validated['tanda_tangan'] = 'uploads/tanda-tangan/' . $filename;
        }

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $this->authorizeUserManagement();

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        if ($user->tanda_tangan && file_exists(public_path($user->tanda_tangan))) {
            unlink(public_path($user->tanda_tangan));
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}
