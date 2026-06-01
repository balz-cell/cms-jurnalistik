<?php

namespace App\Http\Controllers\Api\V1\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Configuration\ConfigurationRequest;
use App\Models\Configuration;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ConfigurationController extends Controller
{
    public function __construct(
        private ImageUploadService $imageUploadService
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Configuration::getAllAsArray(),
        ]);
    }

    public function update(ConfigurationRequest $request): JsonResponse
    {
        foreach ($request->configurations as $config) {
            Configuration::setValue($config['key'], $config['value'] ?? '');
        }

        return response()->json([
            'message' => 'Konfigurasi berhasil diupdate.',
            'data' => Configuration::getAllAsArray(),
        ]);
    }

    public function uploadLogo(Request $request): JsonResponse
    {
        $request->validate([
            'logo' => 'required|image|mimes:png,jpg,jpeg,svg|max:2048',
        ]);

        $oldLogo = Configuration::getValue('logo');
        
        $path = $this->imageUploadService->upload(
            $request->file('logo'),
            'site',
            $oldLogo
        );

        Configuration::setValue('logo', $path);

        return response()->json([
            'message' => 'Logo berhasil diupload.',
            'data' => ['logo_url' => '/storage/' . $path],
        ]);
    }

    public function uploadHeroImage(Request $request): JsonResponse
    {
        $request->validate([
            'hero_image' => 'required|image|mimes:png,jpg,jpeg,webp|max:5120',
        ]);

        $oldHero = Configuration::getValue('hero_image');

        $path = $this->imageUploadService->upload(
            $request->file('hero_image'),
            'site',
            $oldHero
        );

        Configuration::setValue('hero_image', $path);

        return response()->json([
            'message' => 'Gambar hero berhasil diupload.',
            'data' => ['hero_image_url' => '/storage/' . $path],
        ]);
    }
}