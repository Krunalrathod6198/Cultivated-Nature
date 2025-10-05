<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PlantController;
use App\Http\Controllers\User1Controller;
use App\Models\user1;
use Illuminate\Support\Facades\Route;

use function Ramsey\Uuid\v1;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/',[User1Controller::class,'home']);

Route::get('/admin', function () {
    return view('adminhome');
});


Route::get('/productdetail', function () {
    return view('productdetail');
});
// Route::get('/',function()  {
//    return view('home'); 
// });

Route::get('/contact',function(){
    return view('contact');
});

Route::get('/about',function(){
    return view('about');
});

route::resource("/category",CategoryController::class);

Route::get('/shop',[User1Controller::class,'shop']);

route::get('/register',[User1Controller::class,'index']);

route::get('/login',[User1Controller::class,'index1']);

route::post("/register_user",[User1Controller::class,'register']);

Route::resource("/plant",PlantController::class);

route::get('alluser',[User1Controller::class,'getAllUser']);

Route::get('/more/{id}',[User1Controller::class,'more']);

Route::post('/login_user',[User1Controller::class,'login']);

Route::post('/search',[User1Controller::class,'search']);

Route::get('/addcart/{id}',[CartController::class,'addtocart']);

Route::get('/orders',[CartController::class,'index']);

Route::get('/cart',[CartController::class,'getcart']);  

Route::get('/remove/{id}',[CartController::class,'remove']);

Route::get('/minus/{id}',[CartController::class,'minus']);
Route::get('/plus/{id}',[CartController::class,'plus']);

Route::get('/confirm',[CartController::class,'confirm']);


