<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partner;
use Illuminate\Support\Facades\Storage;

class PartnerController extends Controller
{
    public function index(Request $request)
{
    $query = Partner::query();

    // SEARCH
    if ($request->search) {

        $query->where('name', 'LIKE', '%' . $request->search . '%');

    }

    $partners = $query->latest()->get();

    return view('admin.partners.index', compact('partners'));
}

    public function create()
    {
        return view('admin.partners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'logo_url' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $path = null;

        if ($request->hasFile('logo_url')) {

            $path = $request->file('logo_url')
                            ->store('partners', 'public');
        }

        Partner::create([
            'name' => $request->name,
            'logo_url' => $path,
        ]);

        return redirect()
            ->route('admin.partner.index')
            ->with('success', 'Partner berhasil ditambahkan');
    }

    public function edit($id)
    {
        $partner = Partner::findOrFail($id);

        return view('admin.partners.edit', compact('partner'));
    }

    public function update(Request $request, $id)
    {
        $partner = Partner::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'logo_url' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $data = [
            'name' => $request->name,
        ];

        // upload logo baru
        if ($request->hasFile('logo_url')) {

            // hapus logo lama
            if (
                $partner->logo_url &&
                Storage::disk('public')->exists($partner->logo_url)
            ) {
                Storage::disk('public')->delete($partner->logo_url);
            }

            $path = $request->file('logo_url')
                            ->store('partners', 'public');

            $data['logo_url'] = $path;
        }

        $partner->update($data);

        return redirect()
            ->route('admin.partner.index')
            ->with('success', 'Partner berhasil diupdate');
    }

    public function destroy($id)
    {
        $partner = Partner::findOrFail($id);

        // hapus logo
        if (
            $partner->logo_url &&
            Storage::disk('public')->exists($partner->logo_url)
        ) {
            Storage::disk('public')->delete($partner->logo_url);
        }

        $partner->delete();

        return redirect()
            ->route('admin.partner.index')
            ->with('success', 'Partner berhasil dihapus');
    }
}