<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\VerifyMaterialPasswordRequest;
use App\Models\Category;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class MaterialAccessController extends Controller
{
    public function index(Request $request)
    {
        $query = Material::with('category')->where('is_published', true);

        if ($request->filled('kategori')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->kategori));
        }

        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        return view('frontend.materials.index', [
            'materials'  => $query->latest()->paginate(12)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
            'active'     => $request->kategori,
            'search'     => $request->q,
        ]);
    }

    public function password(Material $material)
    {
        abort_unless($material->is_published, 404);

        if (session("material_access.{$material->id}")) {
            return redirect()->route('materials.show', $material);
        }

        return view('frontend.materials.password', compact('material'));
    }

    public function verify(VerifyMaterialPasswordRequest $request, Material $material)
    {
        abort_unless($material->is_published, 404);

        if (!Hash::check($request->password, $material->password)) {
            return back()->withErrors(['password' => 'Password salah. Coba lagi.']);
        }

        session()->put("material_access.{$material->id}", true);

        return redirect()->route('materials.show', $material);
    }

    public function show(Material $material)
    {
        abort_unless($material->is_published, 404);

        if (!session("material_access.{$material->id}")) {
            return redirect()->route('materials.password', $material);
        }

        return view('frontend.materials.show', compact('material'));
    }

    public function file(Material $material)
    {
        abort_unless($material->is_published, 404);
        abort_unless(session("material_access.{$material->id}"), 403);

        // Hanya boleh dimuat sebagai bagian halaman (iframe/video), bukan dibuka langsung lewat URL
        $dest = request()->header('Sec-Fetch-Dest');
        if ($dest && !in_array($dest, ['iframe', 'video', 'embed', 'object'])) {
            abort(403);
        }

        return Storage::response($material->file_path, null, [
            'Content-Disposition'    => 'inline',
            'Cache-Control'          => 'no-store, private',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}