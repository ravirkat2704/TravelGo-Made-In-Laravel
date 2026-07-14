<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\Booking;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalBookings = Booking::count();
        $revenue = Booking::where('status','Confirmed')->sum('total_price');
        $users = User::count();

        return view('admin.dashboard', compact('totalBookings','revenue','users'));
    }


    public function packages()
    {
        $packages = Package::latest()->get();
        return view('admin.packages', compact('packages'));
    }

    public function createPackage()
    {
        return view('admin.add_package');
    }

public function updatePackage(Request $request, $id)
{
    $package = \App\Models\Package::findOrFail($id);

    $images = [];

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
        'itinerary' => $request->itinerary,
        'image1' => $images[0] ?? $package->image1,
        'image2' => $images[1] ?? $package->image2,
    ]);

    return redirect('/admin/packages')->with('success', 'Package Updated Successfully ✅');
}

    public function deletePackage($id)
    {
        Package::findOrFail($id)->delete();
        return back();
    }

   
    public function bookings()
    {
        $bookings = \App\Models\Booking::with('user','package')->latest()->get();
    return view('admin.bookings', compact('bookings'));
    }

    
    public function users()
    {
        $users = \App\Models\User::where('is_admin',0)->get();
    return view('admin.users', compact('users'));
    }

    public function deleteUser($id)
    {
        \App\Models\User::findOrFail($id)->delete();
    return back()->with('success','User deleted');
    }

    public function editPackage($id)
    {
    $package = \App\Models\Package::findOrFail($id);
    return view('admin.edit_package', compact('package'));
    }

    public function approveBooking($id)
    {
        $booking = Booking::findOrFail($id);

        $booking->status = 'Confirmed';
        $booking->save();

        return back()->with('success','Booking approved');
    }


    public function rejectBooking($id)
    {
        $booking = Booking::findOrFail($id);

        $booking->status = 'Cancelled';
        $booking->refund_status = 'Pending';
        $booking->save();

        return back()->with('success','Booking rejected');
    }


    public function cancelBookingAdmin($id)
    {
        $booking = Booking::findOrFail($id);

        $deduction = 600 * $booking->persons;
        $refund = $booking->total_price - $deduction;

        $booking->status = 'Cancelled';
        $booking->refund_amount = $refund;
        $booking->refund_status = 'Pending';

        $booking->save();

        return back();
    }


    public function processRefund($id)
    {
        $booking = Booking::findOrFail($id);

        $booking->refund_status = 'Processed';
        $booking->save();

        return back()->with('success','Refund processed');
    }
    public function storePackage(Request $request)
    {
        try {

            $images = [];

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $img) {
                    $name = time().'_'.$img->getClientOriginalName();
                    $img->move(public_path('uploads'), $name);
                    $images[] = 'uploads/'.$name;
                }
            }

            $package = \App\Models\Package::create([
                'title' => $request->title,
                'location' => $request->location,
                'price' => $request->price,
                'duration' => $request->duration,
                'description' => $request->description,
                'itinerary' => $request->itinerary,
                'image1' => $images[0] ?? null,
                'image2' => $images[1] ?? null,
            ]);

            return redirect('/admin/packages')->with('success', 'Package Added Successfully');

        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }
}