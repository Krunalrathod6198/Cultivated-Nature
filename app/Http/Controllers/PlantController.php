<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Plant;
use Illuminate\Http\Request;

class PlantController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $data = Plant::paginate(5);
        return view('plant.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        // $plant=Plant::get();
        $categorys = Category::get();
        return view('plant.create', compact('categorys'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            "category" => "required",
            "product_name" => "required",
            "product_desc" => "required",
            "product_discount" => "required | min:0",
            "product_price" => "required | min:1",
            "product_pic" => "required",
            "care_tips" => "required"
        ]);

        $imagename = "cat_" . time() . "." . $request->product_pic->extension();
        //  /img/cat__12345.jpeg
        $request->product_pic->move(public_path('img'), $imagename);
        $imgpath = "/img/" . $imagename;

        $table = new Plant();
        $table->category = $request->category;
        $table->product_name = $request->product_name;
        $table->product_desc = $request->product_desc;
        $table->product_discount = $request->product_discount;
        $table->product_price = $request->product_price;
        $table->product_pic = $imgpath;
        $table->care_tips = $request->care_tips;
        $table->save();

        return redirect("plant")->withSuccess("Inserted Successfully!!!");
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Plant  $plant
     * @return \Illuminate\Http\Response
     */
    public function show(Plant $plant)
    {
        //
        return view('plant.show', compact('plant'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Plant  $plant
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $plant = Plant::where("_id", $id)->first();
        $categories = Category::get();
        return view('plant.edit', compact('plant', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Plant  $plant
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Plant $plant)
    {
        //

        $request->validate([
            "category" => "required",
            "product_name" => "required",
            "product_desc" => "required",
            "product_discount" => "required | min:0",
            "product_price" => "required | min:1",
            "care_tips" => "required"
        ]);

        $table =  Plant::find($plant->_id);

        if (isset($request->product_pic)) {
            $imagename = "cat_" . time() . "." . $request->product_pic->extension();
            //  /img/cat__12345.jpeg
            $request->product_pic->move(public_path('img'), $imagename);
            $imgpath = "/img/" . $imagename;
            $table->product_pic = $imgpath;
        }


        $table->category = $request->category;
        $table->product_name = $request->product_name;
        $table->product_desc = $request->product_desc;
        $table->product_discount = $request->product_discount;
        $table->product_price = $request->product_price;
        $table->care_tips = $request->care_tips;
        $table->save();

        return redirect("plant")->withSuccess("Updated Successfully!!!");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Plant  $plant
     * @return \Illuminate\Http\Response
     */
    public function destroy(Plant $plant)
    {
        //
        $plant->delete();
        return redirect('plant')->withSuccess("Deleted Successfully!!!");
    }
}
