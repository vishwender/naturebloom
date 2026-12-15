<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function edit(): View
    {
        return view('admin.storefront', ['site' => config('services.nursery')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $image = 'image|mimes:jpeg,png,webp|max:4096';
        $data = $request->validate([
            'headline' => 'required|string|max:40',
            'announcement' => 'required|string|max:48',
            'delivery' => 'required|string|max:65',
            'number' => ['required', 'regex:/^[1-9][0-9]{6,14}$/'],
            'email' => 'nullable|email|max:150',
            'address' => 'required|string|max:255',
            'hours' => 'required|string|max:80',
            'instagram' => 'nullable|url:https|max:255',
            'facebook' => 'nullable|url:https|max:255',
            'youtube' => 'nullable|url:https|max:255',
            'hero' => $image,
            'indoor' => $image,
            'seasonal' => $image,
            'gallery' => 'array|max:12',
            'gallery.*' => $image,
            'clear_gallery' => 'boolean',
        ]);
        $settings = Storage::disk('local')->json('nursery.json') ?? [];
        foreach (['hero', 'indoor', 'seasonal'] as $key) {
            if ($request->hasFile($key)) {
                $data[$key] = '/storage/'.$request->file($key)->store('storefront', 'public');
            }
        }
        if ($request->boolean('clear_gallery') || $request->hasFile('gallery')) {
            $data['gallery'] = [];
            foreach ($request->file('gallery', []) as $imageFile) {
                $data['gallery'][] = '/storage/'.$imageFile->store('storefront', 'public');
            }
        }
        unset($data['clear_gallery']);
        abort_unless(Storage::disk('local')->put('nursery.json', json_encode(array_replace($settings, $data), JSON_THROW_ON_ERROR)), 500);

        return back()->with('success', 'Storefront updated.');
    }
}
