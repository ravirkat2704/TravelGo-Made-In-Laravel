<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Package;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    
    public function create($id)
    {
        $package = Package::findOrFail($id);
        return view('user.booking', compact('package'));
    }

    
    public function store(Request $request)
    {
        $package = Package::findOrFail($request->package_id);

        $subtotal = $package->price * $request->persons;
        $gst = $subtotal * 0.05;
        $total = $subtotal + $gst;

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'package_id' => $package->id,
            'travel_date' => $request->travel_date,
            'persons' => $request->persons,
            'total_price' => $total,
            'status' => 'Pending'
        ]);

        return redirect('/payment/'.$booking->id);
    }

    
    public function payment($id)
    {
        $booking = Booking::with('package')->findOrFail($id);
        return view('user.payment', compact('booking'));
    }

   
    public function paymentSuccess($id)
    {
        $booking = Booking::findOrFail($id);

        $booking->status = 'Confirmed';
        $booking->save();

        return redirect('/invoice/'.$booking->id);
    }


    public function invoice($id)
    {
        $booking = Booking::with('package','user')->findOrFail($id);
        return view('user.invoice', compact('booking'));
    }

    
    public function index()
    {
        $bookings = Booking::with('package')
                    ->where('user_id', Auth::id())
                    ->latest()
                    ->get();

        return view('user.my_bookings', compact('bookings'));
    }
    
    public function cancelBooking($id)
    {
        $booking = Booking::findOrFail($id);

        if ($booking->user_id != auth()->id()) {
            return back();
        }


        $deduction = 600 * $booking->persons;
        $refund = $booking->total_price - $deduction;

        $booking->status = 'Cancelled';
        $booking->refund_amount = $refund;
        $booking->refund_status = 'Pending';

        $booking->save();

        return back()->with('success','Booking cancelled');
    }
}