<?php

namespace App\Traits;

use File;
use Image;

trait FileUpload
{
    public function uploadFile($file, $path, $height = null, $width = null)
    {
        if ($file) {

            $filename = time() . rand(1, 99) . '.' . $file->getClientOriginalExtension();

            if (strpos($file->getMimeType(), 'image') !== false) {
                
                $image = Image::make($file);

                if ($height && $width) {
                    $image->resize($width, $height);
                }
                
                $image->save(public_path('storage/'.$path) . '/' . $filename);

            } else {

                $file->move(storage_path($path), $filename);
            }
            
            $filePath = $path . '/' . $filename;
            
            return $filePath;
        }
    }


    public function deleteFile($path)
    {
        $imagePath = 'storage/' . $path; 
        if (File::exists(public_path($imagePath))) {

            File::delete(public_path($imagePath));
        }

        return true;
    }
}
