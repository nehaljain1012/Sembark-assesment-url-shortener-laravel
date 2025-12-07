<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShortUrlController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->isSuperAdmin()) {
            abort(403, 'SuperAdmin cannot view short URLs.');
        }

        if ($user->isAdmin()) {
            $shortUrls = ShortUrl::where('company_id', '!=', $user->company_id)->get();
        }
        elseif ($user->isMember()) {
            $shortUrls = ShortUrl::where('user_id', '!=', $user->id)->get();
        }
        else {
            $shortUrls = ShortUrl::where('company_id', $user->company_id)->get();
        }

        return view('short-urls.index', compact('shortUrls'));
    }

    public function create()
    {
        $user = auth()->user();
        if (!$user->isSales() && !$user->isManager()) {
            abort(403, 'You are not authorized to create short URLs.');
        }

        return view('short-urls.create');
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if (!$user->isSales() && !$user->isManager()) {
            return back()->withErrors(['error' => 'You are not authorized to create short URLs.']);
        }

        $request->validate([
            'original_url' => 'required|url',
        ]);

        $shortCode = $this->generateUniqueShortCode();

        ShortUrl::create([
            'short_code' => $shortCode,
            'original_url' => $request->original_url,
            'user_id' => $user->id,
            'company_id' => $user->company_id,
        ]);

        return redirect()->route('short-urls.index')->with('success', 'Short URL created successfully!');
    }

    public function redirect($shortCode)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'You must be logged in to access short URLs.');
        }

        $shortUrl = ShortUrl::where('short_code', $shortCode)->firstOrFail();

        $shortUrl->increment('clicks');

        return redirect($shortUrl->original_url);
    }

    private function generateUniqueShortCode()
    {
        do {
            $shortCode = Str::random(6);
        } while (ShortUrl::where('short_code', $shortCode)->exists());

        return $shortCode;
    }
}