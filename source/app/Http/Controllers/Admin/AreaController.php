<?php
/**
 * Created by PhpStorm.
 * User: Home
 * Date: 2018.09.28
 * Time: PM 7:41
 */

namespace App\Http\Controllers\Admin;

use App\Models\Area;
use Illuminate\Http\Request;
use Session;
use DB;
use App\Models\Allocation;

class AreaController extends AdminController
{

    public function __construct()
    {
        $this->platform = 'area';
        $this->menu = 'setting';
        parent::__construct();
    }

    public function index(Request $request)
    {
        Session::put('menu', $this->menu);
        $this->view_datas['area']     = Area::with('allocation')->select()->get();
        $this->view_datas['allocate'] = Allocation::pluck('allocation_name', 'id');
        return parent::index($request);
    }
    public function save(Request $request)
    {
        $params     = $request->all();
        $vertex     = $params["vertices"];
        $aid        = $params["aid"];
        $name       = $params["name"];
        $allocation = $params['allocate_to'];

        $area = Area::findOrFail($aid);
        $area->vertices = $vertex;
        $area->area_name = $name;

        if ($area->save()) {
            $request->session()->flash('success', 'Area was updated now.');
            return response()->json(array("result"=>"success"));
        } else {
            $request->session()->flash('error', 'Can\'t save due to occur some errors');
        }
    }
    public function add(Request $request)
    {
        $params     = $request->all();
        $vertex     = $params["vertices"];
        $name       = $params["name"];
        $allocation = $params['allocate_to'];
        $area       = Area::create(["vertices" => $vertex, "area_name" => $name, 'allocate_id' => $allocation]);

        if ($area) {
            $request->session()->flash('success', 'Area was added now.');
            return response()->json(array("result"=>"success"));
        } else {
            $request->session()->flash('error', 'Can\'t save due to occur some errors');
        }
    }
    public function delete(Request $request)
    {
        $params = $request->all();
        $aid = $params["aid"];
        $area = Area::findOrFail($aid);

        if ($area->delete()) {
            $request->session()->flash('success', 'Area was delete now.');
            return response()->json(array("result"=>"success"));
        } else {
            $request->session()->flash('error', 'Can\'t save due to occur some errors');
        }
    }
}
