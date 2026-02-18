<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ClientUserController extends Controller
{
    /**
     * @var array<int, string>
     */
    private const PERMISSIONS = [
        'projects',
        'invoices',
        'proposals',
        'tickets',
        'deliverables',
    ];

    public function create(Client $client): View
    {
        return view('admin.clients.users.create', [
            'client' => $client,
            'permissionKeys' => self::PERMISSIONS,
        ]);
    }

    public function store(Request $request, Client $client): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['nullable'],
        ]);

        $permissions = $this->normalizePermissions($data['permissions'] ?? []);

        User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'client',
            'client_id' => $client->id,
            'portal_permissions' => $permissions,
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.clients.show', $client)
            ->with('success', 'Portal user created.');
    }

    public function edit(Client $client, User $user): View
    {
        $this->assertClientUser($client, $user);

        return view('admin.clients.users.edit', [
            'client' => $client,
            'user' => $user,
            'permissionKeys' => self::PERMISSIONS,
        ]);
    }

    public function update(Request $request, Client $client, User $user): RedirectResponse
    {
        $this->assertClientUser($client, $user);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['nullable'],
        ]);

        $permissions = $this->normalizePermissions($data['permissions'] ?? []);

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'portal_permissions' => $permissions,
            ...(empty($data['password']) ? [] : ['password' => Hash::make($data['password'])]),
        ]);

        return redirect()
            ->route('admin.clients.show', $client)
            ->with('success', 'Portal user updated.');
    }

    public function destroy(Client $client, User $user): RedirectResponse
    {
        $this->assertClientUser($client, $user);

        $user->delete();

        return redirect()
            ->route('admin.clients.show', $client)
            ->with('success', 'Portal user deleted.');
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array<string, bool>
     */
    private function normalizePermissions(array $input): array
    {
        $out = [];
        foreach (self::PERMISSIONS as $key) {
            $out[$key] = array_key_exists($key, $input);
        }

        return $out;
    }

    private function assertClientUser(Client $client, User $user): void
    {
        if (! $user->isClient() || (int) $user->client_id !== (int) $client->id) {
            abort(404);
        }
    }
}

