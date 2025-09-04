<?php
/**
 * Created by PhpStorm.
 * User: pmm
 * Date: 8/26/2018
 * Time: 11:33 AM
 */

namespace App\Http\Controllers\Customer;


use App\Http\Controllers\Controller;
use Session;

class FaqController extends Controller{
    protected $platform = 'customer';


    public function index()
    {
        Session::put('menu', 'faq');
        return view("{$this->platform}.faq.index", []);
    }
}