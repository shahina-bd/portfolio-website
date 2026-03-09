<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Skill;
use App\Models\Portfolio;
use App\Models\Contact;
use App\Models\Blog;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $user = User::first();

        $skills = Skill::all();
        $portfolios = Portfolio::all();
        $contacts = $user ? $user->contacts()->where('is_active', true)->get() : collect();
        $blogs = $user ? $user->blogs()->where('is_active', true)->get() : collect();

        return view('frontend.home', compact('user', 'skills', 'portfolios', 'contacts', 'blogs'));
    }

    public function skills()
    {
        $skills = Skill::all();

        return view('frontend.skills', compact('skills'));
    }

    public function portfolio()
    {
        $portfolios = Portfolio::all();

        return view('frontend.portfolio', compact('portfolios'));
    }

    public function contact()
    {
        $user = User::first();
        $contacts = $user ? $user->contacts()->where('is_active', true)->get() : collect();

        return view('frontend.contact', compact('contacts'));
    }

    public function submitContact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        $user = User::first();
        if ($user) {
            $data['user_id'] = $user->id;
        }

        Contact::create($data);

        return redirect()->back()->with('success', 'Thank you for your message!');
    }
}