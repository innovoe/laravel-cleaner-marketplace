<?php
/**
 * Created by PhpStorm.
 * User: Home
 * Date: 2018.09.28
 * Time: PM 7:41
 */

namespace App\Http\Controllers\Admin;

use App\Models\Setting;
use Illuminate\Http\Request;
use Session;
use DB;
use Illuminate\Support\Facades\Auth;

class SettingController extends AdminController {

    public function __construct()
    {
        $this->platform = 'setting';
        $this->menu = 'setting';
        parent::__construct();
    }

    public function index(Request $request)
    {
        $setting = Setting::select()->get();
        $this->view_datas['setting'] = $setting[0];
        return parent::index($request);
    }

    public function postSave(Request $request)
    {
        // review
        $params = $request->all();
        if(isset($params['showReview'])){
            if($params['showReview'] == 'on'){
                $params['showReview'] = '1';
            } else {
                $params['showReview'] = '0';
            }
        }else{
            $params['showReview'] = '0';
        }

        // chat
        if(isset($params['chatCustomerCleaner'])){
            if($params['chatCustomerCleaner'] == 'on'){
                $params['chatCustomerCleaner'] = '1';
            } else {
                $params['chatCustomerCleaner'] = '0';
            }
        }else{
            $params['chatCustomerCleaner'] = '0';
        }

        // vat
        if(isset($params['vat_enable'])){
            if($params['vat_enable'] == 'on'){
                $params['vat_enable'] = 'Active';
            } else {
                $params['vat_enable'] = 'Inactive';
            }
        }else{
            $params['vat_enable'] = 'Inactive';
        }

        $setting = Setting::findOrFail(1);
        $setting->fill($params);
        if($setting->save()){
            return redirect()->route("admin.setting.index", ['setting' => $params]);
        }
    }

    public function getPassword(Request $request){
        $data['userDetail'] = Auth::guard('admin')->user();
        return view("admin.setting.password_management", ['datas' => $data]);
    }

    function updatePassword(Request $request){
        $userDetail = Auth::guard('admin')->user();
        $userDetail->password = bcrypt($request->password);
        $userDetail->save();

        return redirect()->back()->with('success', 'Password updated succesfully !');
        
    }
}