<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $companies = collect();
        $shortUrls = collect();
        $teamMembers = collect();

        // SuperAdmin
        if ($user->isSuperAdmin()) {

            $companies = Company::latest()->paginate(10);

            $shortUrls = ShortUrl::with(['company', 'user'])
                ->latest()
                ->paginate(10);
        }

        // Admin
        if ($user->isAdmin()) {

            $teamMembers = User::where('company_id', $user->company_id)
                ->with('role')
                ->latest()
                ->paginate(10);

            // $shortUrls = ShortUrl::with('user')
            //     ->where('company_id', $user->company_id)
            //     ->where('user_id', '!=', $user->id) // don't show own URLs
            //     ->latest()
            //     ->paginate(10);

            $shortUrls = ShortUrl::with(['user', 'company'])
                ->where('company_id', $user->company_id)
                ->latest()
                ->paginate(10);
        }

        return view('dashboard', compact(
            'user',
            'companies',
            'shortUrls',
            'teamMembers'
        ));
    }
}
