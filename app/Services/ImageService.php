<?php

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageService
{
    protected ImageManager $imageManager;

    public function __construct()
    {
        $this->imageManager = new ImageManager(new Driver());
    }

    /**
     * Procesar y almacenar imagen destacada
     */
    public function processFeaturedImage(UploadedFile $image): string
    {
        $filename = 'featured_' . time() . '_' . uniqid() . '.webp';
        $path = 'projects/featured/' . $filename;

        // Crear imagen con Intervention Image
        $image = $this->imageManager->read($image->getPathname());
        
        // Redimensionar y optimizar
        $image->scale(1200, 800);
        $image->toWebp(85);

        // Guardar en almacenamiento
        Storage::disk('public')->put($path, (string) $image);

        return $path;
    }

    /**
     * Procesar imágenes de galería
     */
    public function processGalleryImages(array $images): array
    {
        $processedImages = [];

        foreach ($images as $image) {
            $filename = 'gallery_' . time() . '_' . uniqid() . '.webp';
            $path = 'projects/gallery/' . $filename;

            $processedImage = $this->imageManager->read($image->getPathname());
            $processedImage->scale(800, 600);
            $processedImage->toWebp(85);

            Storage::disk('public')->put($path, (string) $processedImage);
            $processedImages[] = $path;
        }

        return $processedImages;
    }

    /**
     * Procesar avatar de usuario
     */
    public function processAvatar(UploadedFile $image): string
    {
        $filename = 'avatar_' . time() . '_' . uniqid() . '.webp';
        $path = 'avatars/' . $filename;

        $avatar = $this->imageManager->read($image->getPathname());
        $avatar->cover(200, 200);
        $avatar->toWebp(90);

        Storage::disk('public')->put($path, (string) $avatar);

        return $path;
    }

    /**
     * Eliminar imagen del almacenamiento
     */
    public function deleteImage(string $path): bool
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }

        return false;
    }
}