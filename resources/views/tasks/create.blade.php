@extends('layout.layout')

@section('content')

    <div class="bg-white rounded-lg shadow p-6">

        <!-- Header -->
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Create New Task</h2>

        <!-- Form -->
        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf

            <!-- Title Input -->
            <div class="mb-4">
                <label for="title" class="block text-gray-700 font-semibold mb-2">
                    Title *
                </label>
                <input type="text"
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:border-green-500"
                    id="title" name="title" value="{{ old('title') }}" required maxlength="255">
                @error('title')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Description Textarea -->
            <div class="mb-4">
                <label for="description" class="block text-gray-700 font-semibold mb-2">
                    Task description
                </label>
                <textarea class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:border-green-500"
                    id="description" name="description" rows="4">{{ old('description') }}</textarea>
                @error('description')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>

            <!-- Category Section -->
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">
                    Create New Category
                </label>

                <!-- Create New Category -->
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <!-- Category Name -->
                    <div class="mb-3">
                        <label for="new_category_name" class="block text-gray-700 font-medium mb-1">
                            Category Name
                        </label>
                        <input type="text"
                            class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:border-green-500"
                            id="new_category_name" name="new_category_name" value="{{ old('new_category_name') }}"
                            placeholder="Enter new category name">
                        @error('new_category_name')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Color Picker -->
                    <div class="mb-3">
                        <label for="new_category_color" class="block text-gray-700 font-medium mb-1">
                            Color
                        </label>
                        <div class="flex gap-3 items-center">
                            <input type="color" class="w-12 h-10 border border-gray-300 rounded cursor-pointer"
                                id="new_category_color" name="new_category_color"
                                value="{{ old('new_category_color', '#3b82f6') }}">
                            <input type="text"
                                class="flex-1 border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-green-500 text-sm"
                                id="new_category_color_text" value="{{ old('new_category_color', '#3b82f6') }}"
                                maxlength="7" placeholder="#3b82f6">
                        </div>
                        <p class="text-xs text-gray-600 mt-1">Click the color box or enter a hex code</p>
                        @error('new_category_color')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-2">
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Create Task
                </button>
                <a href="{{ route('tasks.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Back
                </a>
            </div>

        </form>

    </div>

    <script>
        // Sync color picker and text input for new category
        document.getElementById('new_category_color').addEventListener('input', function () {
            document.getElementById('new_category_color_text').value = this.value;
        });

        document.getElementById('new_category_color_text').addEventListener('input', function () {
            document.getElementById('new_category_color').value = this.value;
        });

        // Auto-clear category select when typing new category name
        document.getElementById('new_category_name').addEventListener('input', function () {
            if (this.value.trim() !== '') {
                document.getElementById('category_id').value = '';
            }
        });

        // Auto-clear new category fields when selecting existing category
        document.getElementById('category_id').addEventListener('change', function () {
            if (this.value !== '') {
                document.getElementById('new_category_name').value = '';
            }
        });
    </script>

@endsection