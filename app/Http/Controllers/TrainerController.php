<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trainer;
use Illuminate\Support\Facades\Storage;

class TrainerController extends Controller
{
    /**
     * Display a listing of trainers (Admin only)
     */
    public function index()
    {
        $trainers = Trainer::all();
        return view('admin.trainer', compact('trainers'));
    }

    /**
     * Store a newly created trainer in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:18|max:100',
            'gender' => 'required|string|max:20',
            'specialization' => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'email' => 'required|email|unique:trainers,email',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(storage_path('app/public/trainers'), $imageName);
        }

        Trainer::create([
            'name' => $request->name,
            'age' => $request->age,
            'gender' => $request->gender,
            'specialization' => $request->specialization,
            'contact_number' => $request->contact_number,
            'email' => $request->email,
            'image' => $imageName,
        ]);

        return redirect()->back()->with('success', 'Trainer added successfully!');
    }

    /**
     * Show the form for editing the specified trainer.
     */
    public function edit($id)
    {
        $trainer = Trainer::findOrFail($id);
        return response()->json($trainer);
    }

    /**
     * Update the specified trainer in storage.
     */
    public function update(Request $request, $id)
    {
        $trainer = Trainer::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:18|max:100',
            'gender' => 'required|string|max:20',
            'specialization' => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'email' => 'required|email|unique:trainers,email,' . $trainer->id,
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $imageName = $trainer->image;

        if ($request->hasFile('image')) {
            if ($trainer->image && file_exists(storage_path('app/public/trainers/' . $trainer->image))) {
                unlink(storage_path('app/public/trainers/' . $trainer->image));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(storage_path('app/public/trainers'), $imageName);
        }

        $trainer->update([
            'name' => $request->name,
            'age' => $request->age,
            'gender' => $request->gender,
            'specialization' => $request->specialization,
            'contact_number' => $request->contact_number,
            'email' => $request->email,
            'image' => $imageName,
        ]);

        return redirect()->back()->with('success', 'Trainer updated successfully!');
    }

    /**
     * Remove the specified trainer from storage.
     */
    public function destroy($id)
    {
        $trainer = Trainer::findOrFail($id);

        if ($trainer->image && file_exists(storage_path('app/public/trainers/' . $trainer->image))) {
            unlink(storage_path('app/public/trainers/' . $trainer->image));
        }

        $trainer->delete();

        return redirect()->back()->with('success', 'Trainer deleted successfully!');
    }
}
