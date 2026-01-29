<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Studio;
use App\Models\User;

class StudioController extends Controller
{
    public function index()
    {
        $studios = Studio::with('owner')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.studios.index', compact('studios'));
    }

    public function create()
    {
        $users = User::where('role', 'studio')->get();
        return view('admin.studios.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'owner_id' => 'required|exists:users,id',
            'email' => 'required|string|email|max:255',
            'phone_number' => 'required|string|max:20',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('studios/logos', 'public');
        }

        Studio::create([
            'name' => $request->name,
            'owner_id' => $request->owner_id,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'logo' => $logoPath,
        ]);

        return redirect()->route('admin.studios.index')
            ->with('success', 'Studio created successfully.');
    }

    public function show(Studio $studio)
    {
        $studio->load(['owner', 'movies.category', 'movies.movieParts']);
        return view('admin.studios.show', compact('studio'));
    }

    public function edit(Studio $studio)
    {
        $users = User::where('role', 'studio')->get();
        return view('admin.studios.edit', compact('studio', 'users'));
    }

    public function update(Request $request, Studio $studio)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'owner_id' => 'required|exists:users,id',
            'email' => 'required|string|email|max:255',
            'phone_number' => 'required|string|max:20',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $updateData = [
            'name' => $request->name,
            'owner_id' => $request->owner_id,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
        ];

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($studio->logo) {
                $oldLogoPath = storage_path('app/public/' . $studio->logo);
                if (file_exists($oldLogoPath)) {
                    unlink($oldLogoPath);
                }
            }
            $updateData['logo'] = $request->file('logo')->store('studios/logos', 'public');
        }

        $studio->update($updateData);

        return redirect()->route('admin.studios.index')
            ->with('success', 'Studio updated successfully.');
    }

    public function destroy(Studio $studio)
    {
        // Check if studio has movies
        if ($studio->movies()->count() > 0) {
            return redirect()->route('admin.studios.index')
                ->with('error', 'Cannot delete studio. It has associated movies.');
        }

        $studio->delete();

        return redirect()->route('admin.studios.index')
            ->with('success', 'Studio deleted successfully.');
    }
}
