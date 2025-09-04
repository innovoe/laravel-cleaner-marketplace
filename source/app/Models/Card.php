<?php
/**
 * Created by PhpStorm.
 * User: Home
 * Date: 2018.09.29
 * Time: PM 11:02
 */

namespace App\Models;

use DB;

class Card extends BaseModel
{

    protected $table = 'cards';
    public $primaryKey = 'id';
    public $timestamps = false;
    protected $fillable = ['email', 'userid', 'stripe_card_id', 'name', 'surname', 'postal_code', 'business', 'card_num', 'token_id', 'exp_month', 'exp_year'];

    public static function getCard($email)
    {
        $card = DB::table('cards')->where('email', $email)->get();
        return $card;
    }
    public static function getCardbyuserId($id)
    {
        $card = DB::table('cards')->where('userid', $id)->get();
        return $card;
    }

    public static function getSingleCardById($id)
    {
        $card = DB::table('cards')->where('userid', $id)->first();
        return $card;
    }
    public static function getSingleCard($email)
    {
        $card = DB::table('cards')->where('email', $email)->first();
        return $card;
    }
}

