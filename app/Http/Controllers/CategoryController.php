<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
        $cat = Category::all();
        return view('restuarant.index', compact('cat'));
    
    }
    public function show($id){
        $Cat=Category::findOrfail($id);
        return view('restuarant.show' , compact('Cat'));
    }

    public function create(){
        $C=Category::all();
        return view('restuarant.create' ,compact('C'));
    }

    public function store(Request $request){
        $data=$request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::create($data);
        return redirect()->route('restuarant.index')->with('success' , 'student created succesfully');
    }


    public function edit($id){
        $C=Category::findOrfail($id);
        return view('restuarant.edit' , compact('C'));
    }
    

    public function update(Request $request , $id){
        $C=Category::findOrfail($id);
        $data=$request->validate([
            'name' => 'required|string|max:255',
        ]);

        Category::update($data);
        return redirect()->route('restuarant.index')->with('success' , 'student updated succesfully');
    }

    public function destroy($id){
        $S=Category::findOrfail($id);
        $S->delete();
        return redirect()->route('restuarant.index')->with('success' , 'student deleted succesfully');
    }
}
