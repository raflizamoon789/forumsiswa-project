<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use App\Support\DbContext;
use App\Support\UserRules;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $allowedSorts = ['name', 'nis', 'role', 'points', 'created_at'];
        $sort = in_array($request->query('sort'), $allowedSorts, true)
            ? $request->query('sort')
            : 'created_at';
        $dir = in_array($request->query('dir'), ['asc', 'desc'], true)
            ? $request->query('dir')
            : 'desc';

        $search = trim((string) $request->query('q', ''));
        $roleFilter = in_array($request->query('role'), ['siswa', 'moderator', 'admin'], true)
            ? $request->query('role')
            : null;

        $users = User::query()
            ->select('id', 'name', 'nis', 'username', 'email', 'role', 'points', 'created_at')
            ->withCount(['posts', 'communities'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($roleFilter, fn ($q) => $q->where('role', $roleFilter))
            ->orderBy($sort, $dir)
            ->orderBy('id', $dir)
            ->paginate(15)
            ->withQueryString();

        $roleCounts = User::query()
            ->selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        return view('admin.users.index', compact('users', 'roleCounts', 'sort', 'dir'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => UserRules::name(),
            'nis'      => UserRules::nis(),
            'username' => UserRules::username(),
            'email'    => UserRules::email(),
            'role'     => ['required', Rule::in(['siswa', 'moderator', 'admin'])],
            'password' => UserRules::password(true),
        ]);

        DbContext::run($request->user()->id, 'admin_create_user', function () use ($data) {
            $user = (new User)->forceFill([
                'name'     => $data['name'],
                'nis'      => $data['nis'],
                'username' => strtolower($data['username']),
                'email'    => strtolower($data['email']),
                'role'     => $data['role'],
                'password' => Hash::make($data['password']),
            ]);
            $user->save();
        });

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => UserRules::name(),
            'nis'      => UserRules::nis($user->id),
            'username' => UserRules::username($user->id),
            'email'    => UserRules::email($user->id),
            'role'     => ['required', Rule::in(['siswa', 'moderator', 'admin'])],
            'password' => UserRules::password(false),
        ]);

        DbContext::run($request->user()->id, 'admin_update_user', function () use ($user, $data) {
            $locked = User::whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ($locked->role === 'admin' && $data['role'] !== 'admin') {
                $this->ensureNotLastAdmin();
            }

            $attrs = Arr::only($data, ['name', 'nis', 'username', 'email', 'role']);
            $attrs['username'] = strtolower($attrs['username']);
            $attrs['email'] = strtolower($attrs['email']);

            if (! empty($data['password'])) {
                $attrs['password'] = Hash::make($data['password']);
            }

            $locked->forceFill($attrs)->save(); // perubahan role dicatat T3
        });

        return redirect()->route('admin.users.index')->with('success', 'User diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun sendiri.']);
        }

        try {
            DbContext::run($request->user()->id, 'admin_delete_user', function () use ($request, $user) {
                $locked = User::whereKey($user->id)->lockForUpdate()->firstOrFail();

                if ($locked->role === 'admin') {
                    $this->ensureNotLastAdmin();
                }

                // Cascade tidak memicu trigger, jadi jejak penghapusan dicatat eksplisit
                AuditLog::create([
                    'event'      => 'user_deleted',
                    'entity_id'  => $locked->id,
                    'actor_id'   => $request->user()->id,
                    'payload'    => ['name' => $locked->name, 'nis' => $locked->nis, 'role' => $locked->role],
                    'created_at' => now(),
                ]);

                $locked->delete();
            });
        } catch (QueryException $e) {
            // mis. FK reports.handled_by tanpa nullOnDelete
            return back()->withErrors(['user' => 'User tidak dapat dihapus karena masih terkait data lain.']);
        }

        return redirect()->route('admin.users.index')->with('success', 'User dihapus.');
    }

    private function ensureNotLastAdmin(): void
    {
        // Mengunci semua baris admin agar dua permintaan bersamaan tidak lolos
        $admins = User::where('role', 'admin')->lockForUpdate()->pluck('id');

        if ($admins->count() <= 1) {
            throw ValidationException::withMessages([
                'role' => 'Tidak dapat mengubah atau menghapus admin terakhir.',
            ]);
        }
    }
}
