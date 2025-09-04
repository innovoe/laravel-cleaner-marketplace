<?php
/**
 * Created by PhpStorm.
 * User: pmm
 * Date: 8/22/2018
 * Time: 10:04 AM
 */

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Customer\CustomerController;
use Session;

class AboutUsController extends CustomerController
{
    protected $platform = 'customer';


    public function index()
    {
        Session::put('menu', 'home');
        return view("{$this->platform}.about.index", []);
    }

}