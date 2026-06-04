@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 py-10">
    <div class="max-w-7xl mx-auto px-4">

        <!-- Welcome Card -->
        <div class="bg-white shadow-lg rounded-lg p-6 mb-6">
            <h1 class="text-3xl font-bold text-blue-700">
                Welcome, {{ auth()->user()->name }}!
            </h1>

            <p class="text-gray-600 mt-2">
                Role: <strong>{{ ucfirst(auth()->user()->role) }}</strong>
            </p>
        </div>

        <!-- Dashboard Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Profile -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-bold mb-2">
                    <i class="fas fa-user text-blue-600"></i>
                    My Profile
                </h2>

                <p class="text-gray-600 mb-4">
                    Update your account information.
                </p>

                <a href="{{ route('profile.edit') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Open Profile
                </a>
            </div>

            <!-- Teacher -->
            @if(auth()->user()->role === 'teacher')
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-bold mb-2">
                    <i class="fas fa-book text-green-600"></i>
                    My Quizzes
                </h2>

                <p class="text-gray-600 mb-4">
                    Create and manage quizzes.
                </p>

                <a href="{{ route('quizzes.index') }}"
                   class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    View Quizzes
                </a>
            </div>
            @endif

            <!-- Student -->
            @if(auth()->user()->role === 'student')
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-bold mb-2">
                    <i class="fas fa-graduation-cap text-purple-600"></i>
                    Available Quizzes
                </h2>

                <p class="text-gray-600 mb-4">
                    Take quizzes and view results.
                </p>

                <a href="{{ route('quizzes.available') }}"
                   class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">
                    Start Quiz
                </a>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection