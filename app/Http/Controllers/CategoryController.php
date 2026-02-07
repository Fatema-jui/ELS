<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
   public function index(){
     $categories= Category::all();
    return view('category.categoryindex',compact('categories'));
   }

   public function categoryform(){
      return view('category.categoryform');
   }

   public function categorysubmit(Request $request){
      Category::create([
         'name'=>$request->name,
         'description'=>$request->description,
         'image'=>$request->image,
         'status'=>$request->status
      ]);
      return redirect()->route('category');
   }

   public function categoryview($id){
    $category=Category::find($id);
   return view('category.categoryview',compact('category')); 

   }
   
}
