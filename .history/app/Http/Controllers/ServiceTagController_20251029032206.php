<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceTag;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class ServiceTagController extends Controller
{
    public function index() {
        return view('admin.service-tag.index', [
            'tags' => ServiceTag::all() // Eager loading related models
        ]);
    }


    public function create() {
        return view('admin.service-tag.create');
    }

    public function store() {
        $attributes = $this->validateServiceTag(new ServiceTag());
        ServiceTag::create($attributes);

        return redirect('/admin/service-tag')->with('success', 'Successfully create tag');
    }

    public function edit(ServiceTag $servicetag) {


        return view('admin.service-tag.edit', [
            'tag' => $servicetag
        ]);

    }

    public function update(ServiceTag $servicetag) {
        App::setLocale('en');

            $attributes = $this->validateServiceTag($servicetag);
            $servicetag->update($attributes);
            return back()->with('success', 'Successfully update tag');

    }

    public function destroy(ServiceTag $servicetag)
    {
        // Delete image if exists
        if ($servicetag->image && Storage::disk('public')->exists($servicetag->image)) {
            Storage::disk('public')->delete($servicetag->image);
        }

        $servicetag->delete();

        return back()->with('success', 'Successfully deleted tag');
    }



    protected function validateServiceTag(ServiceTag $servicetag): array
    {
        return request()->validate([
            'name' => ['required', 'max:255'],
             ]);

    }
}
