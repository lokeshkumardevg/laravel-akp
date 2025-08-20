<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;
use App\Models\User;
use Hash;
use Illuminate\View\View;
use Illuminate\Support\Facades\Crypt;
use Mail;
class AuthController extends Controller
{
    //


    public function Register(Request $request){
        if ($request->isMethod('get')) {
            return view('auth.register');
        }
        else if ($request->isMethod('post')) {
            // dd($request);
            // if ($request->has('redirect_uri')) {
            // // Redirect to the specified URI
            //     return redirect($request->input('redirect_uri'));
            // }
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
        ]);
        $user = User::where('email',$request->email)->first();
        if($user){
            return redirect('/login')->with('message','User Already Exist');
        }
        if($request->input('user_id')){
            $user = User::find($request->input('user_id'));
        }else{
            $user = new User();
        }
        $user->status=1;
        $user->email = $request->email;
        $user->name = $request->name;
        $user->user_type = 'admin';
        $user->phone = $request->phone;
        if($request->input('password')){
            $user->password = Hash::make($request->password);
        }
        $user->save();
        if ($request->has('redirect_uri')) {
            Auth::login($user);
            // Redirect to the specified URI
            return redirect($request->input('redirect_uri'));
        }
        return redirect('/login')->with('message','User Registered Successfully');
        }
    }

    public function login(Request $request){
            
        if ($request->isMethod('get')) {
            return view('auth.login');
        }
        else if ($request->isMethod('post')) {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
        // echo Hash::make('123456'); die;
        $credentials = $request->only('email', 'password');
   
        if (Auth::attempt($credentials)) {

            $user = Auth::user();
            $userType = $user->user_type;
        
            if ($userType == 1) {
                return redirect('admin/dashboard')->withSuccess('You have successfully logged in as an admin.');
            } else{
                return redirect('dashboard')->withSuccess('You have successfully logged in.');
                // Handle other user types or provide a default redirection here
            }
            // return redirect()->intended('dashboard')
            //             ->withSuccess('You have Successfully loggedin');
        }

        return redirect("/login")->withError('Oops! You have entered invalid credentials');
        }
    }

    public function changePassword(Request $request){
        if ($request->isMethod('get')) {
            return view('users.change_password');
        }
        else if ($request->isMethod('post')) {
        $request->validate([
            'password' => 'required',
            'cpassword' => 'required'
        ]);

        $user = User::find(Auth::user()->id);
        $user->password = Hash::make($request->password);
        $user->save();
        return redirect('change-password')->with('message','Password changed Successfully');
        }
        
       
    }
    
    public function resetPassword(Request $request,$token){
        $userId = Crypt::decrypt($token);
        $user = User::find($userId);
        if(!$user){
            return redirect('forgot-password')->with('error','Invalid Link');
        }
        if ($request->isMethod('get')) {
            $data['token'] = $token;
            return view('auth.reset_password',$data);
        }
        else if ($request->isMethod('post')) {
        $request->validate([
            'password' => 'required',
            'cpassword' => 'required'
        ]);
        // $userId = Crypt::decrypt($token);
        // $user = User::find($userId);
        $user->password = Hash::make($request->password);
        $user->save();
        return redirect('login')->with('message','Password changed Successfully');
        }
        
       
    }
    
    public function forgotPassword(Request $request){
        if ($request->isMethod('get')) {
            return view('auth.forgot_password');
        }
        else if ($request->isMethod('post')) {
            $user = User::where('email', $request->email)->first();

            if ($user) {
                $token = Crypt::encrypt($user->id);
                $data['resetUrl'] = url('reset-password/' . $token);
                $data['user'] = $user;
                // Load the email content from the Blade view
                // $emailContent = view('email.forgot_password', compact('data'))->render();
            // echo $emailContent; die;
                // Send email
                Mail::send(['html'=> 'email.forgot_password'],$data, function ($message) use ($user) {
                    $message->to($user->email)
                            ->subject('Reset Your Password');
                });
                echo 'sent'; die;
                // Send the reset link with the encrypted token
                // (You can use the $token in the reset password link URL)
            }
            return redirect('login')->with('message','Password changed Successfully');
        }
    }
    
    
    public function logout(){

        if(Auth::user()){
            Auth::logout();
            return redirect("/login")->withMessage('Logged out Successfully');
        }
        return redirect("/login")->withError('Please login first!');
    }



    // Admin Area Start

    public function adminLogin(Request $request){
        if ($request->isMethod('get')) {
           
            return view('admin.auth.login');
        }
        else if ($request->isMethod('post')) {
            
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
         
        // echo Hash::make('123456'); die;
        $credentials = $request->only('email', 'password');
     

        if (Auth::attempt($credentials)) {

            $user = Auth::user();
            $userType = $user->user_type;
        
            if ($userType == 1) {
                return redirect('admin/dashboard')->withSuccess('You have successfully logged in as an admin.');
            } else{
                // echo "yha"; die;
                return redirect('dashboard')->withSuccess('You have successfully logged in.');
                // Handle other user types or provide a default redirection here
            }
            // return redirect()->intended('dashboard')
            //             ->withSuccess('You have Successfully loggedin');
        }

            return redirect("/admin/login")->withError('Oops! You have entered invalid credentials');
        }
    }

    public function adminChangePassword(Request $request){
        if ($request->isMethod('get')) {
            return view('admin.auth.change_password');
        }
        else if ($request->isMethod('post')) {
        $request->validate([
            'password' => 'required',
            'cpassword' => 'required'
        ]);

        $user = User::find(Auth::user()->id);
        $user->password = Hash::make($request->password);
        $user->save();
        return redirect('/admin/change-password')->with('message','Password changed Successfully');
        }
        
       
    }

    public function adminLogout(){

        if(Auth::user()){
            Auth::logout();
            return redirect("/admin/login")->withMessage('Logged out Successfully');
        }
        return redirect("/admin/login")->withError('Please login first!');
    }
}
 
