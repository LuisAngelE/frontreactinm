<?php

namespace App\Traits;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

trait S3ImageManager
{

    protected function saveImages($base64Image, $folder, $productId)
    {
        // return $path;
        // $base_64 = Str::replaceLast('data:image/png;base64,', '', $base_64);
        // $base_64 = Str::replaceLast('data:image/jpg;base64,', '', $base_64);
        // $base_64 = Str::replaceLast('data:image/jpeg;base64,', '', $base_64);
        // $base_64 = Str::replaceLast('', '+', $base_64);

        // $image = base64_decode($base_64);

        // $path = env('S3_ENVIRONMENT_CDN') . '/' . $path . '/' . $name;
        // Storage::disk('s3')->put($path, $image);
        // return $path;
                // Decodificar la imagen base64
                $imageData = base64_decode($base64Image);

                // Generar un nombre de archivo único
                // $fileName = uniqid() . '.*'; // Puedes ajustar la extensión según tu necesidad
        
                // Ruta completa en el sistema de archivos de S3
                $filePath = env('S3_ENVIRONMENT'). '/' ."{$folder}/{$productId}";
        
                // Almacenar la imagen en S3
                Storage::disk('s3')->put($filePath, $imageData);
        
                // Devolver la ruta completa del archivo almacenado
                return $filePath;
    }
    protected function getS3URL($path, $id)
    {
        return env('AWS_URL') .'/'. env('S3_ENVIRONMENT_CDN'). '/' . $path . '/' . $id;
    }

    protected  function deleteImageByUrl($name){
        $path = env('S3_ENVIRONMENT') . '/' . $name;
        Storage::disk('s3')->delete($path);
    }
}
