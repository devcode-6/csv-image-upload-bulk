<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Jobs\GenerateImageVariantsJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImageUploadController extends Controller
{
    public function index()
    {
        return view('image-upload');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:60000', // 60MB
        ]);

        $path = $request->file('image')->store('images/original');

        $image = Image::create([
            'user_id' => Auth::id(),
            'original_path' => $path,
            'status' => 'pending',
        ]);

        GenerateImageVariantsJob::dispatch($image);

        /* return redirect()
            ->back()
            ->with('success', 'Image uploaded. Processing started.'); */

        return response()->json([
            'message' => 'Image uploaded. Processing started.',
            'image_id' => $image->id
        ]);
    }
}
