<?php
namespace App\Models;

use DB;

class Schedule extends BaseModel
{
    protected $table = 'week_days_available';
    public $timestamps = false;
    public $primaryKey = 'id';
    protected $fillable = ['provider_id', 'week_id', 'weekday_id', 'day_start_time', 'day_end_time', 'off_day', 'provider_schedule_type'];

    // get week days
    public static function getDays()
    {
        $week_labels = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
        $days = Schedule::select('weekday_id', 'day_start_time', 'day_end_time', 'off_day')->get();

        $dIndex = 0;
        $week_days = array();
        foreach($days as $day){
            $day->label = $week_labels[$dIndex];
            array_push($week_days, $day);
            $dIndex++;
        }

        return $week_days;
    }

    // get offDates
    public static function getOffDates()
    {
        $offDates = DB::table('off_days')->select('off_date')->get();
        if(sizeof($offDates) > 0)
            return $offDates;
        return array();
    }

    // update week time schedule
    public static function updateAvailability($days)
    {
        $dayIndex = 1;
        foreach ($days as $day) {

            // start time
            $start_time = substr($day['start'], 0, sizeof($day['start'])-4);
            $start_time_st = substr($day['start'], sizeof($day['start'])-3, 2);
            if($start_time_st == 'PM'){
                $times = explode(':', $start_time);
                $time = $times[0] + 12;
                $start_time = $time .':'. $times[1];
            }

            // end time
            $end_time = substr($day['end'], 0, sizeof($day['start'])-4);
            $end_time_st = substr($day['end'], sizeof($day['start'])-3, 2);
            if($end_time_st == 'PM'){
                $times = explode(':', $end_time);
                $time = $times[0] + 12;
                $end_time = $time .':' . $times[1];
            }

            $params['day_start_time'] = $start_time . ':00';
            $params['day_end_time'] = $end_time . ':00';
            $params['off_day'] = $day['status'];

            // update
            $week_day = Schedule::findOrFail($dayIndex);
            $week_day->fill($params);
            $week_day->save();
            $dayIndex++;
        }

        return true;
    }
}