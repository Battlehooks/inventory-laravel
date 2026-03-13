@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

    <div class="p-6 border-b border-gray-100">
        <h3 class="text-lg font-semibold text-gray-800">New Category Details</h3>
    </div>

    <div class="p-6">

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Name <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    value="{{ old('name') }}"
                    name="name"
                    placeholder="Electronics"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                >
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Description
                </label>

                <textarea
                    rows="4"
                    name="description"
                    placeholder="Category description (optional)"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors"
                >{{ old('description') }}</textarea>
            </div>

            @error('name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror

            @error('description')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">

                <a
                    href="#"
                    class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-medium transition-colors"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium transition-colors shadow-sm"
                >
                    Save Category
                </button>

            </div>

        </form>

    </div>

</div>

@endsection