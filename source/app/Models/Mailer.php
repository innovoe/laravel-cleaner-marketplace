<?php
/**
 * Created by PhpStorm.
 * User: Home
 * Date: 2018.09.29
 * Time: PM 11:02
 */

namespace App\Models;

use App\Models\Setting;

class Mailer extends BaseModel{

    // send Invoice
    public static function sendInvoice($to, $message)
    {
        Mailer::sendEmail($to, $message,  "Invoice for booking from Kellbell");
    }

    // send confirm request
    public static function sendRequestPay($to, $message)
    {
        Mailer::sendEmail($to, $message,  "Request for payment from Kellbell");
    }
    
    public static function sendEmail($to, $message, $subject)
    {
        // from 
        $setting = Setting::findById(1);
        $from = $setting->senderEmail;
        
        // header
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type: text/html; charset=iso-8859-1" . "\r\n";
        $headers .= 'From: ' . $from . "\r\n" . 'Reply-To: ' . $from . "\r\n" . 'X-Mailer: PHP/' . phpversion();
        
        // send
        mail ($to, $subject, $message, $headers);
    }
     
}