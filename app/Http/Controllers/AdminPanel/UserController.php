<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Factory;
use App\Models\Line;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $factories = Factory::where('is_active', true)->with('floors.lines')->get();

        return view('pages.admin-panel.settings-index', ['data' => [
            'me' => $request->user()->username,
            'defaultRole' => 'Management viewer',
            'lineRole' => 'Line QC',
            'tones' => ['IE Manager' => 'ie', 'Administrator' => 'adm'],
            'factories' => $factories->map(fn ($f) => [
                'id' => $f->id,
                'name' => $f->name,
                'floors' => $f->floors->map(fn ($fl) => [$fl->code, $fl->name, $fl->lines->where('is_active', true)->pluck('code')->values()]),
            ]),
            'roles' => Role::orderBy('id')->pluck('description', 'name'),
            'users' => $this->rows(),
        ]]);
    }

    public function store(Request $request)
    {
        $request->merge(['user' => strtolower(trim((string) $request->user))]);
        $extra = $request->validate(['user' => ['required', 'regex:/^[a-z0-9._-]{2,30}$/', 'unique:users,username']], [
            'user.unique' => 'This username is already taken.',
            'user.regex' => 'Username: 2–30 letters, numbers, dot, dash or underscore.',
        ]);
        [$data, $lines] = $this->validated($request);
        $data['password'] ??= 'changeme';
        $user = User::create($data + ['username' => $extra['user']]);
        $user->lines()->sync($lines);
        $user->syncRoles([Role::find($data['role_id'])]);

        return ['users' => $this->rows()];
    }

    public function update(Request $request, User $user)
    {
        $this->guardAdmin($request, $user);
        [$data, $lines] = $this->validated($request);
        abort_if($request->user()->is($user) && $data['role_id'] != $user->role_id, 422, 'You cannot change your own role.');
        if ($data['password'] === null) {
            unset($data['password']);
        }
        $user->update($data);
        $user->lines()->sync($lines);
        $user->syncRoles([Role::find($data['role_id'])]);

        return ['users' => $this->rows()];
    }

    public function toggle(Request $request, User $user)
    {
        $this->guardAdmin($request, $user);
        abort_if($request->user()->is($user), 422, 'You cannot do this to your own account.');
        $user->update(['is_active' => ! $user->is_active]);

        return ['users' => $this->rows()];
    }

    public function destroy(Request $request, User $user)
    {
        $this->guardAdmin($request, $user);
        abort_if($request->user()->is($user), 422, 'You cannot do this to your own account.');
        $user->delete();

        return ['users' => $this->rows()];
    }

    private function guardAdmin(Request $request, User $user): void
    {
        abort_if($user->isAdmin() && ! $request->user()->isAdmin(), 403, 'Only an Administrator can change this user.');
    }

    private function validated(Request $request): array
    {
        $v = $request->validate([
            'name' => 'required|string|max:100',
            'role' => 'required|exists:roles,name',
            'factory' => ['required', Rule::exists('factories', 'id')],
            'floor' => ['nullable', Rule::exists('floors', 'code')->where('factory_id', $request->factory)],
            'lines' => 'array',
            'lines.*' => 'string',
            'password' => 'nullable|string|min:6',
        ], ['name.required' => 'Full name is required.']);

        $role = Role::where('name', $v['role'])->first();
        abort_if($role->is_locked && ! $request->user()->isAdmin(), 403, 'Only an Administrator can give this role.');

        $floor = Factory::find($v['factory'])->floors()->where('code', $v['floor'] ?? null)->first();
        $lines = Line::whereIn('code', $v['lines'] ?? [])
            ->whereHas('floor', fn ($q) => $q->where('factory_id', $v['factory']))
            ->when($floor, fn ($q) => $q->where('floor_id', $floor->id))
            ->pluck('id');
        abort_if($role->name === 'Line QC' && $lines->isEmpty(), 422, 'Tick at least one line for a Line QC user.');

        return [[
            'name' => $v['name'],
            'role_id' => $role->id,
            'factory_id' => $v['factory'],
            'floor_id' => $floor?->id,
            'password' => $v['password'] ?? null,
        ], $lines];
    }

    private function rows()
    {
        return User::with('role', 'floor', 'lines')->orderBy('name')->get()->map(fn ($u) => [
            'id' => $u->id,
            'name' => $u->name,
            'user' => $u->username,
            'role' => $u->role->name,
            'factory' => $u->factory_id,
            'floor' => $u->floor?->code ?? '',
            'lines' => $u->lines->pluck('code'),
            'active' => $u->is_active,
        ]);
    }
}
