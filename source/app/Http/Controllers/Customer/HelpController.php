<?php
/**
 * Created by PhpStorm.
 * User: pmm
 * Date: 8/26/2018
 * Time: 11:04 AM
 */

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Session;


class HelpController extends Controller{

    protected $platform = 'customer';

    // index
    public function index()
    {
        Session::put('menu', 'help');
        return view("{$this->platform}.help.index", []);
    }

    // submit a request
    public function request()
    {
        Session::put('menu', 'help');
        return view("{$this->platform}.help.request", []);
    }

    // sub categories
    public function how()
    {
        Session::put('menu', 'help');
        return view("{$this->platform}.help.how", []);
    }

    public function account()
    {
        Session::put('menu', 'help');
        return view("{$this->platform}.help.account", []);
    }

    public function billing()
    {
        Session::put('menu', 'help');
        return view("{$this->platform}.help.billing", []);
    }

    public function feedback()
    {
        Session::put('menu', 'help');
        return view("{$this->platform}.help.feedback", []);
    }

    public function emergency()
    {
        Session::put('menu', 'help');
        return view("{$this->platform}.help.emergency", []);
    }

    public function deals()
    {
        Session::put('menu', 'help');
        return view("{$this->platform}.help.deals", []);
    }

    public function program()
    {
        Session::put('menu', 'help');
        return view("{$this->platform}.help.program", []);
    }

    public function about()
    {
        Session::put('menu', 'help');
        return view("{$this->platform}.help.about", []);
    }

    public function office()
    {
        Session::put('menu', 'help');
        return view("{$this->platform}.help.office", []);
    }
}