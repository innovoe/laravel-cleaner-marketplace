<?php

/**
 * Created by PhpStorm.
 * User: kbin
 * Date: 9/21/2018
 * Time: 11:57 AM
 */

namespace App\Services;

use App\Models\Settings;
use Auth;
use DB;

class GeneralService
{
    public static function priceFormat($cal_amount) {
        $setting_model = new Settings();
        $symbol_position = $setting_model->get_option('ct_currency_symbol_position');

        $decimal = $setting_model->get_option('ct_price_format_decimal_places');

        $return_price = '';
        $amount = str_replace(' ','',$cal_amount);
        $query = "select option_value from ct_settings where option_name = 'ct_currency_symbol'";
        $result = DB::select($query);
        $currency_symbol = $result[0]->option_value;
        if($amount != ''){
            if($symbol_position=='$100') {
                $pos = strpos($amount, '-');
                if($pos === false){
                    $return_price = $currency_symbol.number_format($amount, $decimal, '.', '');
                }else{
                    $final_amount = str_replace('-','',$amount);
                    $return_price = '-'.$currency_symbol.number_format($final_amount, $decimal, '.', '');
                }
            }else{
                $return_price = number_format($amount, $decimal, '.', '').$currency_symbol;
            }

            return $return_price;
        }
    }

    function ct_price_format_for_pdf($cal_amount,$symbol_position,$decimal) {
        $return_price = '';
        $amount = str_replace(' ','',$cal_amount);
        $query = "select option_value from ct_settings where option_name = 'ct_currency_symbol'";
        $result=mysqli_query($this->conn,$query);
        $value=mysqli_fetch_row($result);
        $currency_symbol = $value[0];
        if($amount != ''){
            if($symbol_position=='$100') {
                /* $return_price .= iconv('UTF-8', 'windows-1252', $currency_symbol); */
                $return_price .= $currency_symbol;
                $return_price .= number_format($amount, $decimal, '.', '');
            }else{
                $return_price .= number_format($amount, $decimal, '.', '');
                $return_price .= iconv('UTF-8', 'windows-1252', $currency_symbol);
            }
            return $return_price;
        }

    }

    function ct_price_format_without_symbol($cal_amount,$decimal) {
        $return_price = '';
        $amount = str_replace(' ','',$cal_amount);
        if($amount != ''){
            $return_price = number_format($amount, $decimal, '.', '');
            return $return_price;
        }
    }
}