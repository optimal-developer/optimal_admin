<?php

namespace App\Http\Controllers;

use App\Models\HkiPricingPackage;
use App\Models\HkiRegistration;
use App\Models\Payment;
use Illuminate\Http\Request;

class HkiPricingPackageController extends Controller
{
    public function index()
    {
        $packages = HkiPricingPackage::with('features')->get();

        $formattedPackages = $packages->map(function ($package) {
            // Hardcode color based on package name for now
            $color = 'blue';
            if (strtolower($package->name) === 'express') {
                $color = 'purple';
            }

            return [
                'id' => $package->id,
                'name' => $package->name,
                'description' => $package->description,
                'price' => number_format($package->price, 0, ',', '.'),
                'icon' => $package->icon,
                'color' => $package->color ?? $color,
                'deliveryTime' => $package->duration_days . ' Hari' . ($package->duration_days > 1 ? ' Kerja' : ''),
                'features' => $package->features->map(function ($feature) {
                    $value = $feature->pivot->feature_value;
                    if ($value === 'Termasuk') {
                        return $feature->feature_name;
                    }
                    if ($feature->feature_code === 'PROSES_KERJA') {
                        return 'Proses ' . $value;
                    }
                    return $feature->feature_name . ' ' . $value;
                })->toArray(),
                'popular' => (bool)$package->is_popular,
            ];
        });

        return response()->json($formattedPackages);
    }

    public function show(Request $request)
    {
        $id = $request->param('id');
        $package = HkiPricingPackage::with('features')->find($id);

        if (!$package) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }
        $color = 'blue';
        if (strtolower($package->name) === 'express') {
            $color = 'purple';
        }
        return response()->json([
            'id' => $package->id,
            'name' => $package->name,
            'description' => $package->description,
            'price' => number_format($package->price, 0, ',', '.'),
            'icon' => $package->icon,
            'color' => $package->color ?? $color,
            'deliveryTime' => $package->duration_days . ' Hari' . ($package->duration_days > 1 ? ' Kerja' : ''),
            'features' => $package->features->map(function ($feature) {
                $value = $feature->pivot->feature_value;
                if ($value === 'Termasuk') {
                    return $feature->feature_name;
                }
                if ($feature->feature_code === 'PROSES_KERJA') {
                    return 'Proses ' . $value;
                }
                return $feature->feature_name . ' ' . $value;
            })->toArray(),
            'popular' => (bool)$package->is_popular,
        ]);
    }

    
}
