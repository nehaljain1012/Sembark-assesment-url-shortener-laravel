<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class InvitationController extends Controller
{
    public function create()
    {
        $user = auth()->user();
        if ($user->isSuperAdmin() || !$user->company_id) {
            abort(403, 'You are not authorized to invite users.');
        }
        $roles = Role::where('name', '!=', 'SuperAdmin')->get();
        
        return view('invitations.create', compact('roles'));
    }
    
    public function store(Request $request)
    {
        $user = auth()->user();
       if ($user->isSuperAdmin() || !$user->company_id) {
            return back()->withErrors(['error' => 'You are not authorized to invite users.']);
        }

        $request->validate([
            'email' => 'required|email|unique:users,email',
            'role_id' => 'required|exists:roles,id',
        ]);
        $role = Role::findOrFail($request->role_id);
        if ($user->isAdmin() && ($role->name === 'Admin' || $role->name === 'Member')) {
            return back()->withErrors(['error' => 'Admin cannot invite Admin or Member.']);
        }

        $invitation = Invitation::create([
            'email' => $request->email,
            'token' => Str::random(32),
            'company_id' => $user->company_id,
            'role_id' => $request->role_id,
            'invited_by' => $user->id,
        ]);
        $inviteLink = route('invitations.accept', $invitation->token);

        return back()->with('success', "Invitation sent! Link: {$inviteLink}");
    }
    public function show($token)
    {
        $invitation = Invitation::where('token', $token)
            ->whereNull('accepted_at')
            ->firstOrFail();

        return view('invitations.accept', compact('invitation'));
    }

    public function accept(Request $request, $token)
    {
        $invitation = Invitation::where('token', $token)
            ->whereNull('accepted_at')
            ->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $invitation->email,
            'password' => Hash::make($request->password),
            'company_id' => $invitation->company_id,
            'role_id' => $invitation->role_id,
        ]);

        $invitation->update(['accepted_at' => now()]);

        auth()->login($user);

        return redirect()->route('dashboard')->with('success', 'Account created successfully!');
    }
}