<?php
/**
 * Created by PhpStorm.
 * User: Home
 * Date: 2018.09.28
 * Time: PM 7:41
 */

namespace App\Http\Controllers\Admin;

use Session;
use DB;
use Barryvdh\DomPDF\PDF;

class PDFController extends AdminController {

    // generate PDF for invoice
    public function generatePDF() {

        $data = ['content' => 'Welcome to HDTuto.com'];
        $pdf = PDF::loadView('pdf', $data);
        return $pdf->download('invoice.pdf');
    }

}