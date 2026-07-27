<?php

namespace App\Http\Controllers;

use App\Enums\RoleEnum;
use App\Models\Company;
use App\Models\Invitation;
use App\Models\Role;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class InvitationController extends Controller
{
    use AuthorizesRequests;

    public function create(Request $request)
    {
        $user = $request->user();
        $role = $request->query('role');

        // Only SuperAdmin gets here with role=Admin (new company flow)
        $isNewCompanyFlow = $user->isSuperAdmin() && $role === RoleEnum::ADMIN;

        return view('invitations.create', [
            'role' => $role,
            'isNewCompanyFlow' => $isNewCompanyFlow,
        ]);
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'role' => [
                'required',
                'string',
                'in:' . RoleEnum::ADMIN . ',' . RoleEnum::MEMBER,
            ],
            'company_name' => ['required_if:role,Admin', 'string', 'max:255'],
        ]);

        $user = $request->user();

        $this->authorize('create', [Invitation::class, $validated['role']]);

        $roleModel = Role::where('name', $validated['role'])->firstOrFail();

        $company = $user->isSuperAdmin()
            ? Company::create(['name' => $validated['company_name']])
            : $user->company;

        Invitation::create([
            'company_id' => $company->id,
            'name' => $validated['name'] ?? null,
            'email' => $validated['email'],
            'role_id' => $roleModel->id,
            'invited_by' => $user->id,
            'token' => Str::random(40),
        ]);

        return redirect()->route('dashboard')->with('status', 'Invitation sent to ' . $validated['email']);
    }


    public function accept($token)
    {
        $invitation = Invitation::where('token', $token)
            ->whereNull('accepted_at')
            ->firstOrFail();

        return view('invitations.accept', compact('invitation'));
    }

    public function complete(Request $request, string $token)
    {
        $invitation = Invitation::where('token', $token)
            ->whereNull('accepted_at')
            ->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $invitation->email,
            'password' => Hash::make($validated['password']),
            'company_id' => $invitation->company_id,
            'role_id' => $invitation->role_id,
        ]);

        $invitation->update([
            'accepted_at' => now(),
        ]);

        return redirect()
            ->route('login')
            ->with('status', 'Account created successfully. Please login.');
    }
}
