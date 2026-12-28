<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Hash;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Setting;
use App\Models\Password_Reset;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Socialite;

class AuthController extends Controller
{
    public function mainLogin(){
        if(!empty(Auth::user())){
            return redirect()->route('user.dashboard');
        }else{
            return redirect()->route('main.home');
        }
    }
    public function login(Request $request){
        $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'required|string',
        ]);

        // Determine whether the username is an email or phone number
        $type = identifyInputType($request->username);
        if (!in_array($type, ['email', 'phone'], true)) {
            throw ValidationException::withMessages(['username' => 'Enter a valid email address or phone number.']);
        }
        $credentials = [
            $type => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();

            return redirect()->back()->with('success', 'User Logged In successfully');
        }

        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ])->onlyInput('username');
    }
    // public function redirectToProvider($provider){
    //     return Socialite::driver($provider)->redirect();
    // }

    // public function handleProviderCallback($provider){
    //     try {
    //         $socialUser = Socialite::driver($provider)->user();

    //         $email = $socialUser->getEmail();
    //         $phone = $socialUser->getPhoneNumber() ?? null;
    //         $name = $socialUser->getName();
    //         $profilePicture = $socialUser->getAvatar();

    //         $user = User::where('email', $email)->Where('phone', $phone)->first();

    //         if ($user) {
    //             if ($user->linked_with === $provider) {
    //                 if ($profilePictureUrl) {
    //                     if ($user->profile_picture && file_exists(public_path("main/images/user/{$user->profile_picture}"))) {
    //                         unlink(public_path("main/images/user/{$user->profile_picture}"));
    //                         $extension = pathinfo(parse_url($profilePictureUrl, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
    //                         $fileName = "Profile_Pic-" . md5(microtime()) . '.' . $extension;

    //                         // Download and store the new profile picture locally
    //                         $imageData = file_get_contents($profilePictureUrl);
    //                         file_put_contents(public_path("main/images/user/{$fileName}"), $imageData);

    //                         // Update the profile picture in the database
    //                         $user->profile_picture = $fileName;
    //                         $user->save();
    //                     }
    //                     // Log the user in
    //                     Auth::login($user, true); // Remember is set to true
    //                     return redirect()->route('main.home')->with('success', 'Logged in successfully!');
    //                 }
    //             }
    //             return redirect()->route('main.home')->withErrors([
    //                 'error' => "The email or phone number is already in use.",
    //             ]);
    //         } else {
    //             $fileName = null;
    //             if ($profilePictureUrl) {
    //                 $extension = pathinfo(parse_url($profilePictureUrl, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
    //                 $fileName = "Profile_Pic-" . md5(microtime()) . '.' . $extension;

    //                 $imageData = file_get_contents($profilePictureUrl);
    //                 file_put_contents(public_path("main/images/user/{$fileName}"), $imageData);
    //             }
    //             // Register a new user
    //             $user = User::create([
    //                 'name' => $name,
    //                 'email' => $email,
    //                 'phone' => $phone,
    //                 'password' => Hash::make(generateStrongPassword()), 
    //                 'linked_with' => $provider,
    //                 'profile_picture' => $profilePicture,
    //             ]);

    //             Auth::login($user, true);
    //             return redirect()->route('main.home')->with('success', 'Logged in successfully!');
    //         }
    //     } catch (\Exception $e) {
    //         return redirect()->route('main.home')->withErrors(['error' => 'Unable to login. Please try again.']);
    //     }
    // }

    public function redirectToProvider($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

//     public function handleProviderCallback($provider)
//     {
//         try {
//             $socialUser = Socialite::driver($provider)->user();
//         } catch (\Exception $e) {
//             return back()->withErrors([
//                 'error' => 'Unable to login. Please try again.',
//             ]);
//         }

//     // ----- data from provider -----
//     $email             = $socialUser->getEmail();
//     $name              = $socialUser->getName() ?? $socialUser->getNickname();
//     $profilePictureUrl = $socialUser->getAvatar();
//     $phone             = null; // Socialite has no getPhoneNumber()

//     if (!$email) {
//         return back()->withErrors([
//             'error' => 'Login failed: provider did not return an email.',
//         ]);
//     }

//     // ----- find existing user (email only) -----
//     $user = User::where('email', $email)->first();

//     // ❗ NO USER FOUND → DO NOT CREATE, JUST SHOW ERROR
//     if (!$user) {
//         return back()->withErrors([
//             'error' => 'No account found for this email. Please sign up first, then use Google/Facebook to log in.',
//         ]);
//     }

//     // If already linked with a different provider, block it (optional)
//     if ($user->linked_with && $user->linked_with !== $provider) {
//         return back()->withErrors([
//             'error' => 'This email is already linked with another login method.',
//         ]);
//     }

//     // mark provider
//     $user->linked_with = $provider;

//     // update empty fields if you want
//     if (!$user->name && $name) {
//         $user->name = $name;
//     }
//     if (!$user->phone && $phone) {
//         $user->phone = $phone;
//     }

//     // ----- sync profile picture (optional) -----
//     if ($profilePictureUrl) {
//         // delete old picture if exists
//         if ($user->profile_picture &&
//             file_exists(public_path("main/images/user/{$user->profile_picture}"))) {

//             @unlink(public_path("main/images/user/{$user->profile_picture}"));
//         }

//         $extension = pathinfo(
//             parse_url($profilePictureUrl, PHP_URL_PATH),
//             PATHINFO_EXTENSION
//         ) ?: 'jpg';

//         $fileName  = 'Profile_Pic-' . md5(microtime()) . '.' . $extension;

//         $imageData = file_get_contents($profilePictureUrl);
//         file_put_contents(public_path("main/images/user/{$fileName}"), $imageData);

//         $user->profile_picture = $fileName;
//     }
//     // -------------------------------------------

//     $user->save();

//     Auth::login($user, true);

//     return redirect()->route('main.home')
//         ->with('success', 'Logged in successfully!');
// }
 public function handleProviderCallback($provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->stateless()->user();
            // If you don't need stateless(), you can remove it.
        } catch (\Exception $e) {
            return back()->withErrors([
                'error' => 'Unable to login. Please try again.',
            ]);
        }

        $email = $socialUser->getEmail();
        $name = $socialUser->getName() ?? $socialUser->getNickname() ?? 'User';
        $profilePictureUrl = $socialUser->getAvatar();

        if (!$email) {
            return back()->withErrors([
                'error' => 'Login failed: provider did not return an email.',
            ]);
        }

        // ✅ Find by email first (most important)
        $user = User::where('email', $email)->first();

        // ✅ Create user if not found
        if (!$user) {
            $user = new User();
            $user->name = $name;
            $user->email = $email;
            $user->password = Hash::make(Str::random(32)); // random password
            // optional: mark verified since Google verified email
            $user->email_verified_at = now();
        }

        // ✅ If user exists but already linked to another provider, you can block or allow.
        // I recommend allowing, but keep a warning if you want.
        if ($user->linked_with && $user->linked_with !== $provider) {
            // Allow login anyway (better UX) OR block (your choice)
            // If you want to block, uncomment:
            /*
            return back()->withErrors([
                'error' => 'This email is already linked with another login method.',
            ]);
            */
        }

        // Save provider
        $user->linked_with = $provider;

        // ✅ Download + save avatar (optional)
        if ($profilePictureUrl) {
            // delete old picture if exists
            if ($user->profile_picture && file_exists(public_path("main/images/user/{$user->profile_picture}"))) {
                @unlink(public_path("main/images/user/{$user->profile_picture}"));
            }

            $extension = pathinfo(parse_url($profilePictureUrl, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
            $fileName = 'Profile_Pic-' . md5(microtime()) . '.' . $extension;

            try {
                $imageData = file_get_contents($profilePictureUrl);
                if ($imageData) {
                    file_put_contents(public_path("main/images/user/{$fileName}"), $imageData);
                    $user->profile_picture = $fileName;
                }
            } catch (\Exception $e) {
                // ignore avatar failure
            }
        }

        $user->save();

        Auth::login($user, true);

        return redirect()->route('main.home')->with('success', 'Logged in successfully!');
    }



    public function register(Request $request){
        $request->validate([
            'name' => 'required',
            'username' => 'required|string|max:255|unique:users,phone|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            // 'role' => 'required',
        ]);
        $type = identifyInputType($request->username);
        if (!in_array($type, ['email', 'phone'], true)) {
            throw ValidationException::withMessages(['username' => 'Enter a valid email address or phone number.']);
        }
        if($type == 'phone'){
            $user  = new User();
            $user->name = $request->name;
            $user->phone = $request->username;
            $user->password = Hash::make($request->password);
            // $user->role = $request->role;
            $user->save();
            Auth::attempt(['phone' => $request->username, 'password' => $request->password]);
        }elseif ($type == 'email') {
            $user  = new User();
            $user->name = $request->name;
            $user->email = $request->username;
            $user->password = Hash::make($request->password);
            // $user->role = $request->role;
            $user->save();
            // sendMail($request->name,$request->username,"Welcome to ".config('app.name'),"<center> Hello, you have became a precious member of the ".config('app.name').". We warmly welcome you.</center>");
            Auth::login($user);
        }
        return redirect()->back()->with('success','User Registered successfully!');
    }
    public function admin(){
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('auth.admin-login');
        }
    }
    public function adminLogin(){
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        } else {
            return view('admin.login');
        }
    }
    public function verifyAdmin(Request $request){
        $request->validate([
            'email' => 'required | email',
            'password' => 'required',
        ]);
        
        $credentials = $request->only('email', 'password');
        if (Auth::guard('admin')->attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
    public function forgotPassword(Request $request){
        return view('auth.forgot');
    }
    public function sendForgotPassword(Request $request){
        $request->validate([
            'username' => 'required',
        ]);
        $settings = Setting::first();
        $user = User::where('email',$request->username)->orwhere('phone',$request->username)->first();
        if(!empty($user)){
            $token = Str::random(64);
            // Store the reset token
            DB::table('password_resets')->insert([
                'email' => $request->username,
                'token' => $token,
                'created_at' => now(),
            ]);
            if(!empty($user->email)){
                // Send the reset link via email
                $resetLink = route('auth.reset-password', $token);
                // sendMail($user->name,$user->email,"Password Reset | ".config('app.name'),"<center> We received a request to reset the password for your account. If you initiated this request, please click the button below to reset your password:<br><a class='btn btn-block' style='width:100%; padding:8px; background:#1d3a8c; color:white; border-radius:25px;'>Reset Password</a><br>If the button above doesn't work, you can copy and paste the following link into your browser:<br><br>".$resetLink."<br><br>This link will expire in 24 hours for security purposes. If you didn't request a password reset, please ignore this email. Your account is secure.<br>If you need further assistance, feel free to contact us at:<br>".$settings->support_email."</center>");
                sendMail($user->name,$user->email,"Password Reset | ".config('app.name'),"<center> We received a request to reset the password for your account. If you initiated this request, please click the button below to reset your password:<br><br><a href='".$resetLink."' style='width:100%; padding:8px; background:#1d3a8c; color:white; border-radius:25px; text-decoration:none'>Reset Password</a><br><br>This link will expire in 24 hours for security purposes. If you didn't request a password reset, please ignore this email. Your account is secure.<br>If you need further assistance, feel free to contact us at:<br>".$settings->support_email."</center>");
                return redirect()->back()->with('success', 'Reset link sent to your email.');
            }else{
                return redirect()->back()->with('error', 'Working on the issue.');
            }
        }else{
            return redirect()->back()->with('error', 'Requested username not found!');
        }
    }
    // public function resetPassword (Request $request){
    //     $reset_request = Password_Reset::where('token',$request->token)->first();
    //     if(!empty($reset_request)){
    //         if (Carbon::parse($reset_request->created_at)->addHours(24)->isPast()) {
    //             return redirect()->route('main.home')->with('error',"Oops! Reset link has expired. Please request password reset Again.");
    //         }else{
    //             $token = $reset_request->token;
    //             return view('auth.recover-password',compact('token'));
    //         }
    //     }else{
    //         return redirect()->back()->with('error','Oops! Invalid Link.');
    //     }
    // }
    // public function recoverPassword(Request $request){
    //     $request->validate([
    //         'token' => 'required',
    //         'password' => 'required | confirmed'
    //     ]);
    //     $reset_request = Password_Reset::where('token',$request->token)->first();
    //     if(!empty($reset_request)){
    //         if (Carbon::parse($reset_request->created_at)->addHours(24)->isPast()) {
    //             return redirect()->route('main.home')->with('error',"Oops! Reset link has expired. Please request password reset Again.");
    //         }else{
    //             $user = User::where('email',$reset_request->email)->orWhere('phone',$reset_request->email)->first();
    //             $user->password = Hash::make($request->password);
    //             $user->update();
    //             $reset_request->delete();
    //             return redirect()->back()->with('success','Password changed successfully.');
    //         }
    //     }else{
    //         return redirect()->route('main.home')->with('error','Oops! Invalid Link.');
    //     }
    // }
    public function resetPassword(Request $request)
    {
        $reset_request = Password_Reset::where('token', $request->token)->first();
        if (!$reset_request) {
            return redirect()->route('auth.forgot-password')
                ->with('error', 'Oops! Invalid link. Please request password reset again.');
        }
        if (Carbon::parse($reset_request->created_at)->addHours(24)->isPast()) {
            return redirect()->route('auth.forgot-password')
                ->with('error', 'Oops! Reset link has expired. Please request password reset again.');
        }
        $token = $reset_request->token;
        return view('auth.recover-password', compact('token'));
    }
    public function recoverPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'password' => 'required|confirmed',
        ]);
        $reset_request = Password_Reset::where('token', $request->token)->first();
        if (!$reset_request) {
            return redirect()->route('auth.forgot-password')
                ->with('error', 'Oops! Invalid or expired link. Please request password reset again.');
        }
        if (Carbon::parse($reset_request->created_at)->addHours(24)->isPast()) {
            return redirect()->route('auth.forgot-password')
                ->with('error', 'Oops! Reset link has expired. Please request password reset again.');
        }
        $user = User::where('email', $reset_request->email)
                    ->orWhere('phone', $reset_request->email)
                    ->first();
        if (!$user) {
            return redirect()->route('auth.forgot-password')
                ->with('error', 'User not found.');
        }
        $user->password = Hash::make($request->password);
        $user->save();
        Password_Reset::where('token', $request->token)->delete();
        return redirect()->route('main.home')
            ->with('success', 'Password changed successfully.');
    }
    public function Adminlogout(Request $request){
        $locale = app()->getLocale();
        Auth::guard('admin')->logout();
        $request->session()->invalidate();

        $request->session()->regenerateToken();
        $request->session()->put('locale', $locale);

        return redirect()->route('auth.admin-login')->with('success', 'You have been logged out successfully.');
    }


}
