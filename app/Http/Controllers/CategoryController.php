<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $data=Category::Paginate(3);
        return view('category.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('category.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //db insert 

        $request->validate(
            [
                "category_name"=>"required | unique:category category_name",
                "category_pic"=>"required"
            ]
            );

            //image upload code
            $imagename="cat_" . time() . "." .$request->category_pic->extension();
            //  /img/cat__12345.jpeg
            $request->category_pic->move(public_path('img'),$imagename);
            $imgpath="/img/".$imagename;

            $category=new Category();
            $category->category_name= $request->category_name;
            $category->category_pic=$imgpath;
            $category->save();
            return redirect('category')->withSuccess("Insertes Successfully");


    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function edit(Category $category)
    {
        //

        return view('category.edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Category $category)
    {
        //
        $request->validate(
            [
                "category_name"=>"required",

            ]
            );

            $table=Category::find($category->_id);
            if (isset($request->category_pic)){
            //image upload code
            $imagename="cat_" . time() . "." .$request->category_pic->extension();
            //  /img/cat__12345.jpeg
            $request->category_pic->move(public_path('img'),$imagename);
            $imgpath="/img/".$imagename;
            $table->category_pic=$imgpath;

            }

            $table->category_name= $request->category_name;           
            $table->save();
            return redirect('category')->withSuccess("Updated Successfully");



    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function destroy(Category $category)
    {
        //to delete a record
        $category->delete();
        return redirect("category")->withSuccess("Deleted Successfully!!!");

    }
}
