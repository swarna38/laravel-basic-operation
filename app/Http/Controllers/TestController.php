<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function myFunction(){
        $a = 2;
        $b = 2;
        // return $a+$b ;
        // return ['a','b'];

        // return array(
        //     [
        //     "name" => "swarna",
        //     "age" => 22
        // ]);

        // return response()->json([
        //     "name" => "swarna",
        //     "age" => 22
        // ]);

        // return response()->file(public_path('img.jpg'));

        // return redirect('/');

        // return response()->download(public_path('img.jpg'));
    }

    public function returnInt():int{
        // return 100;
        return "hello";
    }

    //json data
    public function returnJson():JsonResponse{
        return response()->json([
            "status" => "success",
            "messages" => "data success"
        ]);
    }

//check ip
    public function getIp(Request $request){
        $userIp = $request->ip();
        return response()->json([
            'ip' => '$userIp',
            'messages' => 'success'
        ]);
    }

    //all request data from user
    public function getUserRequest(Request $request){
        $allRequestData = $request->all();
        return response()->json([
            'request_data' => $allRequestData,
            'messages' => 'success',
            //check phone exists or not
            'phone_esists' => $request->has('phone')
        ]);
    }


    //header data pass
    public function setHeader(){
        return response('Header Set')
        ->headers('Header-show-one', 'Header Value')
        ->headers('Header-two', 'Header Value Two');
    }

    //coolie set
    public function setcookie(){
        return response('Set Cookie')
        ->cookie('Test-cookie', 'there is my 10 tk', 60);
    }

    //cookie get value
    public function getCookie(Request $request){
        $cookieValue =  $request->cookie('Test-Cookie');
        return response()->json([
            'cookie_value' => $cookieValue,
        ]);
    }

    //delete cookie
    public function deleteCookie(){
        return response('Cookie Delete')
        ->cookie('Test-Cookie', '', -1);

        //=======another way cookie delete**********=====

        // return response('Cookie Delete')->withCookie('Test-Cookie');
    }

}
