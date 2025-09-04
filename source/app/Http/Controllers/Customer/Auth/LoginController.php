<?php

namespace App\Http\Controllers\Customer\Auth;

use App\Http\Controllers\Customer\CustomerController;
use Session;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends CustomerController
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    //Custom guard for user
    /*public function guard()
    {
        return Auth::guard('users');
    }*/

    public function showLoginForm()
    {
		
        Session::put('menu', 'login');
        return view('customer.auth.login');
    }

    public function logout(/*Request $request*/)
    {
        $this->guard('users')->logout();

        return redirect('/login');
    }
	
	public function loginCleaner(Request $request){
		//echo "logcleaner";
		///die("here");
    $this->validate($request, [
        'email' => 'required|email',
        'password' => 'required',
        ]);
    if (\Auth::attempt([
        'email' => $request->email,
        'password' => $request->password])
    ){
        return redirect('/');
    }
    //return redirect('/login')->with('error', 'Invalid Email address or Password');
}

}



