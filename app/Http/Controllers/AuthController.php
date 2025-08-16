<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Student;

class AuthController extends Controller
{
    // Hardcoded admin credentials
    private $adminUsername = 'admin';
    private $adminPassword = 'admin123';

    // Prevent back button caching
    // public function __construct()
    // {
    //     $this->middleware(function ($request, $next) {
    //         $response = $next($request);
    //         return $response->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
    //                         ->header('Pragma', 'no-cache')
    //                         ->header('Expires', 'Sat, 01 Jan 1990 00:00:00 GMT');
    //     });
    // }

    // Show login page
    public function showLogin()
    {
        if(session()->has('role')){
            if(session('role') === 'admin') return redirect('/dashboard');
            if(session('role') === 'user') return redirect('/home');
        }
        return view('login');
    }

    // Handle login
   public function login(Request $request)
{
    $request->validate([
        'username' => 'required',
        'password' => 'required'
    ]);

    // Admin login
    if ($request->username === $this->adminUsername && $request->password === $this->adminPassword) {
        session(['role' => 'admin', 'name' => 'Admin']);
        return redirect('/dashboard');
    }

    // Normal user login (email or name)
   // Normal user login using email or name
if (Auth::attempt(['email' => $request->username, 'password' => $request->password]) 
    || Auth::attempt(['name' => $request->username, 'password' => $request->password])) 
{
    session(['role' => 'user']);
    return redirect('/home')->with('success', 'Login Successful!');
}


    return back()->with('error', 'Invalid credentials.');
}


    // Show register page
    public function showRegister()
    {
        if(session()->has('role')) return redirect('/home');
        return view('register');
    }

    // Handle registration
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->save();

        return redirect('/login')->with('success', 'Registration successful! Please login.');
    }

    // Admin dashboard
    public function dashboard()
    {
        if(session('role') !== 'admin'){
            return redirect('/login')->with('error', 'Please login first!');
        }

        $students = Student::all();
        return view('dashboard', compact('students'));
    }

    // Normal user home page
    public function home()
    {
        if(session('role') !== 'user'){
            return redirect('/login')->with('error', 'Please login first!');
        }

        $user = Auth::user();
        return view('index', compact('user'));
    }

    // Add student form submission (user only)
    public function adddata(Request $req)
    {
        if(session('role') !== 'user'){
            return redirect('/login')->with('error', 'Please login first!');
        }

        $student = new Student;
        $student->name = $req->name;
        $student->gender = $req->gender;
        $student->dob = $req->dob;
        $student->email = $req->email;
        $student->phone = $req->phone;
        $student->course = $req->course;
        $student->date_of_admission = $req->date_of_admission;
        $student->save();

        // Reset the form after submission
        return back()->with('success', 'Student added successfully!');
    }

    // Filter students (admin only)
    public function filter(Request $request)
    {
        if(session('role') !== 'admin'){
            return redirect('/login')->with('error', 'Unauthorized access.');
        }

        $query = Student::query();

        if ($request->has('name') && !empty($request->name)) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->has('course') && !empty($request->course)) {
            $query->where('course', $request->course);
        }

        if ($request->has('sort') && $request->sort == 'latest') {
            $query->orderBy('date_of_admission', 'desc');
        } elseif ($request->has('sort') && $request->sort == 'oldest') {
            $query->orderBy('date_of_admission', 'asc');
        }

        $students = $query->get();
        return view('dashboard', compact('students'));
    }

    // Logout
    public function logout(Request $request)
    {
        $request->session()->flush();
        Auth::logout();

        return redirect('/login')->with('success', 'You have been logged out successfully.');
    }
}
