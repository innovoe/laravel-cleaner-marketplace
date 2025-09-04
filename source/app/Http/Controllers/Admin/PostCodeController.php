<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Session;
use DB;
use App\Models\Postcode;

class PostCodeController extends AdminController
{
    public function __construct()
    {
        $this->platform = 'postcode';
        $this->menu = 'setting';
        parent::__construct();
    }

    public function index(Request $request)
    {
        Session::put('menu', $this->menu);
        return parent::index($request);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'import_file' => 'required|mimes:csv,txt',
        ]);
        
        $fileUploadName = $request->import_file;
        $destination    = storage_path('app' . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'tmp_import_file'. DIRECTORY_SEPARATOR);
        if (!\File::exists($destination)) {
            \File::makeDirectory($destination, $mode = 0777, true, true);
        }
        $fileName = $fileUploadName->getClientOriginalName();
        $fileUploadName->move($destination, $fileName);

        $file_path     = $destination.$fileName;
        $postcode_data = \Excel::toArray("", $file_path);

        $filter_data     = $postcode_data[0];
        $postcode_header = array_map('trim', $filter_data[0]);
        array_shift($filter_data);

        $import_data = array_map(function ($item) use ($postcode_header) {
            return array_combine($postcode_header, $item);
        }, $filter_data);

        foreach ($import_data as $key => $data) {
            $errors = [];

            // Validate post_code
            if (!isset($data['pcd'])) {
                $errors[] = "psd is missing or empty.";
            }
            if (!isset($data['pcd2'])) {
                $errors[] = "pcd2 is missing or empty.";
            }
            if (!isset($data['pcds'])) {
                $errors[] = "pcds is missing or empty.";
            }
        
            if (!isset($data['lat'])) {
                $errors[] = "Latitude is missing or invalid.";
            }
            
            if (!isset($data['long'])) {
                $errors[] = "Longitude is missing or invalid.";
            }
            
            if (!empty($errors)) {
                return redirect()->back()->withErrors($errors);
            }
        
            $save_data = [
                'post_code'  => $data['pcd'],
                'post_code2' => $data['pcd2'],
                'post_codes' => $data['pcds'],
                'latitude'   => $data['lat'],
                'longitude'  => $data['long'],
            ];
        
            Postcode::create($save_data);
        }
        // foreach ($import_data as $key => $data) {
        //     $save_data               = [];
        //     $save_data['post_code']  = $data['pcd'];
        //     $save_data['post_code2'] = $data['pcd2'];
        //     $save_data['post_codes'] = $data['pcds'];
        //     $save_data['latitude']   = $data['lat'];
        //     $save_data['longitude']  = $data['long'];

        //     Postcode::create($save_data);
        // }
        unlink($file_path);
        
        return redirect()->back()->with(['success' => 'Data imported successfully !']);
    }

    public function delete()
    {
        Postcode::truncate();
        return redirect()->back()->with(['success' => 'Data deleted successfully !']);
    }
}
