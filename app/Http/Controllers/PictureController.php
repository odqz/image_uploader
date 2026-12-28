<?php

namespace App\Http\Controllers;

use App\Models\Picture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PictureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pictures.index', ['pictures' => Picture::all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pictures.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $pic_path = $request->file('pic_image')->store('vagabond', 'public');

        $picture = Picture::create([
            'pic_name' => $request->pic_name,
            'user_id' => fake()->numberBetween(1, 2),
            'pic_path' => $pic_path,
            'pic_status' => $request->pic_status,
            'pic_create_date' => date('Y-m-d'),
        ]);

        return redirect()->route('pictures.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Picture $picture)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Picture $picture)
    {
        return view('pictures.edit', ['picture' => $picture]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Picture $picture)
    {
        if ($request->file('pic_image')) {
            Storage::disk('public')->delete($picture->pic_path);
        
            $pic_path = $request->file('pic_image')->store('vagabond', 'public');

            $picture->update([
                'pic_path' => $pic_path,
            ]);
        }

        $picture->update([
            'pic_name' => $request->pic_name,
            'user_id' => fake()->numberBetween(1, 2),
            'pic_status' => $request->pic_status
        ]);

        return redirect()->route('pictures.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Picture $picture)
    {
        Storage::disk('public')->delete($picture->pic_path);

        $picture->delete();

        return redirect()->route('pictures.index');
    }
}
