<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMaterialRequest;
use App\Http\Requests\UpdateMaterialRequest;
use App\Models\Category;
use App\Models\Material;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MaterialController extends Controller
{
    public function index()
    {
        $materials = Material::with('category')->latest()->paginate(10);
        return view('admin.materials.index', compact('materials'));
    }

    public function create()
    {
        return view('admin.materials.create', ['categories' => Category::orderBy('name')->get()]);
    }

    public function store(StoreMaterialRequest $request)
    {
        $file = $request->file('file');
        $path = $file->store('materials');

        $cover = $request->hasFile('cover')
            ? $request->file('cover')->store('covers', 'public')
            : null;

        Material::create([
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'slug'        => Str::slug($request->title) . '-' . Str::lower(Str::random(5)),
            'description' => $request->description,
            'file_path'   => $path,
            'file_type'   => strtolower($file->getClientOriginalExtension()),
            'cover'       => $cover,
            'password'    => Hash::make($request->password),
        ]);

        return redirect()->route('admin.materials.index')->with('success', 'Materi berhasil ditambahkan.');
    }

    public function edit(Material $material)
    {
        return view('admin.materials.edit', [
            'material'   => $material,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateMaterialRequest $request, Material $material)
    {
        $data = $request->only('category_id', 'title', 'description');

        if ($request->hasFile('file')) {
            Storage::delete($material->file_path);
            $file = $request->file('file');
            $data['file_path'] = $file->store('materials');
            $data['file_type'] = strtolower($file->getClientOriginalExtension());
        }

        if ($request->hasFile('cover')) {
            if ($material->cover) {
                Storage::disk('public')->delete($material->cover);
            }
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $material->update($data);

        return redirect()->route('admin.materials.index')->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(Material $material)
    {
        Storage::delete($material->file_path);

        if ($material->cover) {
            Storage::disk('public')->delete($material->cover);
        }

        $material->delete();

        return back()->with('success', 'Materi berhasil dihapus.');
    }

    public function preview(Material $material)
    {
        return view('admin.materials.preview', compact('material'));
    }

    public function file(Material $material)
    {
        return Storage::response($material->file_path);
    }
}