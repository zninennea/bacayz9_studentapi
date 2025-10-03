<?php
namespace App\Http\Controllers; // [cite: 30]
use App\Models\User; // [cite: 31]
use Illuminate\Http\Request; // [cite: 32]
use Illuminate\Support\Facades\Hash; // [cite: 33]

class AuthController extends Controller // [cite: 34]
{
    // Register a new user
    public function register(Request $request) // [cite: 37]
    {
        $user = User::create([
            'name' => $request->name, // [cite: 41]
            'email' => $request->email, // [cite: 42]
            'password' => Hash::make($request->password), // [cite: 43]
        ]);

        return response()->json(['message' => 'User registered', 'user' => $user]); // [cite: 46]
    }

    // Login a user
    public function login(Request $request) // [cite: 48]
    {
        $user = User::where('email', $request->email)->first(); // [cite: 50]

        if (!$user || !Hash::check($request->password, $user->password)) { // [cite: 51, 52]
            return response()->json(['message' => 'Invalid credentials'], 401); // [cite: 53, 54]
        }

        return response()->json(['message' => 'Login successful', 'user' => $user]); // [cite: 56, 57]
    }
}