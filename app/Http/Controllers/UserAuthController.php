<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**  
* @OA\Info(
*  title="laravel V11 Passport API",
*  version="1.0.0"
* )
*/



class UserAuthController extends Controller
{
    //POST[name,email,password]
/**
* @OA\POST(
*   path="/api/signup",
*   operationId="User Signup",
*   tags={"Signup"},
*   summary="User Signup",
*   description="This is User signup API",
*   @OA\RequestBody(
*       required=true,
*       @OA\JsonContent(),
*       @OA\MediaType(
*           mediaType="multipart/form-data",
*           @OA\Schema(
*           type="object",
*           required={"name","email","password"},
*           @OA\Property(property="name", type="string", example="John Doe"),
*           @OA\Property(property="email", type="string", example="john@example.com"),
*           @OA\Property(property="password", type="string", example="secret123")
*       ),
*   ),
* ),
* @OA\Response(
*       response=201,
*       description="User registered successfully",
*       @OA\JsonContent()
*),
* @OA\Response(
*    response=200,
*    description="Successful operation",
*    @OA\JsonContent()
*),
* @OA\Response(
*    response=422,
*    description="Bad Request",
*    @OA\JsonContent()
*),
*     @OA\Response(response=400, description="Resource Not Found"),
*     @OA\Response(response=404, description="Resource Not Found"),
* )
*/
    function login(Request $request){
        //return ['result'=>"login user"];
        $user = User::where('email',$request->email)->first();
        if(!$user || !Hash::check($request->password,$user->password)){
            return ["Result"=>"Email or password is not matched","Success"=>false];

        }
         $success['token']=$user->createToken('MyApp')->plainTextToken;
        $user['name']=$user->name;
        return ['success'=>true,"result"=>$success,"msg"=>"User login successfully"];
        
    }
    function signup(Request $request){
        $input = $request->all();
        $input['password']=bcrypt($input['password']);
        $user = User::create($input);
        $success['token']=$user->createToken('MyApp')->plainTextToken;
        $user['name']=$user->name;
        return ['success'=>true,"result"=>$success,"msg"=>"User registered successfully"];
}
};