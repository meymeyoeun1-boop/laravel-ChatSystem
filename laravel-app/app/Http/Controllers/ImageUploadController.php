<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class ImageUploadController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            $image = Image::read($file);
            $image->cover(800, 600);
            $encodedImage = $image->toWebp(80);

            $filename = 'images/' . uniqid() . '.webp';

            Storage::disk('public')->put($filename, (string) $encodedImage);

            $url = Storage::url($filename);

            return response()->json([
                'message' => 'Image uploaded successfully.',
                'url' => asset($url),
            ], 200);
        }

        return response()->json(['error' => 'No image provided.'], 400);
    }
}