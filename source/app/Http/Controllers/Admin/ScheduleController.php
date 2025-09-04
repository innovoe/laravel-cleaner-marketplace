<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Schedule;;
use Session;
use DateTime;
use DB;

class ScheduleController extends AdminController
{
    public function __construct()
    {
        $this->platform = 'schedule';
        $this->menu = 'schedule';
        parent::__construct();
    }

    public function index(Request $request)
    {
        // get this year
        $today = new DateTime('now');
        $this->view_datas['this_year'] = $today->format('Y');

        // get off_dates
        $arrDates = array();
        $off_dates = Schedule::getOffDates();
        foreach($off_dates as $off_date)
            array_push($arrDates, $off_date->off_date);
        $this->view_datas['off_dates'] = $arrDates;
        return parent::index($request);
    }

    // update availability
    public function postUpdateAvailability(Request $request)
    {
        $days = $request->get('week');
        if(Schedule::updateAvailability($days)){
            die(json_encode(['success'=>1]));
        } else {
            die(json_encode(['fail'=>1]));
        }
    }

    // save off-dates
    public function saveOffDates(Request $request)
    {
        $params = $request->only('offDates');
        $arrDates = array();
        foreach($params['offDates'] as $offDate) {
            $dateObj = array(
                'off_date' => $offDate
            );

            array_push($arrDates, $dateObj);
        }

        // clear all rows
        DB::table('off_days')->truncate();

        // insert new off dates
        DB::table('off_days')->insert($arrDates);

        // return
        die(json_encode(['success'=>1]));
    }

}