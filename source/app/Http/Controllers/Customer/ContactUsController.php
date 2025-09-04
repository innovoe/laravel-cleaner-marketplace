<?php
/**
 * Created by PhpStorm.
 * User: kbin
 * Date: 8/21/2018
 * Time: 8:36 PM
 */

namespace App\Http\Controllers\Customer;

include('MailChimp.php');
// Then call/use the class
use \DrewM\MailChimp\MailChimp;

use App\Models\Setting;
use Session;
use Symfony\Component\HttpFoundation\Request;
use Mail;

class ContactUsController extends CustomerController
{
    protected $platform = 'customer';


    public function index()
    {
        Session::put('menu', 'home');
        return view("{$this->platform}.contact.index", []);
    }

    // send email with message
    public function postSendMessage(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'subject' => 'required|string',
            'message' => 'required',
        ];
    
        // Validate the request
        $validatedData = $request->validate($rules);

        $params = $request->all();

        // email address of support team
        $setting = Setting::findById(1);

        // send message
        $to = $setting->adminEmail;
        $from = $params['email'];
        $subject = $params['subject'];
        $name = $params['name'];
        $message = $params['message'];
        
        // header
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type: text/html; charset=iso-8859-1" . "\r\n";
        $headers .= 'From: ' . $from . "\r\n" . 'Reply-To: ' . $from . "\r\n" . 'X-Mailer: PHP/' . phpversion();
        
        // send
        mail ($to, $subject, $message, $headers);
        return redirect()->back()->with('success', 'Message successfully sent');

    }
	 public function newsletterSubscribe(Request $request)
    {
       //echo "hi";
		
		$api_key = '20bf1b9acea163a591e2c0980dd71395-us4';
	    $list_id = 'a94bfd58b4';

	// Let's start by including the MailChimp API wrapper
	
	$MailChimp = new MailChimp($api_key);

	// Submit subscriber data to MailChimp
	// For parameters doc, refer to: http://developer.mailchimp.com/documentation/mailchimp/reference/lists/members/
	// For wrapper's doc, visit: https://github.com/drewm/mailchimp-api
	$result = $MailChimp->post("lists/$list_id/members", [
							'email_address' => $_POST["email"],
							//'merge_fields'  => ['FNAME'=>$_POST["fname"], 'LNAME'=>$_POST["lname"]],
							'status'        => 'subscribed',
						]);

	if ($MailChimp->success()) {
		// Success message
		echo "<h4>Thank you, you have been added to our mailing list.</h4>";
	} else {
		// Display error
		echo $MailChimp->getLastError();
		// Alternatively you can use a generic error message like:
		// echo "<h4>Please try again.</h4>";
	}
        

    }
}