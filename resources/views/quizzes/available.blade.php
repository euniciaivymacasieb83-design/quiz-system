@extends('layouts.app')

@section('content')
<div class="container mx-auto py-8">
    <h1 class="text-3xl font-bold mb-6">
        Available Quizzes
    </h1>

    @forelse($quizzes as $quiz)
        <div class="bg-white shadow rounded-lg p-4 mb-4">
            <h2 class="text-xl font-semibold">{{ $quiz->title }}</h2>
            <p>{{ $quiz->description }}</p>

            <a href="{{ route('attempts.start', $quiz) }}"
               class="inline-block mt-3 bg-blue-600 text-white px-4 py-2 rounded">
                Take Quiz
            </a>
        </div>
    @empty
        <p>No available quizzes.</p>
    @endforelse
</div>
@endsection