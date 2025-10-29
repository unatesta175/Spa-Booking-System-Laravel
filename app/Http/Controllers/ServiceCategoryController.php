<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceCategory;
use App\Models\Service;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class ServiceCategoryController extends Controller
{
   // Method to display all categories
   public function indexPublic()
    {
        // Fetch all categories with their associated tags
        $categories = ServiceCategory::with('tags')->get();

        // Pass the categories with tags to the view
        return view('public.service-category.index', compact('categories'));
    }

   // Method to display a single category based on its id
   public function showPublic(ServiceCategory $servicecategory)
{
    // Fetch services where the service_category_id matches the provided category
    $services = Service::where('category_id', $servicecategory->id)->get();

    // Return the view with the category and its services
    return view('public.service-category.show', [
        'category' => $servicecategory,
        'services' => $services,
    ]);
}


    public function index() {
        return view('admin.service-category.index', [
            'categories' => ServiceCategory::all() // Eager loading related models
        ]);
    }

    public function create() {
        return view('admin.service-category.create');
    }

    public function store() {
        $attributes = $this->validateServiceCategory(new ServiceCategory());


        if (request()->hasFile('image')) {
            $attributes['image'] = request()->file('image')->store('service-category', 'public');
        }

        ServiceCategory::create($attributes);


        return redirect('/admin/service-category')->with('success', 'Successfully create category');
    }

    public function edit(ServiceCategory $servicecategory) {


        return view('admin.service-category.edit', [
            'category' => $servicecategory
        ]);

    }

    public function update(ServiceCategory $servicecategory) {
        App::setLocale('en');



            $attributes = $this->validateServiceCategory($servicecategory);

            if (request()->hasFile('image')) {
                $attributes['image'] = request()->file('image')->store('service-category', 'public');
            }
            $servicecategory->update($attributes);
            return back()->with('success', 'Successfully update category');

    }

    public function destroy(ServiceCategory $servicecategory)
    {
        // Check if the image exists and delete it from storage
        if ($servicecategory->image && Storage::disk('public')->exists($servicecategory->image)) {
            Storage::disk('public')->delete($servicecategory->image);
        }

        // Delete the service category from the database
        $servicecategory->delete();

        return back()->with('success', 'Successfully deleted category');
    }



    protected function validateServiceCategory(ServiceCategory $category): array
    {
        return request()->validate([
            'name' => ['required', 'max:255'],
            'image' => ['sometimes', 'image', 'max:2048'] // max 2MB
             ]);

    }
}
