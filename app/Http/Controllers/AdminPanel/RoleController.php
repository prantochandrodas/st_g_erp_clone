<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Screen;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index()
    {
        return view('pages.admin-panel.settings-roles-page', $this->payload());
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Only an Administrator can manage roles.');
        $request->merge(['code' => Str::slug($request->code ?: $request->name, '_')]);
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:roles,name',
            'code' => 'required|string|max:100|unique:roles,code',
            'description' => 'nullable|string|max:255',
            'from' => 'required|exists:roles,id',
        ]);
        $from = Role::with('screens')->find($data['from']);
        unset($data['from']);
        $role = Role::create($data);

        $access = Screen::all()->mapWithKeys(function ($s) use ($from) {
            $pivot = $from->screens->find($s->id)?->pivot;

            return [$s->id => [
                'can_view' => $from->is_locked || $pivot?->can_view,
                'can_edit' => ! $s->view_only && ($from->is_locked || $pivot?->can_edit),
            ]];
        });
        $role->screens()->sync($access->all());

        return $this->payload() + ['current' => $role->id];
    }

    public function update(Request $request, Role $role)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Only an Administrator can manage roles.');
        abort_if($role->is_locked, 422, 'Administrator access is locked.');
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('roles')->ignore($role)],
            'description' => 'nullable|string|max:255',
            'access' => 'required|array',
            'access.*' => 'in:e,v,-',
        ]);
        $screens = Screen::orderBy('sort')->get();
        abort_unless(count($data['access']) === $screens->count(), 422, 'Reload the page and try again.');

        $role->update([
            'name' => $role->is_builtin ? $role->name : $data['name'],
            'description' => $data['description'] ?? null,
        ]);
        $role->screens()->sync($screens->values()->mapWithKeys(fn ($s, $i) => [$s->id => [
            'can_view' => $data['access'][$i] !== '-',
            'can_edit' => ! $s->view_only && $data['access'][$i] === 'e',
        ]])->all());

        return $this->payload() + ['current' => $role->id];
    }

    private function payload(): array
    {
        $screens = Screen::orderBy('sort')->get();

        return [
            'screens' => $screens->map(fn ($s) => [$s->name, $s->description, $s->view_only ? 1 : 0]),
            'roles' => Role::with('screens')->withCount('users')->orderBy('id')->get()->map(fn ($r) => [
                'id' => $r->id,
                'name' => $r->name,
                'desc' => (string) $r->description,
                'users' => $r->users_count,
                'built' => $r->is_builtin,
                'lock' => $r->is_locked,
                'p' => $screens->map(function ($s) use ($r) {
                    $p = $r->screens->find($s->id)?->pivot;
                    if ($r->is_locked) {
                        return $s->view_only ? 'v' : 'e';
                    }

                    return $p?->can_edit ? 'e' : ($p?->can_view ? 'v' : '-');
                }),
            ]),
        ];
    }
}
