<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Str;

class ShortUrlController extends Controller
{
    public function create()
    {
        return view('shortUrls.create');
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'original_url' => ['required', 'url'],
        ]);
        $user = auth()->user();
        // Generate a unique short code
        do {
            $shortCode = Str::random(6);
        } while (ShortUrl::where('short_code', $shortCode)->exists());
        ShortUrl::create([
            'company_id' => $user->company_id,
            'user_id' => $user->id,
            'original_url' => $validated['original_url'],
            'short_code' => $shortCode,
            'hits' => 0,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('status', 'Short URL created successfully.');
    }

    public function redirect(string $shortCode)
    {
        $shortUrl = ShortUrl::where('short_code', $shortCode)->firstOrFail();
        // Increment hit count
        $shortUrl->increment('hits');
        return redirect()->away($shortUrl->original_url);
    }
}
