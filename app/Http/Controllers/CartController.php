<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Plant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    //
    public function index(){


        // $user = session()->get("user");
        $data = Cart::where('status',1)->latest()->get();
        return view('order',compact('data'));
    }

    public function  remove($id)  {
        Cart::where('_id',$id)->delete();
        return redirect('cart');
        //to remove from cart
    }

    public function getcart(){
        $user=session()->get("user");
        $data=Cart::where('status',0)
        ->where('uid',$user->_id)
        ->latest()->get();

        $total=Cart::where('status',0)
        ->where('uid',$user->_id)
        ->sum('total');
        $address=$user->address;

        return view('cart',compact('data','total','address'));
       

    }

    public function minus($id)
    {
        $cart = Cart::where("_id", $id)->first();
        if ($cart->qty != 1) {
            $cart->qty = $cart->qty - 1;
            $cart->total = $cart->qty * $cart->price;
            $cart->save();
        }
        return redirect('cart');
    }


    public function plus($id)
    {
        $cart = Cart::where("_id", $id)->first();
        if ($cart->qty != 10) {
            $cart->qty = $cart->qty + 1;
            $cart->total = $cart->qty * $cart->price;
            $cart->save();
        }
        return redirect('cart');
    }

    public function confirm(){
        $user=session()->get("user");

        $cart=Cart::where('status',0)
            ->where('uid',$user->_id)->get();

            foreach($cart as $c){
                $c->status=1;
                $c->save();

            }

        return redirect('cart')->withSuccess("order placed");
        
    }


    public function addtocart($id) {
        $user=session()->get("user");

        if($user!=null){
            $product=Plant::where('_id',$id)->first();
            $cart=Cart::where('pid',$id)->where('status',0)->first();
            if($cart==null){
                $table=new Cart();

                $table->uid= $user->_id;
                $table->username = $user->username;

                $table->pid= $product->_id;
                $table->pname=$product->product_name;
                $table->price=(int)$product->product_price;
                $table->ppic=$product->product_pic;
                //only ecomm
                 $table->qty= 1;
                 $table->total= $table->qty * $table->price;

              
                $table->status=0;
                $table->date=date("d:m:Y h:i:s");

                $table->save();

            }else{
                $cart->qty = $cart->qty + 1;
                $cart->total= $cart->qty * $cart->price;
                $cart->save();

            }

            return redirect("cart");


            



        }else{
            return redirect('login')->withSuccess('Login to continue');
        }


    }

}
