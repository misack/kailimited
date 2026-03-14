<?php
function valid_phone($phoneNo){
        //online Tanzanian mobile numbers are allowed
        
         $f2_chars = substr($phoneNo,0,2);
         $f5_chars = substr($phoneNo,0,5);
         $f4_chars = substr($phoneNo,0,4);
         $len = strlen($phoneNo);
         if (($len == 10) && (($f2_chars == '07') || ($f2_chars == '06'))){
            return '255'.substr($phoneNo,1,$len);
         }elseif(($len == 13) && (($f5_chars == '+2557') || ($f5_chars == '+2556'))){
            return substr($phoneNo,1,$len);
         }elseif(($len == 12) && (($f4_chars == '2557') || ($f4_chars == '2556'))){
            return substr($phoneNo,0,$len);
         }else{
            return false;
         } 
    }
?>