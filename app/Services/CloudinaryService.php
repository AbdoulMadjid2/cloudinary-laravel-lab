<?php

namespace App\Services;
// SDK officiel Cloudinary
use Cloudinary\Cloudinary;

class CloudinaryService
{
    protected Cloudinary $cloudinary;

    public function __construct()
     /**
     * Constructeur
     * - Initialise le client Cloudinary avec les credentials
     * - Les clés viennent du fichier config/services.php
     * - Jamais de credentials en dur dans le code
     */

    {
        $this->cloudinary = new Cloudinary([
            'cloud' => [
                'cloud_name' => config('services.cloudinary.cloud_name'),
                'api_key'    => config('services.cloudinary.api_key'),
                'api_secret' => config('services.cloudinary.api_secret'),
            ],
        ]);
    }

    public function uploadImage($file, string $folder): array
    {
        /**
         * Upload réel vers Cloudinary
         * - getRealPath() évite tout stockage temporaire inutile
         * - resource_type = image (bonne pratique explicite)
         * - aucune transformation ici (flexibilité maximale)
         */

        $result = $this->cloudinary->uploadApi()->upload(
            $file->getRealPath(),
            [
                'folder' => $folder,
                'resource_type' => 'image',
            ]
        );

        return [
            'url' => $result['secure_url'],
            'public_id' => $result['public_id'],
        ];
    }

    public function deleteImage(string $publicId): void
    {
        $this->cloudinary->uploadApi()->destroy($publicId);
    }
}
