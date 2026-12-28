<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\Category;
use Illuminate\Http\Request;

class MealController extends Controller
{
    // Display all meals with their categories
    public function index()
    {
        $meals = Meal::with('category')->get();

        $categories = Category::all();

        return view('meals.index', compact('meals', 'categories'));
    }

    // Store a new meal
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        Meal::create([
            'name' => $request->name,
            'price' => $request->price,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('meals.index')
            ->with('success', 'Meal added successfully!');
    }

    // Delete a meal
    public function destroy($id)
    {
        $meal = Meal::findOrFail($id);

        $meal->delete();

        return redirect()->route('meals.index')
            ->with('success', 'Meal deleted successfully!');
    }
}
