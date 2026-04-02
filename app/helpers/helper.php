<?php
function responsee($data=null, $status=0, $message=""){
    return response()->json([
        'status'=>$status,
        'data'=>$data ,
        'message'=>$message,
    ]);

}