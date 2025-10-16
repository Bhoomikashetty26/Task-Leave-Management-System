<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
{
    // dd('hi');
    $credentials = $request->only('email', 'password');
    if (!Auth::attempt($credentials)) {
        return response()->json(['error' => 'Auth failed: Invalid Email or Password'], 401);
    }

    $user = Auth::user();
    // dd('hi');

    // Determine the redirect URL based on user role
    if ($user->role == 'admin') {
        $redirectUrl = '/dashboard';
    } else {
        if ($user->is_profile_completed) {
            $redirectUrl = "/userlogin/{$user->id}";
        } else {
            $redirectUrl = '/userleave/employeeprofile';
        }
    }
// dd($redirectUrl);
    return response()->json([
        'message' => 'Logged in successfully',
        'data' => [
            'id' => $user->id,
            'token' => $user->createToken('authToken')->plainTextToken,
            'role' => $user->role,
            'name' => $user->name,
            'redirect' => $redirectUrl // Send redirect URL in response
        ]
    ], 200);
}


    public function logout(Request $request)
    {
        return response()->json(['message' => 'Logged out'], 200);
    }


    public function showLoginForm()
    {
        return view('login'); // Load the login view
    }

}
