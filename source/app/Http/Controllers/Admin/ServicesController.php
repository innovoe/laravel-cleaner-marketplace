<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\ServiceRequests;
use Illuminate\Http\Request;
use App\Models\Services;
use App\Models\Area;
use Session;
use Auth;
use Hash;

class ServicesController extends AdminController
{

    public function __construct()
    {
        $this->platform = 'services';
        $this->menu = 'setting';
        parent::__construct();
    }

    public function index(Request $request, $areaId = "")
    {
        if (empty($areaId) || $areaId == 'all') {
            $this->view_datas['services'] = Services::with('area')->select('id', 'title', 'color', 'status', 'aid')->where([['is_deleted', '=', 0]])->get();
        } else {
            $this->view_datas['services'] = Services::with('area')->select('id', 'title', 'color', 'status', 'aid')->where([
                ['is_deleted', '=', 0],
                ['aid', '=', $areaId]
            ])->get();
        }
        $this->view_datas['areaId'] = $areaId;
        $this->view_datas['area']   = Area::pluck('area_name', 'aid');

        return parent::index($request);
    }

    public function showEditForm(Request $request, $id)
    {
        $this->view_datas['model'] = Services::findOrFail($id);
        $this->view_datas['area']  = Area::pluck('area_name', 'aid');
        return parent::showEditForm($request, $id);
    }

    public function showCreateForm(Request $request)
    {
        $this->view_datas['area']  = Area::pluck('area_name', 'aid');
        return parent::showCreateForm($request);
    }

    public function postCreate(ServiceRequests $request)
    {
        
        $params = $request->only('title', 'description', 'color', 'status', 'image', 'aid');

        $params['created_by'] = $this->admin->id;
        $params['updated_by'] = $this->admin->id;

        if (isset($params['status'])) {
            $params['status'] = Services::STATUS_ENABLE;
        } else {
            $params['status'] = Services::STATUS_DISABLE;
        }

        $file=$request->file('image');
        if ($file) {
            $insert_pk = Services::orderBy('id', 'desc')->firstOrFail()->id + 1;
            $file->move(base_path(). '/..'.Services::SERVICE_IMG_PATH, $insert_pk.'.'.$file->getClientOriginalExtension());
            $params['image'] = $insert_pk.'.'.$file->getClientOriginalExtension();
        }

        $model = new Services($params);

        if ($model->save()) {
            $request->session()->flash('success', '');
            return redirect()->route("admin.services.index");
        }
        return redirect('/admin/create')->withErrors($validateResult)->withInput($request->all());
    }

    public function postEdit(ServiceRequests $request, $id)
    {
        $params = $request->only('title', 'description', 'color', 'status', 'image', 'aid');

        $params['updated_by'] = $this->admin->id;

        if (isset($params['status'])) {
            $params['status'] = Services::STATUS_ENABLE;
        } else {
            $params['status'] = Services::STATUS_DISABLE;
        }

        $file=$request->file('image');
        if ($file) {
            $file->move(base_path(). '/..'.Services::SERVICE_IMG_PATH, $id.'.'.$file->getClientOriginalExtension());
            $params['image'] = $id.'.'.$file->getClientOriginalExtension();
        }

        $model = Services::findOrFail($id);
        $model->fill($params);

        if ($model->save()) {
            $request->session()->flash('success', '');
            return redirect()->route("admin.services.index");
        }
        return redirect('/admin/create')->withErrors($validateResult)->withInput($request->all());
    }

    public function getDelete(Request $request)
    {
        if ($request->ajax()) {
            $id = !empty($request->id) ? $request->id : 0;
            $model = Services::findOrFail($id);
            if ($model->delete()) {
                die(json_encode(['success'=>1]));
            } else {
                die(json_encode(['fail'=>1]));
            }
        } else {
            die(json_encode(['fail'=>1]));
        }
    }
}
