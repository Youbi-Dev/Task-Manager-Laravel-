@extends('layout.layout')

@section('content')

    <div class="bg-white rounded-lg shadow p-6">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">My Tasks</h2>
            <a href="{{ route('tasks.create') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
               + Add New Task
            </a>
        </div>

        <!-- Filters -->
        <div class="flex gap-4 mb-6">
            <div class="flex-1">
                <label for="category" class="block text-gray-700 font-semibold mb-2">Filter by Category</label>
                <select name="category" id="category" onchange="window.location.href = this.value" 
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:border-green-500">
                    <option value="{{ route('tasks.index', ['filter' => request('filter')]) }}">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ route('tasks.index', ['filter' => request('filter'), 'category' => $category->id]) }}"
                            {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex-1">
                <label for="filter" class="block text-gray-700 font-semibold mb-2">Filter by Status</label>
                <select name="filter" id="filter" onchange="window.location.href = this.value" 
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:border-green-500">
                    <option value="{{ route('tasks.index', ['category' => request('category')]) }}">All Tasks</option>
                    <option value="{{ route('tasks.index', ['filter' => 'active', 'category' => request('category')]) }}"
                        {{ request('filter') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="{{ route('tasks.index', ['filter' => 'completed', 'category' => request('category')]) }}"
                        {{ request('filter') == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
        </div>

        <!-- Tasks List -->
        @if($tasks->count() > 0)
            <div class="space-y-4">
                @foreach($tasks as $task)
                    <div class="border border-gray-200 rounded p-4 hover:bg-gray-50">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-gray-800 {{ $task->is_completed ? 'line-through text-gray-500' : '' }}">
                                    {{ $task->title }}
                                </h3>
                                @if($task->description)
                                    <p class="text-gray-600 mt-1">{{ $task->description }}</p>
                                @endif
                                @if($task->category)
                                    <span class="inline-block px-2 py-1 text-xs font-semibold rounded mt-2" 
                                          style="background-color: {{ $task->category->color }}; color: white;">
                                        {{ $task->category->name }}
                                    </span>
                                @endif
                            </div>
                            <div class="flex gap-2">
                                <!-- Complete/Incomplete Toggle -->
                                <form action="{{ route('tasks.update', $task) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="is_completed" value="{{ $task->is_completed ? 0 : 1 }}">
                                    <button type="submit" 
                                        class="bg-{{ $task->is_completed ? 'yellow' : 'green' }}-500 text-white px-3 py-1 rounded text-sm hover:bg-{{ $task->is_completed ? 'yellow' : 'green' }}-600">
                                        {{ $task->is_completed ? 'Mark Active' : 'Mark Complete' }}
                                    </button>
                                </form>
                                
                                <!-- Edit Button -->
                                <a href="{{ route('tasks.edit', $task) }}" 
                                   class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">
                                    Edit
                                </a>
                                
                                <!-- Delete Button -->
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                        class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600"
                                        onclick="return confirm('Are you sure you want to delete this task?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $tasks->links() }}
            </div>
        @else
           <!-- No Tasks Message -->
        <div class="bg-green-50 border border-green-200 text-green-800 p-4 rounded text-center">
            No tasks available currently.
            <a href="{{ route('tasks.create') }}" class="text-green-600 font-semibold hover:underline">Create a new task!</a>
        </div>
        @endif

    </div>

@endsection