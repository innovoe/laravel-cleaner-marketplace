<?php


namespace App\Http\Controllers\Customer\Auth;

use Illuminate\Foundation\Auth\User as Authenticatable;

use \App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Socialite;
use Exception;

use Auth;

class FacebookController extends Controller
{


    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }


    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function handleFacebookCallback()
    {
        try {
            $user = Socialite::driver('facebook')->user();
            //print_r($user);
			//die("here");
			$create['name'] = $user->getName();
            $create['email'] = $user->getEmail();
            $create['facebook_id'] = $user->getId();
			
			
			
            $userModel = new User;
            $createdUser = $userModel->addNew($create);
            Auth::loginUsingId($createdUser->id);


            return redirect()->route('/');


        } catch (Exception $e) {
			//print_r($e->getMessage());
			//die('ss');
            return redirect('/');


        }
    }
}