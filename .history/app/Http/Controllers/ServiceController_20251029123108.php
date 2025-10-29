<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{

     // Method to display all services
     public function indexPublic(Request $request)
{
    // Get all categories for the dropdown
    $categories = ServiceCategory::all();

    // If a category filter is selected, filter services by that category
    $query = Service::with('category');
    if ($request->has('category_id') && $request->category_id != 'all') {
        $query->where('category_id', $request->category_id);
    }

    // Paginate the services
    $services = $query->paginate(9);

    // Check if this is an AJAX request
    if ($request->ajax()) {
        return view('public.service.partials.services', compact('services'))->render();
    }

    // For the initial page load
    return view('public.service.index', compact('services', 'categories'));
}
     // Method to display a single service based on its id
     public function showPublic(Service $service)
     {
         // Redirect to appointment booking page for this service
         return redirect()->route('public.appoinment.create', $service->id);
     }

    public function index() {
        return view('admin.service.index', [
            'services' => Service::with(['category'])->get() // Eager loading related models
        ]);
    }

    public function create() {
        return view('admin.service.create');
    }

    public function store() {
        $attributes = $this->validateService(new Service());

        if (request()->hasFile('image_01')) {
            $attributes['image_01'] = request()->file('image_01')->store('service', 'public');
        }

        Service::create($attributes);

        return redirect('/admin/service')->with('success', 'Successfully register service');
    }

    public function edit(Service $service) {


            return view('admin.service.edit', [
                'service' => $service
            ]);

        }

        public function update(Service $service) {
            App::setLocale('en');

                $attributes = $this->validateService($service);

                if (request()->hasFile('image_01')) {
                    $attributes['image_01'] = request()->file('image_01')->store('service', 'public');
                }
                $service->update($attributes);
                return back()->with('success', 'Successfully update service');

        }

        protected function validateService(Service $service): array
        {
            return request()->validate([
                'name' => ['required', 'max:255'],
                'price' => ['required', 'numeric', 'min:0', 'max:999999.99'], // Ensure price is a positive number
                'duration' => ['required', 'numeric', 'min:0', 'max:999999.99'],  // Ensure duration is a positive integer (1-1440 minutes for 24 hours)
                'category_id' => ['required'],
                'type' => ['required', 'max:1000'],
                'details' => ['required', 'max:1000'],
                'extradetails' => ['required', 'max:255'],
                'image_01' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],// Allow image_01 to be nullable, must be an image, and max size 2MB
                'image_02' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'], // Allow image_01 to be nullable, must be an image, and max size 2MB
                'image_03' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'], // Allow image_01 to be nullable, must be an image, and max size 2MB
            ]);

        }

        public function destroy(Service $service)
        {
            $service->delete();

            return back()->with('success', 'Successfully delete service');
        }
}
