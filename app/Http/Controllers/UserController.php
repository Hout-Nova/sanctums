<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function register(Request $req){
       $data=$req->validate([
            'name'=>'required',
            'email'=>'required|email',
            'password'=>'required',
        ]);
        $data['password']=Hash::make($data['password']);
    
    User::create($data);
    return responsee($data,201,'yeye');
    //
    }
    public function login(Request $req){
        $data['email']=$req->email;
        $data['password']=$req->password;
        if(Auth::attempt(['email'=>$data['email'],'password'=>$data['password']])){
            $data["token"]=Auth::user()->createToken('token')->plainTextToken;
            return responsee($data,200,'Login successful');
        }else{
            return responsee(null,401,'Invalid credentials');

        }  
    }
    public function getUser(){
        $data=User::all();
        return responsee($data,200,'get data successfully');
    }
    public function showUser($id){
        $data=User::find($id);
        return responsee($data,200,'get user successfully');

    }
    public function editUser($id){
    try{
        $data = User::find($id);

        if(!$data){
            return responsee(null,404,'User not found');
        }

        return responsee($data,200,'get user successfully');
    }catch(Exception $e){
        return responsee($e->getMessage(),500,'error');
    }
}


    public function updateUser(Request $req,$id){
    try{
        $data = User::find($id);

        if(!$data){
            return responsee(null,404,'User not found');
        }

        $data->name = $req->name;
        $data->email = $req->email;

        // only update password if user input
        if($req->password){
            $data->password = Hash::make($req->password);
        }

        $data->save();

        return responsee($data,200,'User updated successfully');
    }catch(Exception $e){
        return responsee($e->getMessage(),500,'error');
    }
}
public function deleteUser($id){
    try{
        $data = User::find($id);

        if(!$data){
            return responsee(null,404,'User not found');
        }

        $data->delete();

        return responsee(null,200,'User deleted successfully');
    }catch(Exception $e){
        return responsee($e->getMessage(),500,'error');
    }
}
            
}
