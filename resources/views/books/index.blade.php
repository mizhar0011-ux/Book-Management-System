@extends('layouts.app')

@section('content')

<div class="py-12">
<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

    {{-- Success Message --}}
    @if (session('success'))
        <div style="color: red" class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg shadow-md">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold text-gray-800">Your Book Collection</h2>
            
            {{-- Dashboard Button --}}
            <a href="{{ route('dashboard') }}" style="color: blue;background-color:azure" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-black-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l-2 2m-2 2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Go to Dashboard
            </a>
        </div>

        {{-- Search Bar and Add Button --}}
        <div class="flex justify-between items-center mb-6">
            <form method="GET" action="{{ route('books.index') }}" class="w-full mr-4 flex">
                <input type="text" name="search" placeholder="Search by title, author, or publisher..." 
                       value="{{ request('search') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-l-md focus:ring-indigo-500 focus:border-indigo-500 shadow-sm"
                />
                <button style="color: blue;background-color:rgb(220, 252, 252)" type="submit" class="px-4 py-2 bg-gray-200 border border-gray-300 rounded-r-md hover:bg-gray-300">
                    Search
                </button>
                @if (request('search'))
                    <a href="{{ route('books.index') }}" class="px-4 py-2 bg-red-100 border border-red-300 text-red-600 rounded-md ml-2 hover:bg-red-200 flex items-center">
                        Clear
                    </a>
                @endif
            </form>
            
           
        </div>

        {{-- Data Table --}}
        <div class="overflow-x-auto">
            <table style="margin-left:50px; width:90%;" class="min-w-full divide-y divide-gray-200 border border-gray-200 rounded-lg">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-1/12">#</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-3/12">Title</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-2/12">Author</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-2/12">Publish Date</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-2/12">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($books as $book)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 whitespace-normal text-sm text-gray-800">{{ $book->title }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $book->author }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">{{ $book->publish_date ? \Carbon\Carbon::parse($book->publish_date)->format('M d, Y') : 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                <a href="{{ route('books.edit', $book) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                
                                <form action="{{ route('books.destroy', $book) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete the book: \'{{ $book->title }}\'?');">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                @if (request('search'))
                                    No books found matching "{{ $search }}". 
                                @else
                                    You haven't added any books yet.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Fallback message if no books exist (outside of search) --}}
        @if (!$books->count() && !request('search'))
            <div class="mt-4 p-4 text-center bg-gray-50 rounded-lg">
                <p>Click "Add New Book" to start your collection.</p>
            </div>
        @endif
 <a style="color: blue;margin:18px; float: right;background-color:azure;" href="{{ route('books.create') }}" class="inline-flex items-center px-4 py-2 bg-green-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md whitespace-nowrap">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Add New Book
            </a>
    </div>
</div>

</div>
@endsection