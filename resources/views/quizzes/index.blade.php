<x-app-layout>
    <div class="bg-white rounded-lg shadow">
        <!-- Header -->
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h1 class="text-3xl font-bold text-gray-900">{{ auth()->user()->isTeacher() ? 'My Quizzes' : 'Available Quizzes' }}</h1>

            @if (auth()->user()->isTeacher())
                <a href="{{ route('quizzes.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                    Create New Quiz
                </a>
            @endif
        </div>

        <!-- Search Bar -->
        <div class="px-6 py-4 border-b border-gray-200">
            <form method="GET" class="flex gap-4">
                <input type="text" name="search" placeholder="Search quizzes..." value="{{ request('search') }}"
                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                    Search
                </button>
            </form>
        </div>

        <!-- Quizzes Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6">
            @forelse ($quizzes as $quiz)
                <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $quiz->title }}</h3>
                    <p class="text-gray-600 mb-4">{{ Str::limit($quiz->description, 100) }}</p>

                    <div class="space-y-2 mb-4 text-sm text-gray-500">
                        <p>📚 Questions: {{ $quiz->questionCount() }}</p>
                        <p>⏱️ Duration: {{ $quiz->duration }} mins</p>
                        <p>🎯 Passing Score: {{ $quiz->passing_score }}%</p>
                    </div>

                    <div class="flex gap-2">
                        @if (auth()->user()->isTeacher() && $quiz->teacher_id === auth()->id())
                            <a href="{{ route('quizzes.edit', $quiz) }}" class="flex-1 bg-blue-600 text-white text-center px-3 py-2 rounded hover:bg-blue-700">
                                Edit
                            </a>
                            <form action="{{ route('quizzes.destroy', $quiz) }}" method="POST" class="flex-1">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Delete this quiz?')" class="w-full bg-red-600 text-white px-3 py-2 rounded hover:bg-red-700">
                                    Delete
                                </button>
                            </form>
                        @else
                            <a href="{{ route('attempts.start', $quiz) }}" class="flex-1 bg-green-600 text-white text-center px-3 py-2 rounded hover:bg-green-700">
                                Take Quiz
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12">
                    <p class="text-gray-500 text-lg">No quizzes available yet.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $quizzes->links() }}
        </div>
    </div>
</x-app-layout>