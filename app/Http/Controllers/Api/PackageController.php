<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PackageResource;
use App\Models\Package;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PackageController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $packages = Package::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with('media')
            ->get();

        return PackageResource::collection($packages);
    }

    public function show(string $id): PackageResource
    {
        $package = Package::query()
            ->where('is_active', true)
            ->with('media')
            ->findOrFail($id);

        return new PackageResource($package);
    }
}
