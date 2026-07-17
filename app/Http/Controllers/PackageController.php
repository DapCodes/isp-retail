<?php

namespace App\Http\Controllers;

use App\Models\InternetPackage;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = InternetPackage::latest()->paginate(15);

        return view('packages.index', compact('packages'));
    }

    public function create()
    {
        return view('packages.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'package_name' => 'required|string|max:255',
            'download_speed' => 'required|integer|min:1',
            'upload_speed' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'radius_profile' => 'nullable|string|max:255',
        ]);

        InternetPackage::create($validated);

        return redirect()->route('packages.index')->with('success', 'Paket berhasil ditambahkan.');
    }

    public function show(InternetPackage $package)
    {
        $package->loadCount('services');

        return view('packages.show', compact('package'));
    }

    public function edit(InternetPackage $package)
    {
        return view('packages.edit', compact('package'));
    }

    public function update(Request $request, InternetPackage $package)
    {
        $validated = $request->validate([
            'package_name' => 'required|string|max:255',
            'download_speed' => 'required|integer|min:1',
            'upload_speed' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'radius_profile' => 'nullable|string|max:255',
        ]);

        $package->update($validated);

        return redirect()->route('packages.index')->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(InternetPackage $package)
    {
        $package->delete();

        return redirect()->route('packages.index')->with('success', 'Paket berhasil dihapus.');
    }
}
