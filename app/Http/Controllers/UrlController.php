<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortUrl; // <--- Ye line missing thi, isliye error aaya
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class UrlController extends Controller
{
    // URL Save karne ka logic
    public function store(Request $request)
    {
        // SuperAdmin URL create nahi kar sakta
        if (Auth::user()->role == 1) {
            abort(403, 'Super Admin cannot create URLs');
        }

        // Validation
        $request->validate([
            'original_url' => 'required|url'
        ]);

        // Save to Database
        ShortUrl::create([
            'original_url' => $request->original_url,
            'short_code' => Str::random(6), // 6 letters ka random code
            'user_id' => Auth::id(),
            'company_id' => Auth::user()->company_id,
        ]);

        return back()->with('success', 'URL Created Successfully!');
    }

    // Short URL kholne par Original par bhejne ka logic
    public function redirect($code)
    {
        $url = ShortUrl::where('short_code', $code)->firstOrFail();
        
        // Clicks badhao
        $url->increment('clicks');

        // Original site par bhej do
        return redirect($url->original_url);
    }
}