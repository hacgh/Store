<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Categories;
use Illuminate\Auth\Events\Validated;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index()
    {
        $request=request();
        $query=Categories::query();
        if($name=$request->query('name')){
         $query->where('name','LIKE',"%{$name}%");
        }

        $categories = $query->paginate(10);
        $parentCategories = $categories->where('parent_id', null);
        return view('dashboard.categories.index', compact('categories', 'parentCategories'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $parentCategories = Categories::all();

        return view('dashboard.categories.create', compact('parentCategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate (Categories::rules());
        $request->merge([
            'slug' => Str::slug($request->post('name')),
        ]);
         $data= $request->except('logo_image'); // Get all request data except the logo image
          if($request->hasFile('logo_image')) { // Check if a logo image file is uploaded
            $imagePath = $request->file('logo_image')->store('uploads', 'public'); // Store the image in the 'categories' directory within the 'public' disk
            $data['logo_image'] = $imagePath; // Add the image path to the request data

    }

       Categories::create($data); // Create the category using the validated data
       return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $Category= Categories::findOrFail($id);
        $parentCategories = Categories::where('id', '!=', $id)->get(); // Exclude the current category from the parent categories list
        return view('dashboard.categories.edit', compact('Category', 'parentCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
      $request->validate(Categories::rules($id));
        $request->merge([
            'slug' => Str::slug($request->post('name')),
        ]);
        $old_image=$request->logo_image; // Get the old image path from the request

        $data= $request->except('logo_image'); // Get all request data except the logo image
          if($request->hasFile('logo_image')) { // Check if a logo image file is uploaded
            $imagePath = $request->file('logo_image')->store('uploads', 'public'); // Store the image in the 'categories' directory within the 'public' disk
            $data['logo_image'] = $imagePath; // Add the image path to the request data
          }
          if($old_image && $request->hasFile('logo_image')) { // Check if there is an old image and a new image is uploaded
            Storage::disk('public')->delete($old_image); // Delete the old image from storage
          }
        $category = Categories::findOrFail($id);
        $category->update($data);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
            $category = Categories::findOrFail($id);

        $category->delete(); // Delete the category from the database
        
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }

public function trash()
    {
        $categories = Categories::onlyTrashed()->paginate(10);
        return view('dashboard.categories.trash', compact('categories'));
    }

    public function restore($id)
    {
        $category = Categories::onlyTrashed()->findOrFail($id);
        $category->restore();
        return redirect()->route('categories.trash')->with('success', 'Category restored successfully.');
    }

    public function forceDelete($id)
    {
        $category = Categories::onlyTrashed()->findOrFail($id);
        if ($category->logo_image) {
            Storage::disk('public')->delete($category->logo_image); // Delete the logo image from storage
        }
        $category->forceDelete();
        return redirect()->route('categories.trash')->with('success', 'Category permanently deleted successfully.');
    }

}
