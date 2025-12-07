<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortUrl; // <--- Ye line SABSE ZAROORI hai
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $urls = [];

        // Role 1: SuperAdmin
        if ($user->role == 1) {
            $urls = ShortUrl::with('user')->latest()->get();
        } 
        // Role 2: Admin
        elseif ($user->role == 2) {
            $urls = ShortUrl::where('company_id', $user->company_id)->latest()->get();
        } 
        // Role 3: Member
        else {
            $urls = ShortUrl::where('user_id', $user->id)->latest()->get();
        }

        return view('dashboard', compact('urls'));
    }
}