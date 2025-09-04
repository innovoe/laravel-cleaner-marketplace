<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Session;
use App\Models\Ticket;
use Illuminate\Support\Facades\Response;
use DB;
use App\Models\User;
use App\Models\Setting;
use Mail;

class TicketController extends Controller{

    public function index(){
		Session::put('menu', 'ticket');
        $this->view_datas['customerId'] = $customerId = Auth::user()->id;
        $strSql = "select * from ct_ticket Where id IN (select MAX(id) from ct_ticket GROUP BY chat_id) AND customer_id = '".$customerId."' ORDER BY created_at DESC";
        $this->view_datas['ticketData'] = DB::select($strSql);
		return view("customer.ticket.index", ['datas' => $this->view_datas]);	
    }

    public function newTicket(){
    	Session::put('menu', 'account');
    	$this->view_datas['customerId'] = Auth::user()->id;
    	return view("customer.ticket.create", ['datas' => $this->view_datas]);
    }

    public function addNewTicket(Request $request){
        Session::put('menu', 'account');

        $this->validate($request, [
            'subject' => 'required',
            'query_desc'   => 'required',
        ]);

        $chatId = Ticket::max('chat_id');
        if (empty($chatId)) {
            $chat_id = 1;
        }else{
            $chat_id = $chatId + 1;
        }

        $postData = array(
            'customer_id' => $request->customer_id,
            'ticket_type' => $request->ticket_type,
            'subject'     => $request->subject,
            'query'       => $request->query_desc,
            'chat_id'     => $chat_id,
            'msg_read'    => 0,
            'is_closed'   => 0,
            'sent_from'   => 'customer',
        );

        $ticketData = Ticket::create($postData);

        $this->sendTicketCreateEmail($ticketData);
        return redirect()->route('customer.profile.index', ['id' => 8])->with('flash_message','Ticket created successfully!');
        //return redirect()->route('customer.tickets')->with('flash_message','Ticket created successfully!');
    }

    public function closeQuery($ticketId){
        $ticketDetail            = Ticket::find($ticketId);
        $ticketDetail->is_closed = 1;
        $ticketDetail->save();
        return redirect()->route('customer.profile.index', ['id' => 8])->with('flash_message','Ticket has been closed successfully!');
        //return redirect()->route('customer.tickets')->with('flash_message','Ticket has been closed successfully!');
    }

    public function getTicketDetail($chatId){
        Session::put('menu', 'account');
        $this->view_datas['chatId']   = $chatId;
        $chatData                     = Ticket::select('is_closed')->where('chat_id', $chatId)->orderBy('created_at', 'DESC')->first();
        $this->view_datas['isClosed'] = $chatData->is_closed;
        return view("customer.ticket.detail", ['datas' => $this->view_datas]);
    }

    public function getChatData(request $request){
        $chatId                       = $request->chat_id;
        $this->view_datas['chatData'] = Ticket::where('chat_id', $chatId)->orderBy('created_at', 'ASC')->get();
        $returnHTML                   = view( "customer.ticket.chatdata", ['datas' => $this->view_datas] )->render();
        return Response::json( ['success' => 1, 'html' => $returnHTML] );
    }

    public function addChatData(request $request){
        $chatId    = $request->chat_id;
        $msg       = $request->msg;
        $latestMsg = Ticket::where('chat_id', $chatId)->orderBy('created_at', 'DESC')->first();
        
        $postData = array(
            'customer_id' => $latestMsg->customer_id,
            'ticket_type' => $latestMsg->ticket_type,
            'subject'     => $latestMsg->subject,
            'query'       => $msg,
            'chat_id'     => $chatId,
            'msg_read'    => 0,
            'is_closed'   => 0,
            'sent_from'   => 'customer',
        );

        Ticket::create($postData);

        return Response::json( ['success' => 1] );
    }

    public function sendTicketCreateEmail($ticketData){
        $data['ticketId']      = $ticketData->id;
        $data['subject']       = $ticketData->subject;
        $data['ticket_type']   = $ticketData->ticket_type;
        $data['type']          = 'Issue';
        $data['creation_date'] = $ticketData->created_at;
        $to                    = User::find($ticketData->customer_id)->email;
        $setting               = Setting::findById(1);
        $from                  = $setting->senderEmail;

        $emailData = array(
            'from'       => $from, 
            'name'       => "kellbell Service",
            'to'         => $to,
            'subject'    => 'Your ticket has been submitted',
        );

        Mail::send('customer.ticket.init_ticket_mail', $data, function($message) use ($emailData) {
            $message->to('saiyedirshad777@gmail.com')->subject($emailData['subject']);
            $message->from($emailData['from'], $emailData['name']);
        });

        return true;
    }
}
