<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    function list(){
        return User::all();
    }
    function add(Request $req){
        return $req->input();
    }
    function addUser(Request $request){
        // return $request->input();

        $rules = array(
            'name'=>'required|min:3|max:15',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6'
        );
        $validation = Validator::make($request->all(),$rules);
        if($validation->fails()){
            return $validation->errors();

        }else{
            $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);

        if($user->save()){
            return "Users added successfully";
        }else{
            return "Error occurred";
        }
        }
        
    }

    function updateUser(Request $request){
        try {
            $user = User::find($request->id);

            if (!$user) {
                return response()->json(["error" => "User not found with id: " . $request->id], 404);
            }

            // Update only if provided (Optional updates)
            if($request->has('name')) $user->name = $request->name;
            if($request->has('email')) $user->email = $request->email;
            if($request->has('password')) $user->password = bcrypt($request->password);

            if($user->save()){
                return response()->json(["result" => "User updated successfully", "data" => $user]);
            }else{
                return response()->json(["result" => "Update failed"], 400);
            }

        } catch (\Throwable $th) {
            return response()->json(["error" => "Internal Error", "message" => $th->getMessage()], 500);
        }
     }

     function deleteUser($id){
        $user = User::destroy($id);
        if($user){
            return response()->json(["result" => "User deleted successfully"]);
        }else{
            return response()->json(["result" => "User deletion failed"], 400);
        }
     }

     function seacrhUser($name){
        $user = User::where('name','like','%'.$name.'%')->get();
        if($user){
            return ["result" => $user];
        }else{
            return ["result" => "User not found"];

        }
     }


     
}
