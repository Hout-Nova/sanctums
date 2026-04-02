<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Exception;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    //
    public function getProducts(){
        $prodduct=Products::all();
        return responsee($prodduct,200,'get data successfully');
    }

    public function getProductsbyId($id){
        $prodduct=Products::find($id);
        return responsee($prodduct,200,'get data successfully');
    }
    
    public function addProduct(Request $req){
        try {
            $data=$req->validate([
           'pro_name'=>'required',
           'description'=>'required',
        ]);
        $data['status']=$req->status;
        $data['user_id']=$req->user_id;
        Products::create($data);
        return responsee($data,201,'add data successfully');

        } catch (Exception $e) {
            echo $e->getMessage();
             return responsee(null,500,'something went wrong');
        }

       
    }
    public function editProduct($id){
    try{
        $data = Products::find($id);

        if(!$data){
            return responsee(null,404,'Product not found');
        }

        return responsee($data,200,'get product successfully');
    }catch(Exception $e){
        return responsee($e->getMessage(),500,'error');
    }
}
public function updateProduct(Request $req,$id){
    try{
        $data = Products::find($id);

        if(!$data){
            return responsee(null,404,'Product not found');
        }

        $data->name = $req->name;
        $data->price = $req->price;
        $data->description = $req->description;

        $data->save();

        return responsee($data,200,'Product updated successfully');
    }catch(Exception $e){
        return responsee($e->getMessage(),500,'error');
    }
}
public function deleteProduct($id){
    try{
        $data = Products::find($id);

        if(!$data){
            return responsee(null,404,'Product not found');
        }

        $data->delete();

        return responsee(null,200,'Product deleted successfully');
    }catch(Exception $e){
        return responsee($e->getMessage(),500,'error');
    }
}
}
