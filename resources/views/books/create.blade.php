@extends('layouts.app')

@section('content')

<div class="py-12">
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
<div class="p-6 text-gray-900">
<h2 class="text-2xl font-bold mb-6">Add a New Book</h2>

            {{-- Display validation errors if any --}}
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <strong class="font-bold">Oops!</strong>
                    <span class="block sm:inline">Please correct the following errors:</span>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('books.store') }}">
                @csrf

                <!-- Title Field -->
                <div>
                    <label for="title" class="block font-medium text-sm text-gray-700">Book Title</label>
                    <input id="title" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" type="text" name="title" value="{{ old('title') }}" required autofocus />
                </div>

                <!-- Author Field -->
                <div class="mt-4">
                    <label for="author" class="block font-medium text-sm text-gray-700">Author Name</label>
                    <input id="author" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" type="text" name="author" value="{{ old('author') }}" required />
                </div>

              

                <!-- Publish Date Field -->
                <div class="mt-4">
                    <label for="publish_date" class="block font-medium text-sm text-gray-700">Publish Date</label>
                    <input id="publish_date" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" type="date" name="publish_date" value="{{ old('publish_date') }}" />
                </div>

                <!-- Submit Button -->
             <div class="flex items-center justify-end mt-6">
        <!-- Your submit button is inside the form -->
        <button style="color: black; border:1px solid black; border-radius:27px; padding:10px; background-color:azure" type="submit" class="/* ... Tailwind Classes ... */">
            Add Book
        </button>
    </div>
                </div>
            </form>
        </div>
    </div>
</div>

</div>
@endsection