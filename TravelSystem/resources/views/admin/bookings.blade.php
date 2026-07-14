@extends('admin.layout')

@section('content')

<div class="p-6">

    <h1 class="text-2xl font-bold mb-6">Bookings Management 📦</h1>

    <div class="card overflow-hidden">

        <table class="w-full text-left">

            <thead class="bg-gray-100 text-sm">
                <tr>
                    <th class="p-3">#</th>
                    <th>User</th>
                    <th>Package</th>
                    <th>Date</th>
                    <th>Persons</th>
                    <th>Total</th>
                    <th>Status / Actions</th>
                </tr>
            </thead>

            <tbody>

            @foreach($bookings as $b)
            <tr class="table-row border-t">

                <td class="p-3 font-semibold">{{ $b->id }}</td>
                <td>{{ $b->user->name }}</td>
                <td>{{ $b->package->title }}</td>
                <td>{{ $b->travel_date }}</td>
                <td>{{ $b->persons }}</td>

                <td class="font-bold text-orange-500">
                    ₹{{ $b->total_price }}
                </td>

                <td class="p-3">

                    
                    <div class="mb-2">
                        <span class="badge
                            {{ $b->status == 'Confirmed' ? 'badge-green' :
                               ($b->status == 'Cancelled' ? 'badge-red' : 'badge-yellow') }}">
                            {{ $b->status }}
                        </span>
                    </div>

                    
                    <div class="flex gap-2 flex-wrap">

                        @if($b->status == 'Pending')
                            <a href="/admin/approve-booking/{{ $b->id }}" class="btn btn-green text-xs">Approve</a>
                            <a href="/admin/reject-booking/{{ $b->id }}" class="btn btn-red text-xs">Reject</a>
                        @endif

                        @if($b->status == 'Confirmed')
                            <a href="/admin/cancel-booking/{{ $b->id }}" class="btn btn-red text-xs">Cancel</a>
                        @endif

                        @if($b->status == 'Cancelled' && $b->refund_status == 'Pending')
                            <a href="/admin/process-refund/{{ $b->id }}" class="btn btn-blue text-xs">Refund</a>
                        @endif

                    </div>

                    @if($b->status == 'Cancelled')
                        <p class="text-xs mt-2 text-gray-500">
                            Refund: ₹{{ $b->refund_amount }} | {{ $b->refund_status }}
                        </p>
                    @endif

                </td>

            </tr>
            @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection