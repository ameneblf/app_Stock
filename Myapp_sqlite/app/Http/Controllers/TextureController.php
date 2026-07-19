<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Texture;
use Illuminate\Http\Request;

class TextureController extends Controller
{
    public function index()
    {
        $textures = Texture::latest()->get();
        return view('textures.index', compact('textures'));
    }

    public function create()
    {
        return view('textures.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:textures,name',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        Texture::create([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status === 'active' ? 1 : 0,
        ]);

        return redirect()->route('textures.index')
            ->with('success', __('app.texture_created'));
    }

    public function edit(Texture $texture)
    {
        return view('textures.edit', compact('texture'));
    }

    public function update(Request $request, Texture $texture)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:textures,name,' . $texture->id,
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $texture->update([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status === 'active' ? 1 : 0,
        ]);

        return redirect()->route('textures.index')
            ->with('success', __('app.texture_updated'));
    }

    public function destroy(Texture $texture)
    {
        Product::where('texture_id', $texture->id)->update(['texture_id' => null]);
        $texture->delete();

        return redirect()->route('textures.index')
            ->with('success', __('app.texture_deleted'));
    }
}
