<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Plant;
use App\Models\user1;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Redis;

class User1Controller extends Controller
{
    //
    public function index()
    {
        return view('register');
    }
    public function index1()
    {
        return view('login');
    }

    public function register(Request $request)
    {
        $request->validate(
            [
                "username"=>"required | unique:user",
                "email"=>"required  | unique:user",
                "password"=>"required | min:6",
                "con_password"=>"required | same:password",
                "address"=>"required",
                "mobileno"=>"required | numeric | digits:10",
                "fullname"=>"required"
            ]
        );


        $table = new user1();
        $table->fullname = $request->fullname;
        $table->username = $request->username;
        $table->password = $request->password;
        $table->email = $request->email;
        $table->mobileno = $request->mobileno;
        $table->address = $request->address;

        $table->save();

        return redirect('login')->withSuccess("registered successfully!!!!");

    }

    public function login(Request $request)
    {
        $request->validate([
                "username"=>"required",
                "password"=>"required"
        ]);

        $user=user1::where("username",$request->username)
            ->where("password",$request->password)->first();
        if(strcmp($request->username,"admin")==0 && strcmp($request->password,"admin")==0){
            return Redirect("admin");
        }else if($user!=null){
            session()->put("user",$user);
            return redirect("/");
        }else{
            return back()->withSuccess("Invalid username /password");
        }
    }


    public function getAllUser(){
        $user=user1::get();
        return view('adminuser',compact('user'));
    }

    public function home() {
        $cats=Category::get();
        $plants=Plant::get();

        return view('home',compact('cats','plants'));
    }

    public function shop(){
        $cats=Category::get();
        $plants=Plant::get();

        return view('shop',compact('cats','plants'));
    }

    public function search(Request $request){
        $search=$request->search;
        $plants=Plant::where('product_name','LIKE',"%$search%")->get();
        return view('shop',compact('plants'));

    }
        
    


    public function more($id){
        $product=Plant::where('_id',$id)->first();
        return view('productdetail',compact('product'));
    }
}
