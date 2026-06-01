<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ImageUploadController extends Controller
{
    /**
     * Handle image upload via AJAX
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function upload(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'image' => [
                'required',
                'image',
                'mimes:jpeg,jpg,png,webp',
                'max:5120', // 5MB in kilobytes
            ],
        ], [
            'image.required' => 'Please select an image file.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'Only JPG, PNG, and WEBP images are allowed.',
            'image.max' => 'The image size must not exceed 5MB.',
        ]);

        if ($validator->fails()) {
            // If AJAX request, return JSON
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first(),
                ], 422);
            }
            
            // If form submission, redirect back with errors
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $file = $request->file('image');

            // Generate unique filename
            $extension = $file->getClientOriginalExtension();
            $filename = Str::uuid() . '.' . $extension;
            
            // Store in storage/app/public/parts
            $path = $file->storeAs('parts', $filename, 'public');

            // Get the public URL
            $url = Storage::disk('public')->url($path);

            // If AJAX request, return JSON
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'url' => $url,
                    'path' => $path,
                ], 200);
            }
            
            // If form submission, redirect back with success
            return redirect()->back()
                ->with('success', 'Image uploaded successfully.')
                ->with('uploaded_image_path', $path)
                ->with('uploaded_image_url', $url);

        } catch (\Exception $e) {
            \Log::error('Image upload error: ' . $e->getMessage(), [
                'exception' => $e,
            ]);

            // If AJAX request, return JSON
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to upload image. Please try again.',
                ], 500);
            }
            
            // If form submission, redirect back with error
            return redirect()->back()
                ->with('error', 'Failed to upload image. Please try again.');
        }
    }
}
