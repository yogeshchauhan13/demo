@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded shadow">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">User Details</h2>
        <div class="space-x-2">
            <a href="{{ route('users.edit', $user->id) }}" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">
                Edit
            </a>
            <a href="{{ route('users.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                Back
            </a>
        </div>
    </div>

    <div class="border-t border-gray-200 pt-4">
        <div class="grid grid-cols-3 gap-4 mb-4">
            <div class="text-sm font-bold text-gray-700">ID</div>
            <div class="col-span-2 text-gray-900">{{ $user->id }}</div>
        </div>
        <div class="grid grid-cols-3 gap-4 mb-4">
            <div class="text-sm font-bold text-gray-700">Name</div>
            <div class="col-span-2 text-gray-900">{{ $user->name }}</div>
        </div>
        <div class="grid grid-cols-3 gap-4 mb-4">
            <div class="text-sm font-bold text-gray-700">Email</div>
            <div class="col-span-2 text-gray-900">{{ $user->email }}</div>
        </div>
        <div class="grid grid-cols-3 gap-4 mb-4">
            <div class="text-sm font-bold text-gray-700">Created At</div>
            <div class="col-span-2 text-gray-900">{{ $user->created_at ? $user->created_at->format('M d, Y H:i:s') : 'N/A' }}</div>
        </div>
        <div class="grid grid-cols-3 gap-4 mb-4">
            <div class="text-sm font-bold text-gray-700">Updated At</div>
            <div class="col-span-2 text-gray-900">{{ $user->updated_at ? $user->updated_at->format('M d, Y H:i:s') : 'N/A' }}</div>
        </div>
    </div>
</div>
@endsection
