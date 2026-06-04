<x-app-layout>
    <div class="space-y-6">
        <!-- Quiz Header -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $quiz->title }}</h1>
                    <p class="text-gray-600 mt-2">by {{ $quiz->teacher->name }}</p>
                </div>
                @if (auth()->user()->isTeacher() && $quiz->teacher_id === auth()->id())
                    <div class="flex gap-2">
                        <a href="{{ route('quizzes.edit', $quiz) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Edit
                        </a>
                        @if ($quiz->is_published)
                            <form action="{{ route('quizzes.unpublish', $quiz) }}" method="POST" class="inline">
                                @csrf
                                <button class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">Unpublish</button>
                            </form>
                        @else
                            <form action="{{ route('quizzes.publish', $quiz) }}" method="POST" class="inline">
                                @csrf
                                <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Publish</button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>

            <p class="text-gray-700 mb-4">{{ $quiz->description }}</p>

            <div class="grid grid-cols-4 gap-4 text-center">
                <div class="bg-gray-50 p-4 rounded">
                    <div class="text-2xl font-bold text-indigo-600">{{ $quiz->questionCount() }}</div>
                    <div class="text-sm text-gray-600">Questions</div>
                </div>
                <div class="bg-gray-50 p-4 rounded">
                    <div class="text-2xl font-bold text-indigo-600">{{ $quiz->duration }}</div>
                    <div class="text-sm text-gray-600">Minutes</div>
                </div>
                <div class="bg-gray-50 p-4 rounded">
                    <div class="text-2xl font-bold text-indigo-600">{{ $quiz->passing_score }}%</div>
                    <div class="text-sm text-gray-600">Pass Score</div>
                </div>
                <div class="bg-gray-50 p-4 rounded">
                    <div class="text-2xl font-bold text-indigo-600">{{ $quiz->totalAttempts() }}</div>
                    <div class="text-sm text-gray-600">Attempts</div>
                </div>
            </div>
        </div>

        <!-- Questions Section -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-bold text-gray-900">Questions</h2>
                @if (auth()->user()->isTeacher() && $quiz->teacher_id === auth()->id())
                    <a href="{{ route('questions.create', $quiz) }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                        Add Question
                    </a>
                @endif
            </div>

            @if ($quiz->questions->count() > 0)
                <div class="space-y-4">
                    @foreach ($quiz->questions as $question)
                        <div class="border border-gray-200 rounded p-4">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <p class="font-semibold text-gray-900">{{ $question->question_text }}</p>
                                    <div class="mt-2 text-sm text-gray-600">
                                        <span class="bg-gray-100 px-2 py-1 rounded">{{ $question->question_type }}</span>
                                        <span class="ml-2">{{ $question->points }} points</span>
                                    </div>

                                    @if ($question->options->count() > 0)
                                        <div class="mt-3 space-y-2">
                                            @foreach ($question->options as $option)
                                                <div class="flex items-center">
                                                    @if ($option->is_correct)
                                                        <span class="text-green-600 mr-2">✓</span>
                                                    @else
                                                        <span class="text-gray-400 mr-2">○</span>
                                                    @endif
                                                    <span>{{ $option->option_text }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                @if (auth()->user()->isTeacher() && $quiz->teacher_id === auth()->id())
                                    <div class="flex gap-2 ml-4">
                                        <a href="{{ route('questions.edit', $question) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                                        <form action="{{ route('questions.destroy', $question) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Delete?')">Delete</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No questions added yet.</p>
            @endif
        </div>

        <!-- Attempts Section (for teachers) -->
        @if (auth()->user()->isTeacher() && $quiz->teacher_id === auth()->id())
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Recent Attempts</h2>
                @if ($quiz->attempts->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left">Student</th>
                                    <th class="px-4 py-2 text-left">Score</th>
                                    <th class="px-4 py-2 text-left">Status</th>
                                    <th class="px-4 py-2 text-left">Completed</th>
                                    <th class="px-4 py-2 text-left">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($quiz->attempts->take(5) as $attempt)
                                    <tr class="border-b">
                                        <td class="px-4 py-2">{{ $attempt->student->name }}</td>
                                        <td class="px-4 py-2">{{ round($attempt->percentageScore(), 2) }}%</td>
                                        <td class="px-4 py-2">
                                            @if ($attempt->isPassed())
                                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Passed</span>
                                            @else
                                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">Failed</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-2">{{ $attempt->completed_at?->format('M d, Y') ?? 'In Progress' }}</td>
                                        <td class="px-4 py-2">
                                            <a href="{{ route('attempts.result', $attempt) }}" class="text-indigo-600 hover:text-indigo-800">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No attempts yet.</p>
                @endif
            </div>
        @endif
    </div>
</x-app-layout>