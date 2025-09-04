<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Allocation;
use Session;
use DB;

class AllocationController extends AdminController
{
    public function __construct()
    {
        $this->platform = 'allocation';
        $this->menu = 'setting';
        parent::__construct();
    }

    public function index(Request $request)
    {
        Session::put('menu', $this->menu);
        $this->view_datas['allocation'] = Allocation::select()->get();
        return parent::index($request);
    }

    public function create(Request $request)
    {
        return view("admin.allocation.create");
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:100',
            'description' => 'required',
        ];
    
        // Validate the request
        $validatedData = $request->validate($rules);

        $postData = [
            'allocation_name' => $request->name,
            'description' => $request->description,
        ];

        Allocation::create($postData);

        return redirect()->route('admin.allocation.index')->with('success', ['Allocation has been added']);
    }

    public function edit($id)
    {
        $this->view_datas['allocate_data'] = Allocation::find($id);
        return view("admin.allocation.edit", ['datas'=>$this->view_datas]);
    }

    public function update(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:100',
            'description' => 'required',
        ];
    
        // Validate the request
        $validatedData = $request->validate($rules);

        Allocation::where('id', $request->id)->update([
            'allocation_name' => $request->name,
            'description'     => $request->description,
        ]);

        return redirect()->route('admin.allocation.index')->with('success', ['Allocation has been updated']);
    }

    public function delete($id)
    {
        Allocation::where('id', $id)->delete();
        return redirect()->route('admin.allocation.index')->with('success', ['Allocation has been deleted']);
    }
}
