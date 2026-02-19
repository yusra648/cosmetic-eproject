<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
       public function index()
    {
        $products = Product::all();
        return view('website.index', compact('products'));
    }
        public function about()
    {
        return view('website.about');
    }

    public function contact()
    {
        return view('website.contact');
    }

    public function service()
    {
        return view('website.service');
    }
    public function gallery()
    {
        return view('website.gallery');
    }
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'gender'   => 'nullable|string'
        ]);

        // User create (default role = user)
       $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'gender'   => $request->gender,
        ]);
Auth::login($user);

        return redirect()->back()->with('success', 'Account Created Successfully!');
    }

    public function login(Request $request)
    {
        // Validation
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        // ✅ Hardcoded Admin credentials
        $adminEmail = "rimsha@gmail.com";
        $adminPassword = "rimsha123@"; 

        // Check if admin login
        if ($request->email === $adminEmail && $request->password === $adminPassword) {
            // Admin role set in session
            $request->session()->put('role', 'admin');
            $request->session()->put('name', 'Rimsha'); 
            return redirect()->route('dashboard')->with('success', 'Welcome Admin!');
        }

        // ✅ Normal user login
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();
            $request->session()->put('role', 'user');
                $request->session()->put('name', Auth::user()->name); 
            return redirect()->back()->with('success', 'Login successful!');
        }

        // Failed login
        return redirect()->back()->with('error', 'Invalid email or password!');
    }
    public function logout(Request $request)
{
    Auth::logout(); // Laravel logout
    $request->session()->invalidate(); // session destroy
    $request->session()->regenerateToken(); // token regenerate for security

    return redirect('/')->with('success', 'You have been logged out successfully!');
}

}
