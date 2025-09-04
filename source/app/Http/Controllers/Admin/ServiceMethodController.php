<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\ServiceMethodRequests;
use Illuminate\Http\Request;
use App\Models\Services;
use App\Models\ServiceMethod;
use App\Models\ServiceMethodUnit;
use App\Models\ServiceMethodUnitRate;

use Session;
use Auth;
use Hash;

class ServiceMethodController extends AdminController
{
    public function __construct()
    {
        $this->platform = 'service-method';
        $this->menu = 'setting';
        parent::__construct();
    }

    public function index(Request $request)
    {
        $service_id = !empty($request->service_id) ? $request->service_id : 0;
        $this->view_datas['methods'] = ServiceMethod::select('id','service_id', 'method_title', 'status')->where([['service_id', '=', $service_id],['is_deleted', '=', 0]])->get();
        $this->view_datas['service'] = Services::findOrFail($service_id);
        Session::put('service_id', $service_id);
        return parent::index($request);
    }

    public function postCreate(ServiceMethodRequests $request)
    {
        $params = $request->only('service_id', 'method_title', 'status');

        $params['created_by'] = $this->admin->id;
        $params['updated_by'] = $this->admin->id;

        $model = new ServiceMethod($params);
        if ($model->save()) {
            die(json_encode(['success'=>1]));
        } else {
            die(json_encode(['fail'=>1]));
        }
    }

    public function showEditForm(Request $request, $id)
    {
        $this->view_datas['model'] = Services::findOrFail($id);
        return parent::showEditForm($request, $id);
    }

    public function postEdit(Request $request)
    {
        $validated = $request->validate([
            'method_title' => 'required|max:50',
        ]);
        $params = $request->only('service_id', 'method_title', 'status');
        $method_id = $request->get('method_id');

        $model = ServiceMethod::findOrFail($method_id);
        $model->fill($params);

        if ($model->save()) {
            die(json_encode(['success'=>1]));
        } else {
            die(json_encode(['fail'=>1]));
        }
    }

    public function getDelete(Request $request)
    {
        if($request->ajax()){
            $id = !empty($request->id) ? $request->id : 0;
            $model = ServiceMethod::findOrFail($id);
            if ($model->delete()) {
                die(json_encode(['success'=>1]));
            } else {
                die(json_encode(['fail'=>1]));
            }
        } else {
            die(json_encode(['fail'=>1]));
        }

    }

    // -----------------------------------------------------------------------------------------
    // Rate of Methods
    // -----------------------------------------------------------------------------------------

    public function getEditRate($id)
    {
        $service = ServiceMethod::select('service_id')->where([['id', '=', $id]])->get();
        $this->view_datas['service'] = Services::findOrFail($service[0]['service_id']);
        $this->view_datas['method'] = ServiceMethod::findOrFail($id);
        return view("admin.{$this->platform}.rate", ['datas'=>$this->view_datas]);
    }

    public function postEditRate(Request $request)
    {
        $params = $request->all();
        $method_id = $params['id'];
        $method = ServiceMethod::findOrFail($method_id);
        $method->fill($params);

        if ($method->save()) {
            $service_id = $params['service_id'];
            $this->view_datas['methods'] = ServiceMethod::select('id','service_id', 'method_title', 'status')->where([['service_id', '=', $service_id],['is_deleted', '=', 0]])->get();
            $this->view_datas['service'] = Services::findOrFail($service_id);
            return parent::index($request);
        }
    }


    // -----------------------------------------------------------------------------------------
    // Unit Pricing Methods
    // -----------------------------------------------------------------------------------------

    public function getUnit(Request $request)
    {
        $service_id = Session::get('service_id');
        $method_id = !empty($request->id) ? $request->id : 0;
        $this->view_datas['service'] = Services::findOrFail($service_id);
        $this->view_datas['method'] = ServiceMethod::findOrFail($method_id);
        $this->view_datas['units'] = ServiceMethodUnit::select('id', 'services_id', 'methods_id', 'units_title', 'base_price', 'times', 'maxlimit', 'status', 'half_section')->where([['services_id', '=', $service_id],['methods_id', '=', $method_id]])->get();
        $this->view_datas['rates'] = ServiceMethodUnitRate::select('id', 'units_id', 'units', 'rules', 'rates')->get();

        Session::put('menu', $this->menu);
        return view("admin.{$this->platform}.unit", ['datas'=>$this->view_datas]);
    }

    // show unit form
    public function showCreateForm(Request $request)
    {
        $service_id = Session::get('service_id');
        $this->view_datas['service'] = Services::findOrFail($service_id);
        $this->view_datas['method'] = ServiceMethod::findOrFail($request->id);
        $this->view_datas['lastrecord'] = ServiceMethodUnit::max('id') + 1;
        return parent::showCreateForm($request);
    }

    // create a unit
    public function postUnitCreate(Request $request)
    {
        $method_id =  $request->get('methods_id');
        $params = $request->all();

        // create service
        $unit = new ServiceMethodUnit($params);
        if($unit->save()){
            return redirect()->route("admin.service-method.unit", ['id' => $method_id]);
        } else {
            die(json_encode(['fail' => 1]));
        }
    }

    // update unit
    public function postUnitEdit(Request $request)
    {
        $unit_id = $request->get('unit_id');
        $params = $request->only('units_title', 'base_price', 'times', 'maxlimit', 'status', 'half_section');
        $unit = ServiceMethodUnit::findOrFail($unit_id);

        // update
        $unit->fill($params);
        if($unit->save()){
            die(json_encode(['success' => 1]));
        } else {
            die(json_encode(['fail' => 1]));
        }
    }

    // delete unit
    public function getUnitDelete(Request $request)
    {
        $id = !empty($request->id) ? $request->id : 0;
        $method = ServiceMethodUnit::findOrFail($id);

        if ($method->delete()) {
            die(json_encode(['success' => 1]));
        } else {
            die(json_encode(['fail' => 1]));
        }
    }

    // update rate.
    public function postUnitUpdatePrice(Request $request)
    {
        $params = $request->only('units', 'rates', 'rules');
        $rate = ServiceMethodUnitRate::findOrFail($request->get('rate_id'));

        // update
        $rate->fill($params);
        if ($rate->save()) {
            die(json_encode(['success' => 1]));
        } else {
            die(json_encode(['fail' => 1]));
        }
    }

    // delete price
    public function getUnitDeletePrice(Request $request)
    {
        $id = !empty($request->id) ? $request->id : 0;
        $rate = ServiceMethodUnitRate::findOrFail($id);

        if ($rate->delete()) {
            die(json_encode(['success' => 1]));
        } else {
            die(json_encode(['fail' => 1]));
        }
    }

    // insert price
    public function postUnitInsertPrice(Request $request)
    {
        $params = $request->only('units_id', 'units', 'rules', 'rates');
        $rate = new ServiceMethodUnitRate($params);

        // save
        if($rate->save()){
            die(json_encode(['success' => 1, 'rate_id' => $rate->id]));
        } else {
            die(json_encode(['fail' => 1]));
        }
    }
}