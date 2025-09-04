<?php
/**
 * Created by PhpStorm.
 * User: Home
 * Date: 9/7/2018
 * Time: 11:52 AM
 */

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequests;
use App\Models\ServiceMethod;
use Illuminate\Database\Console\Migrations\ResetCommand;
use Illuminate\Http\Request;
use App\Models\Services;
use App\Models\ServiceAddons;
use App\Models\ServiceAddonsItems;
use App\Models\ServiceAddonsRate;

use Session;
use Auth;
use Hash;


class ServiceAddonsController extends AdminController
{
    public $service_id;
    public $method_id;

    public function __construct()
    {
        $this->platform = 'service-addons';
        $this->menu = 'setting';
        parent::__construct();
    }

    // get addons from db with service id
    public function index(Request $request)
    {
        // request datas
        $this->service_id = Session::get('service_id');
        $this->method_id = $request->id;

        // view datas
        $this->view_datas['service'] = Services::findOrFail($this->service_id);
        $this->view_datas['method'] = ServiceMethod::findOrFail($this->method_id);
        $this->view_datas['addons'] = ServiceAddons::select('id', 'service_id', 'method_id', 'addon_service_name', 'base_price', 'maxqty', 'image', 'multipleqty', 'status', 'times')->where([['service_id', '=', $this->service_id], ['method_id', '=', $this->method_id]])->get();
        $this->view_datas['addons_rates'] = ServiceAddonsRate::select('id', 'addon_service_id', 'unit', 'rules', 'rate')->get();

        return parent::index($request);
    }

    // show form
    public function showCreateForm(Request $request)
    {
        // request datas
        $this->service_id = Session::get('service_id');
        $this->method_id = $request->id;

        // view_datas
        $this->view_datas['service'] = Services::findOrFail($this->service_id);
        $this->view_datas['method'] = ServiceMethod::findOrFail($this->method_id);
        $this->view_datas['lastrecord'] = ServiceAddons::max('id') + 1;
        return parent::showCreateForm($request);
    }

    // create a new addon service
    public function postCreate(Request $request)
    {
        $rules = [
            'image' => 'required'
        ];
        $customMessages = [
            'image.required' => 'Please upload an Extra Service Image.'
        ];
    
        // Validate the request
        $validatedData = $request->validate($rules, $customMessages);

        $this->service_id = $request->get('service_id');
        $this->method_id = $request->get('method_id');
        $params = $request->only('service_id', 'method_id', 'addon_service_name', 'base_price', 'times', 'maxqty', 'image', 'multipleqty', 'status');

        // multiple qty
        if(isset($params['multipleqty'])){
            if($params['multipleqty'] == 'on'){
                $params['multipleqty'] = 'Y';
            } else {
                $params['multipleqty'] = 'N';
            }
        } else {
            $params['multipleqty'] = 'N';
        }

        // status
        if(isset($params['status'])){
            if($params['status'] == 'on'){
                $params['status'] = 'E';
            } else {
                $params['status'] = 'D';
            }
        }else {
            $params['status'] = 'D';
        }

        // create service
        $addon_service = new ServiceAddons($params);

        if($addon_service->save()){
            return redirect()->route("admin.service-addons.index", ['id' => $this->method_id]);
        } else {
            die(json_encode(['fail' => 1]));
        }
    }

    // update addon-service
    public function postEdit(Request $request)
    {
        $addon_service_id = $request->get('addon_service_id');
        $params = $request->only('addon_service_name', 'base_price', 'times', 'maxqty', 'image', 'multipleqty', 'status');
        $addon_service = ServiceAddons::findOrFail($addon_service_id);

        // update
        $addon_service->fill($params);
        if($addon_service->save()){
            die(json_encode(['success' => 1]));
        } else {
            die(json_encode(['fail' => 1]));
        }
    }

    // delete addon-service
    public function getDelete(Request $request)
    {
        $id = !empty($request->id) ? $request->id : 0;
        $addon_service = ServiceAddons::findOrFail($id);

        if ($addon_service->delete()) {
            die(json_encode(['success' => 1]));
        } else {
            die(json_encode(['fail' => 1]));
        }
    }

    // update addon-rate.
    public function postUpdatePrice(Request $request)
    {
        $params = $request->only('unit', 'rate', 'rules');
        $rate = ServiceAddonsRate::findOrFail($request->get('rate_id'));

        // update
        $rate->fill($params);
        if ($rate->save()) {
            die(json_encode(['success' => 1]));
        } else {
            die(json_encode(['fail' => 1]));
        }
    }

    // delete price
    public function getDeletePrice(Request $request)
    {
        $id = !empty($request->id) ? $request->id : 0;
        $rate = ServiceAddonsRate::findOrFail($id);

        if ($rate->delete()) {
            die(json_encode(['success' => 1]));
        } else {
            die(json_encode(['fail' => 1]));
        }
    }

    // insert price
    public function postInsertPrice(Request $request)
    {
        $params = $request->only('addon_service_id', 'unit', 'rules', 'rate');
        $rate = new ServiceAddonsRate($params);

        // save
        if($rate->save()){
            die(json_encode(['success' => 1, 'rate_id' => $rate->id]));
        } else {
            die(json_encode(['fail' => 1]));
        }
    }
}