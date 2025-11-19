<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Packages; // Import the Package model
use App\Http\Resources\PackageResource; // Import the PackageResource
use Illuminate\Http\Request;

class PackageController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show(Packages $package)
    {
        return new PackageResource($package);
    }
}
