<?php

namespace App\Http\Controllers\Company;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class TeamUserController extends Controller
{
    public function index(Request $request): View
    {
        $companyId = (int) $request->user()->company_id;
        $users = User::query()
            ->where('company_id', $companyId)
            ->where('role', UserRole::User)
            ->orderBy('name')
            ->paginate(30);

        return view('company.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('company.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $companyId = (int) $request->user()->company_id;
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        User::query()->create([
            'company_id' => $companyId,
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => UserRole::User,
        ]);

        return redirect()
            ->route('company.users.index')
            ->with('status', __('User created.'));
    }

    public function edit(User $user, Request $request): View
    {
        $this->authorizeTeamUser($user, $request);
        if ($user->role !== UserRole::User) {
            abort(404);
        }

        return view('company.users.edit', compact('user'));
    }

    public function update(User $user, Request $request): RedirectResponse
    {
        $this->authorizeTeamUser($user, $request);
        if ($user->role !== UserRole::User) {
            abort(404);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        return redirect()
            ->route('company.users.index')
            ->with('status', __('User updated.'));
    }

    public function destroy(User $user, Request $request): RedirectResponse
    {
        $this->authorizeTeamUser($user, $request);
        if ($user->role !== UserRole::User) {
            abort(404);
        }
        if ($user->id === $request->user()->id) {
            abort(403);
        }

        $user->delete();

        return redirect()
            ->route('company.users.index')
            ->with('status', __('User removed.'));
    }

    private function authorizeTeamUser(User $user, Request $request): void
    {
        if ((int) $user->company_id !== (int) $request->user()->company_id) {
            abort(404);
        }
    }
}
