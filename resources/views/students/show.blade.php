
@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-md p-8">

        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Student Details</h1>
            <span class="bg-indigo-100 text-indigo-700 text-sm px-3 py-1 rounded-full">
                Student
            </span>
        </div>

        <div class="border-b border-gray-200 pb-5 mb-5">
            <h2 class="text-2xl font-semibold text-indigo-600">
                {{ $student->name }}
            </h2>
        </div>

        <div class="space-y-5">
            <div>
                <p class="text-sm text-gray-500 font-medium">Email</p>
                <p class="text-gray-800 mt-1">{{ $student->email }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500 font-medium">Phone</p>
                <p class="text-gray-800 mt-1">{{ $student->phone ?: 'Not provided' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500 font-medium">Address</p>
                <p class="text-gray-800 mt-1">{{ $student->address ?: 'Not provided' }}</p>
            </div>
        </div>

        <div class="flex gap-3 mt-8 pt-5 border-t border-gray-200">
            <a href="{{ url('/students/' . $student->id . '/edit') }}"
                class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                Edit Student
            </a>

            <a href="{{ url('/students') }}"
                class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-300 transition">
                Back to Students
            </a>
        </div>

    </div>
</div>
@endsection
