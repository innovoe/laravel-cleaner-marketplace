<?php

namespace App\Http\Controllers\Customer\Auth;

use App\Http\Controllers\Customer\CustomerController;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;




class ResetPasswordController extends CustomerController
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
		//$this->middleware('guest');
        $this->middleware('web');
    }
	
	 public function store(Request $request)
    {
      // dd($request->all());
		//print_r($request);
       // $request->validate([
            //'current_password' => ['required', new MatchOldPassword],
           // 'current_password' => ['required'],
			//'new_password' => ['required'],
           // 'new_confirm_password' => ['same:new_password'],
      //  ]);

      $request->validate([
              'password_main' => 'required',
              'new_password' => 'required|different:password_main',
              'new_confirm_pass' => 'required|same:new_password'
          ], [
              'new_password.different' => 'New password must be different from old password.',
              'new_confirm_pass.same' => 'Confirm password must match the new password.'
          ]);

          // Check if the old password matches the user's current password
          if (!Hash::check($request->password_main, auth()->user()->password)) {
              return response()->json(['success' => 0, 'error' => 'Old password is incorrect.']);
          }
   
        User::find(auth()->user()->id)->update(['password'=> Hash::make($request->new_password)]);
		
		 die(json_encode(['success' => 1]));	
       // dd('Password change successfully.');
    }
}
