<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);

        $query = User::query();
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $perPage = $request->get('per_page', 15);
        $users = $query->orderBy('name')->paginate($perPage)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $this->authorize('create', User::class);

        return view('admin.users.create');
    }

    public function store(UserStoreRequest $request)
    {
        try {
            $validated = $request->validated();

            if ($request->hasFile('tanda_tangan')) {
                $file = $request->file('tanda_tangan');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/tanda-tangan'), $filename);
                $validated['tanda_tangan'] = 'uploads/tanda-tangan/' . $filename;
            }

            $validated['password'] = Hash::make($validated['password']);

            User::create($validated);

            ActivityLog::logCreate(User::latest()->first(), "Menambahkan user: {$validated['name']}");

            return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
        } catch (\Exception $e) {
            Log::error('Error storing user: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menambahkan user.');
        }
    }

    public function show(User $user)
    {
        $this->authorize('view', $user);

        return redirect()->route('users.edit', $user);
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);

        return view('admin.users.edit', compact('user'));
    }

    public function update(UserUpdateRequest $request, User $user)
    {
        try {
            $oldValues = $user->toArray();
            $validated = $request->validated();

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

            ActivityLog::logUpdate($user, $oldValues, "Memperbarui user: {$user->name}");

            return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Error updating user: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat memperbarui user.');
        }
    }

    public function destroy(User $user)
    {
        try {
            $this->authorize('delete', $user);

            if ($user->id === auth()->id()) {
                return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
            }

            if ($user->tanda_tangan && file_exists(public_path($user->tanda_tangan))) {
                unlink(public_path($user->tanda_tangan));
            }

            ActivityLog::logDelete($user, "Menghapus user: {$user->name}");
            $user->delete();

            return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Error deleting user: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menghapus user.');
        }
    }
}
