<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use DB;
use Carbon\Carbon;
use App\Models\Setting;
use Mail;

class DuplicateBooking extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'duplicate:booking';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command is use to check duplicate booking';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $currentTime  = Carbon::now()->format('Y-m-d H:i:s');
        $previousDate = Carbon::now()->subDays(1)->format('Y-m-d H:i:s');
        $bookingData  = DB::table('bookings')->where('booked_date_time', '<=', $currentTime)->where('booked_date_time', '>=', $previousDate)->get();
        
        if(count($bookingData) > 0){
            $bookingArray = array();
            foreach ($bookingData as $booking) {
                $bookingArray[$booking->order_id]['booking_date_time'] = $booking->booking_date_time;
                $bookingArray[$booking->order_id]['staff_ids']         = $booking->staff_ids;
            }

            $unique       = array_unique($bookingArray, SORT_REGULAR);
            $diffCellUniq = array_diff_key($bookingArray, $unique);

            if (count($diffCellUniq) > 0) {
                foreach ($diffCellUniq as $key => $uniq) {
                    $this->sendEmailToAdmin($key, $uniq);                   
                }
            }
        }
    }

    public function sendEmailToAdmin($order_id, $bookingData){
        $setting   = Setting::findById(1);
        $from      = $setting->senderEmail;
        $adminData = DB::table('admins')->where('role', 'admin')->first();
        $toEmail   = $adminData->email;

        $emailData['to']   = $toEmail;
        $emailData['from'] = $from;
        $emailData['name'] = 'Kellbell Service';
        $data['order_id']  = $order_id;

        Mail::send('customer.booking.duplicate_booking_mail', $data, function($message) use ($emailData) {
            $message->to($emailData['to'])->subject($emailData['subject']);
            $message->from($emailData['from'], $emailData['name']);
        });

    }
}
