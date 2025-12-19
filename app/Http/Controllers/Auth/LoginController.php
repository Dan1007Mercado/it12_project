<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        // Create master admin on construct
        User::createMasterAdmin();
    }

    /**
     * Show the application's login form with register option.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Show the registration form.
     *
     * @return \Illuminate\View\View
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle a login request to the application.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Attempt to authenticate
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $user = Auth::user();
            
            // Check if user is active
            if (!$user->isActive()) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Your account has been deactivated. Please contact administrator.',
                ])->onlyInput('email');
            }
            
            $request->session()->regenerate();
            
            // Redirect based on user role
            if ($user->isDelivery()) {
                return redirect()->route('deliveries.index');
            } elseif ($user->isHelper()) {
                return redirect()->route('orders.create');
            }

            return redirect()->intended($this->redirectTo);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Handle a registration request.
     */
    public function register(Request $request)
    {
        // First, validate master admin credentials
        $masterValidation = Validator::make($request->all(), [
            'master_email' => ['required', 'email'],
            'master_password' => ['required'],
        ]);

        if ($masterValidation->fails()) {
            return back()->withErrors($masterValidation)->withInput();
        }

        // Verify master admin credentials
        if ($request->master_email !== 'admin@gmail.com' || 
            !Hash::check($request->master_password, User::where('email', 'admin@gmail.com')->first()->password)) {
            return back()->withErrors([
                'master_email' => 'Invalid master admin credentials.',
            ])->withInput();
        }

        // Now validate new user data
        $userValidation = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'string', 'in:owner,delivery,helper'],
        ]);

        if ($userValidation->fails()) {
            return back()->withErrors($userValidation)->withInput();
        }

        // Create the new user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            
        ]);

        // Automatically log in the new user
        Auth::login($user);

        return redirect($this->redirectTo)
            ->with('success', 'Account created successfully!');
    }

    /**
     * Show forgot password form.
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle forgot password request.
     */
    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // For simplicity, we'll just show a message
        // In production, you would implement password reset functionality
        return back()->with('status', 
            'If this email exists in our system, password reset instructions will be sent.'
        );
    }

    /**
     * Show reset password form.
     */
    public function showResetPasswordForm(Request $request)
    {
        return view('auth.reset-password', ['token' => $request->token]);
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}