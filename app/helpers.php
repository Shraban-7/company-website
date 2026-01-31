<?php

use Intervention\Image\Facades\Image;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

if (!function_exists('settings')) {
    function settings()
    {
        return App\Models\Setting::first();
    }
}

if (!function_exists('storage_url')) {
    function storage_url($fileName)
    {
        return Storage::url($fileName);
    }
}

if (!function_exists('str_slug')) {
    function str_slug($string, $separator = '-')
    {
        return Str::slug($string, $separator);
    }
}

if (!function_exists('upload_file')) {
    function upload_file($file, $path, $height = null, $width = null)
    {
        if (!$file) return false;

        $fileName = time() . rand(1, 99) . '.' . $file->getClientOriginalExtension();

        $filePath = $path . '/' . $fileName;

        if (!Storage::disk('public')->exists($path)) {
            Storage::disk('public')->makeDirectory($path, 0775, true);
        }

        if (strpos($file->getMimeType(), 'image') !== false) {

            if ($height && $width) {

                $image = Image::make($file);
                $image->resize($width, $height);
                $image->save(public_path('storage/' . $path) . '/' . $fileName);

                return $filePath;
            }
        }

        return Storage::disk('public')->put($path, $file);

        //$file->move(storage_path($path), $fileName);

        //return $filePath;
    }
}

if (!function_exists('storage_url')) {
    function storage_url($path)
    {
        return Storage::disk('public')->url($path);
    }
}

if (!function_exists('delete_file')) {
    function delete_file($file)
    {
        if(Storage::disk('public')->exists($file)) {
            Storage::disk('public')->delete($file);
        }
    }
}
