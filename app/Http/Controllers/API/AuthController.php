<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

// class AuthController extends Controller
// {
    
//     public function signup(Request $request)
//     {
//         $validator = Validator::make($request->all(), [
//             'name'     => 'required|string|max:255',
//             'email'    => 'required|email|unique:users,email',
//             'password' => 'required|string|min:8'
//         ]);

//         if ($validator->fails()) {
//             return response()->json([
//                 'status' => false,
//                 'errors' => $validator->errors()
//             ], 422);
//         }

//         $user = User::create([
//             'name'     => $request->name,
//             'email'    => $request->email,
//             'password' => Hash::make($request->password),
//         ]);

//         return response()->json([
//             'status' => true,
//             'message' => 'User registered successfully',
//             'user' => $user
//         ], 201);
//     }

   
//     public function login(Request $request)
//     {
//         $validator = Validator::make($request->all(), [
//             'email'    => 'required|email',
//             'password' => 'required|string'
//         ]);

//         if ($validator->fails()) {
//             return response()->json([
//                 'status' => false,
//                 'errors' => $validator->errors()
//             ], 422);
//         }

//         if (!Auth::attempt($request->only('email','password'))) {
//             return response()->json([
//                 'status' => false,
//                 'message' => 'Invalid credentials'
//             ], 401);
//         }

//         $user = Auth::user();

//         // TOKEN CREATE HERE
//         $token = $user->createToken('api_token')->plainTextToken;

//         return response()->json([
//             'status' => true,
//             'message' => 'Login successful',
//             'token' => $token,
//             'token_type' => 'Bearer'
//         ]);
//     }

//     // LOGOUT
//     public function logout(Request $request)
//     {
//         $request->user()->currentAccessToken()->delete();

//         return response()->json([
//             'status' => true,
//             'message' => 'Logged out successfully'
//         ]);
//     }
// }
class AuthController extends Controller
{
    //
    public function signup(Request $request){
        // validator method used to validate user input
        // $validateUser = validator()->make($request->all(), [
        //     'name' => 'required|string|max:255',
        //     'email' => 'required|string|email|max:255|unique:users',
        //     'password' => 'required|string|min:8|confirmed',
        // ]);
        $validateUser = Validator::make($request->all(),[
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);
        if($validateUser->fails()){
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validateUser->errors()->all()
            ], 401);
        }
        $user = User::create([      
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);
        return response()->json([
            'status'=>true,
            'message'=> 'User Created Successfully',
            'user' => $user,
        ],201);
    }
    public function login(Request $request){
        $validateUser = Validator::make(
            $request->all(),
            [
                // 'name' => 'required',
                'email'=> 'required|email',
                'password' => 'required|string'
            ]
            );
        if($validateUser->fails()){
            return response()->json([
                'status' => false,
                'message' => 'Validation  failed',
                'errors' => $validateUser->errors()->all()
            ], 422); //422 for validation errors
        }
        // Authentication attempt
        /**
         * Auth::attempt() method is used to authenticate a user using the given credentials.
         * Auth::attempt() automatically :
         * Finds the user by the given email.
         * Verifies the given password against the hashed password stored in the database.
         * If authentication is successful, it logs in the user for the current session.
         * If authentication fails, it returns false.
         */

        if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){
            $user = Auth::user();
            $token = $user->createToken("auth_token")->plainTextToken;
            return response()->json([
                'status' => true,
                'message' => 'User Logged In Successfully',
                'access_token' => $token,
                "user" => $user,
                'token_type' => 'bearer',
            ], 200);
        }else{
        return response()->json([
            'status'=> false,
            'message'=> 'Invalid credentials'
        ],401);
    }
    }
    public function logout(Request $request){
        $user = $request->user();
        $user->tokens()->delete();
        return response()->json([
            'status' => true,
            'user' => $user,
            'message' => 'User logged out successfully'
        ], 200);
    }
}
