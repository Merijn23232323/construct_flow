<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Site;

class SitesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          $sites = Site::all(); 
          return view('Sites.site', compact('sites'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view("Sites.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validated = $request->validate([
        'site_code' => 'required|unique:sites,site_code|max:255',
        'name'      => 'required|max:255',
        'city'      => 'required|max:255',
        'country'   => 'required|size:2', // ISO 2-letter code
    ]);

    // Maak een nieuwe site aan
    Site::create($validated);

    // Redirect naar de lijstpagina met succesbericht
    return redirect()->route('sites.index')->with('success', 'Site succesvol toegevoegd!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
{
    $site = Site::findOrFail($id);
    return view('Sites.edit', compact('site'));
}

public function update(Request $request, string $id)
{
    $validated = $request->validate([
        'site_code' => 'required|max:255|unique:sites,site_code,' . $id,
        'name'      => 'required|max:255',
        'city'      => 'required|max:255',
        'country'   => 'required|size:2',
    ]);

    $site = Site::findOrFail($id);
    $site->update($validated);

    return redirect()->route('sites.index')->with('success', 'Site succesvol aangepast!');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       $site = Site::findOrFail($id);
    $site->delete();
    return redirect()->route('sites.index')->with('success', 'Site succesvol verwijderd!');
    }
}
