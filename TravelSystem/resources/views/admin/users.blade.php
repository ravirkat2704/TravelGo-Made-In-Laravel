@extends('admin.layout')

@section('content')

<div class="p-6">

    <h1 class="text-2xl font-bold mb-6">Users Management 👤</h1>

    <div class="bg-white shadow rounded-xl overflow-hidden">

        <table class="w-full text-left">

            <thead class="bg-gray-100 text-sm">
                <tr>
                    <th class="p-3">ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

            @foreach($users as $u)
            <tr class="border-t hover:bg-gray-50">

                <td class="p-3 font-semibold">{{ $u->id }}</td>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->phone ?? '-' }}</td>

                <td>
                    <a href="/admin/delete-user/{{ $u->id }}"
                       class="bg-red-500 text-white px-3 py-1 rounded text-sm"
                       onclick="return confirm('Delete user?')">
                       Delete
                    </a>
                </td>

            </tr>
            @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection