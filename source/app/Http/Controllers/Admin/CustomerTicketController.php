<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Session;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Response;
use DB;
use App\Models\Setting;
use Mail;

class CustomerTicketController extends Controller{

	public function __construct(){
        $this->menu = 'customer';
    }

	public function index(){
		Session::put('menu', $this->menu);
		$this->view_datas['customerTicketsData'] = $this->getTicketData();
		return view("admin.customer.tickets.index", ['datas'=>$this->view_datas]);
	}

	public function closeTicket($ticketId){
		
		$ticketDetail            = Ticket::find($ticketId);
        $ticketDetail->is_closed = 1;
        $ticketDetail->save();
        return redirect()->route('admin.customer.tickets')->with('flash_message','Ticket has been closed successfully!');
	}

	public function getChatDetail($chatId, $ticketId){
		Session::put('menu', $this->menu);
		$ticketDetail           = Ticket::find($ticketId);
		$ticketDetail->msg_read = 1;
		$ticketDetail->save();
		$userDetails         = User::find($ticketDetail->customer_id);
		$customerTicketsData = $this->getTicketData($ticketId);

		$firstElementArray = array(
			'id'            => $ticketDetail->id,
			'customer_id'   => $ticketDetail->customer_id,
			'customer_name' => $userDetails->first_name .' '.$userDetails->last_name,
			'ticket_type'   => $ticketDetail->ticket_type,
			'subject'       => $ticketDetail->subject,
			'query'         => $ticketDetail->query,
			'chat_id'       => $ticketDetail->chat_id,
			'msg_read'      => $ticketDetail->msg_read,
			'is_closed'     => $ticketDetail->is_closed,
			'sent_from'     => $ticketDetail->sent_from,
			'created_at'    => $ticketDetail->created_at->format('Y-m-d H:i:s')
		);

		array_unshift($customerTicketsData, $firstElementArray);
		
		$this->view_datas['isClosed']    = $ticketDetail->is_closed;
		$this->view_datas['chatId']      = $chatId;
		$this->view_datas['sidebarData'] = $customerTicketsData;
		return view("admin.customer.tickets.detail", ['datas'=>$this->view_datas]);
	}

	public function getTicketData($ticketId = null){
		if ($ticketId == null) {
			$strSql = "select * from ct_ticket Where id IN (select MAX(id) from ct_ticket GROUP BY chat_id) ORDER BY created_at DESC";
		}else {
			$strSql = "select * from ct_ticket Where id IN (select MAX(id) from ct_ticket GROUP BY chat_id) AND id <> '".$ticketId."' ORDER BY created_at DESC";
		}
		$ticketData          = DB::select($strSql);
		$customerTicketsData = array();

		if (count($ticketData) > 0) {
			foreach ($ticketData as $key => $value) {
				$customerTicketsData[$key]['id']            = $value->id;
				$customerTicketsData[$key]['customer_id']   = $value->customer_id;
				$userDetails                                = User::find($value->customer_id);
				$customerTicketsData[$key]['customer_name'] = $userDetails->first_name .' '.$userDetails->last_name;
				$customerTicketsData[$key]['ticket_type']   = $value->ticket_type;
				$customerTicketsData[$key]['subject']       = $value->subject;
				$customerTicketsData[$key]['query']         = $value->query;
				$customerTicketsData[$key]['chat_id']       = $value->chat_id;
				$customerTicketsData[$key]['msg_read']      = $value->msg_read;
				$customerTicketsData[$key]['is_closed']     = $value->is_closed;
				$customerTicketsData[$key]['sent_from']     = $value->sent_from;
				$customerTicketsData[$key]['created_at']    = $value->created_at;
			}
		}

		return $customerTicketsData;
	}

	public function getChatData(request $request){
        $chatId                       = $request->chat_id;
        $this->view_datas['chatData'] = Ticket::where('chat_id', $chatId)->orderBy('created_at', 'ASC')->get();
        $returnHTML                   = view( "admin.customer.tickets.chatdata", ['datas' => $this->view_datas] )->render();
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
            'msg_read'    => 1,
            'is_closed'   => 0,
            'sent_from'   => 'admin',
        );

        Ticket::create($postData);

		$firstMsg              = Ticket::where('chat_id', $chatId)->orderBy('created_at', 'ASC')->first();
		$data                  = array();
		$data['ticketId']      = $firstMsg->id;
		$data['subject']       = $firstMsg->subject;
		$data['ticket_type']   = $firstMsg->ticket_type;
		$data['type']          = 'Issue';
		$data['creation_date'] = $firstMsg->created_at;
		$data['chat_id']       = $firstMsg->chat_id;
		$setting               = Setting::findById(1);
		$from                  = $setting->senderEmail;
		$to                    = User::find($latestMsg->customer_id)->email;

        $emailData = array(
            'from'       => $from, 
            'name'       => "kellbell Service",
            'to'         => $to,
            'subject'    => $latestMsg->subject,
        );

        Mail::send('admin.customer.tickets.respond_ticket_mail', $data, function($message) use ($emailData) {
            $message->to($emailData['to'])->subject($emailData['subject']);
            $message->from($emailData['from'], $emailData['name']);
        });

        return Response::json( ['success' => 1] );
    }
}
