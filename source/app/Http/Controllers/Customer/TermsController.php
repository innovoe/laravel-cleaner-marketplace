<?php
/**
 * Created by PhpStorm.
 * User: pmm
 * Date: 8/22/2018
 * Time: 10:59 AM
 */

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Customer\CustomerController;
use Session;

class TermsController extends CustomerController
{
    protected $platform = 'customer';


    public function index()
    {
        Session::put('menu', 'home');
        return view("{$this->platform}.terms.index", []);
    }
}