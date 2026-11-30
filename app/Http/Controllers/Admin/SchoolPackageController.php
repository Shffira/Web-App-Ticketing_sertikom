<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolPackage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SchoolPackageController extends Controller
{
    public function index()
    {
        return view('admin.packages.index', ['packages' => SchoolPackage::latest()->paginate(10)]);
    }

    public function create()
    {
        return view('admin.packages.form', [
            'package' => new SchoolPackage(['is_active' => true, 'min_participants' => 20]),
        ]);
    }

    public function store(Request $request)
    {
        SchoolPackage::create($this->validated($request));

        return redirect()->route('admin.packages.index')->with('success', 'Paket wisata berhasil ditambahkan.');
    }

    public function edit(SchoolPackage $package)
    {
        return view('admin.packages.form', compact('package'));
    }

    public function update(Request $request, SchoolPackage $package)
    {
        $package->update($this->validated($request, $package));

        return redirect()->route('admin.packages.index')->with('success', 'Paket wisata berhasil diperbarui.');
    }

    public function destroy(SchoolPackage $package)
    {
        if ($package->applications()->exists() || $package->orderItems()->exists()) {
            $package->update(['is_active' => false]);

            return back()->with('success', 'Paket sudah dipakai pengajuan, jadi dinonaktifkan dan tidak dihapus.');
        }

        $package->delete();

        return back()->with('success', 'Paket wisata berhasil dihapus.');
    }

    private function validated(Request $request, ?SchoolPackage $package = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('school_packages', 'name')->ignore($package?->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'price_per_person' => ['required', 'integer', 'min:0', 'max:100000000'],
            'min_participants' => ['required', 'integer', 'min:1', 'max:10000'],
            'facilities' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
