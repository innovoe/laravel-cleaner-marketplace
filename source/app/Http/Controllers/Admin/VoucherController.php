<?php
/**
 * Created by PhpStorm.
 * User: Home
 * Date: 2018.09.28
 * Time: PM 7:41
 */

namespace App\Http\Controllers\Admin;

use App\Models\Area;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Session;
use DB;

class VoucherController extends AdminController {

    public function __construct()
    {
        $this->platform = 'voucher';
        $this->menu = 'setting';
        parent::__construct();
    }

    public function index(Request $request)
    {
        Session::put('menu', $this->menu);
        $this->view_datas['codes'] = Voucher::select()->get();
        return parent::index($request);
    }

    // show CreateForm
    public function showCreateForm(Request $request)
    {
        Session::put('menu', $this->menu);
        return parent::showCreateForm($request);
    }

    public function showEditForm(Request $request, $id)
    {
        $this->view_datas['voucher'] = Voucher::findById($id);
        return parent::showEditForm($request, $id);
    }

    public function postUpdate(Request $request)
    {
        $params = $request->all();

        // get voucher with id
        $voucher = Voucher::findOrFail($params['id']);
        $voucher->fill($params);
        if($voucher->save()){
            return redirect()->route("admin.voucher.index");
        }else{
            die(json_encode(['error'=>1]));
        }
    }

    public function postCreate(Request $request)
    {
        $params = $request->all();

        // get voucher with id
        $voucher = new Voucher($params);
        if($voucher->save()){
            return redirect()->route("admin.voucher.index");
        }else{
            die(json_encode(['error'=>1]));
        }
    }

    public function getDelete(Request $request, $id)
    {
        // get voucher with id
        $voucher = Voucher::findOrFail($id);
        if($voucher->delete()){
            return redirect()->route("admin.voucher.index");
        }else{
            die(json_encode(['error'=>1]));
        }
    }
}