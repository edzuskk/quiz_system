<x-admin-layout>
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 bg-white border-b border-gray-200">
            <div class="mb-6">
                <h2 class="text-2xl font-semibold text-gray-800">Edit Test: {{ $test->title }}</h2>
            </div>

            <!-- Test Details Form -->
            <div class="mb-8">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Test Details</h3>
                <form action="{{ route('admin.tests.update', $test) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                        <input type="text" name="title" id="title" value="{{ $test->title }}" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" id="description" rows="3" 
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ $test->description }}</textarea>
                    </div>

                    <div>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Update Test
                        </button>
                    </div>
                </form>
            </div>

            <!-- Questions Section -->
            <div class="mt-8">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Questions</h3>
                    <button onclick="document.getElementById('addQuestionModal').classList.remove('hidden')"
                            class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        Add Question
                    </button>
                </div>

                <div class="space-y-6">
                    @foreach($test->questions as $question)
                        <div class="border rounded-lg p-4">
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex-grow">
                                    <h4 class="text-lg font-medium text-gray-900">{{ $question->text }}</h4>
                                </div>
                                <div class="flex space-x-2">
                                    <button onclick="document.getElementById('editQuestion{{ $question->id }}').classList.remove('hidden')"
                                            class="text-indigo-600 hover:text-indigo-900">Edit</button>
                                    <form action="{{ route('admin.questions.destroy', $question) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900"
                                                onclick="return confirm('Are you sure you want to delete this question?')">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Answers -->
                            <div class="ml-4">
                                <h5 class="text-sm font-medium text-gray-700 mb-2">Answers:</h5>
                                <div class="space-y-2">
                                    @foreach($question->answers as $answer)
                                        <div class="flex justify-between items-center">
                                            <div class="flex items-center">
                                                <span class="mr-2">{{ $answer->text }}</span>
                                                @if($answer->is_correct)
                                                    <span class="text-green-500">✓</span>
                                                @endif
                                            </div>
                                            <div class="flex space-x-2">
                                                <button onclick="document.getElementById('editAnswer{{ $answer->id }}').classList.remove('hidden')"
                                                        class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</button>
                                                <form action="{{ route('admin.answers.destroy', $answer) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm"
                                                            onclick="return confirm('Are you sure you want to delete this answer?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <button onclick="document.getElementById('addAnswer{{ $question->id }}').classList.remove('hidden')"
                                        class="mt-2 text-sm text-indigo-600 hover:text-indigo-900">
                                    + Add Answer
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Add Question Modal -->
    <div id="addQuestionModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Add New Question</h3>
                <form action="{{ route('admin.questions.store', $test) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="question_text" class="block text-sm font-medium text-gray-700">Question Text</label>
                        <textarea name="text" id="question_text" rows="3" required
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="document.getElementById('addQuestionModal').classList.add('hidden')"
                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Cancel
                        </button>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Add Question
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Question Edit Modals -->
    @foreach($test->questions as $question)
        <div id="editQuestion{{ $question->id }}" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Edit Question</h3>
                    <form action="{{ route('admin.questions.update', $question) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="edit_question_text{{ $question->id }}" class="block text-sm font-medium text-gray-700">Question Text</label>
                            <textarea name="text" id="edit_question_text{{ $question->id }}" rows="3" required
                                      class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ $question->text }}</textarea>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="document.getElementById('editQuestion{{ $question->id }}').classList.add('hidden')"
                                    class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Cancel
                            </button>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Question
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Answer Edit Modals -->
    @foreach($test->questions as $question)
        @foreach($question->answers as $answer)
            <div id="editAnswer{{ $answer->id }}" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
                <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Edit Answer</h3>
                        <form action="{{ route('admin.answers.update', $answer) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-4">
                                <label for="edit_answer_text{{ $answer->id }}" class="block text-sm font-medium text-gray-700">Answer Text</label>
                                <input type="text" name="text" id="edit_answer_text{{ $answer->id }}" value="{{ $answer->text }}" required
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div class="mb-4">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="is_correct" value="1" {{ $answer->is_correct ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <span class="ml-2 text-sm text-gray-600">Correct Answer</span>
                                </label>
                            </div>
                            <div class="flex justify-end space-x-3">
                                <button type="button" onclick="document.getElementById('editAnswer{{ $answer->id }}').classList.add('hidden')"
                                        class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                    Cancel
                                </button>
                                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Update Answer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Add Answer Modal -->
        <div id="addAnswer{{ $question->id }}" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Add New Answer</h3>
                    <form action="{{ route('admin.answers.store', $question) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="answer_text{{ $question->id }}" class="block text-sm font-medium text-gray-700">Answer Text</label>
                            <input type="text" name="text" id="answer_text{{ $question->id }}" required
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div class="mb-4">
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="is_correct" value="1"
                                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-600">Correct Answer</span>
                            </label>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="document.getElementById('addAnswer{{ $question->id }}').classList.add('hidden')"
                                    class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Cancel
                            </button>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Add Answer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</x-admin-layout>