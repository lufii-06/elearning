<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    /**
     * Display a listing of packages (API).
     */
    public function index()
    {
        $packages = Package::withCount('materials')
            ->orderBy('sort_order')
            ->get();

        return response()->json($packages);
    }

    /**
     * Display the specified package along with its materials (API).
     */
    public function show($id)
    {
        $package = Package::with('materials')->find($id);

        if (!$package) {
            return response()->json(['message' => 'Paket tidak ditemukan'], 404);
        }

        return response()->json($package);
    }
}
