<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    $packages = \App\Models\Package::latest()->get();
    return view('user.home', compact('packages'));
     // dd($packages); // DEBUG

    }
    public function allPackages(Request $request)
{
    $query = Package::query();

    // PRICE FILTER
    if ($request->price == 'low') {
        $query->where('price', '<', 10000);
    }

    if ($request->price == 'high') {
        $query->where('price', '>=', 10000);
    }

    // DURATION FILTER
    if ($request->duration == 'short') {
        $query->where('duration', '<', 5);
    }

    if ($request->duration == 'long') {
        $query->where('duration', '>=', 5);
    }

    $packages = $query->get();

    return view('user.packages', compact('packages'));
}
    
    public function show($id)
{
    $package = \App\Models\Package::findOrFail($id);

    return view('user.package_details', compact('package'));
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    $package = \App\Models\Package::findOrFail($request->package_id);
    $subtotal = $package->price * $request->persons;
    $gst = $subtotal * 0.05;
    $total = $subtotal + $gst;

    $booking = \App\Models\Booking::create([
        'user_id' => auth()->id(),
        'package_id' => $package->id,
        'travel_date' => $request->travel_date,
        'persons' => $request->persons,
        'total_price' => $total,
        'status' => 'Pending'
    ]);

    return redirect('/payment/'.$booking->id);

    }

    /**
     * Display the specified resource.
     */
    // public function show(Package $package)
    // {
    //     //
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Package $package)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function updatePackage(Request $request, $id)
{
    $package = Package::findOrFail($id);

    $images = $package->images ?? [];

    if ($request->hasFile('images')) {

        foreach ($request->file('images') as $img) {

            $name = time().'_'.$img->getClientOriginalName();
            $img->move(public_path('uploads'), $name);

            $images[] = 'uploads/'.$name;
        }
    }

    $package->update([
        'title' => $request->title,
        'location' => $request->location,
        'price' => $request->price,
        'duration' => $request->duration,
        'description' => $request->description,
        'images' => $images
    ]);

    return back()->with('success','Updated');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Package $package)
    {
        //
    }
    
}
