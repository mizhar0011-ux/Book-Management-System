@extends('layouts.app')

@section('content')


   <form method="POST" action="{{ route('books.store') }}">
                @csrf

                <!-- Title -->
                <div>
                    <label for="title" class="block font-medium text-sm text-gray-700">Book Title</label>
                    <input id="title" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" type="text" name="title" value="{{ old('title') }}" required autofocus />
                </div>

                <!-- Publisher -->
                <div class="mt-4">
                    <label for="publisher" class="block font-medium text-sm text-gray-700">Publisher</label>
                    <input id="publisher" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" type="text" name="publisher" value="{{ old('publisher') }}" required />
                </div>

                <!-- Publish Date -->
                <div class="mt-4">
                    <label for="publish_date" class="block font-medium text-sm text-gray-700">Publish Date</label>
                    <input id="publish_date" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" type="date" name="publish_date" value="{{ old('publish_date') }}" />
                </div>

                <div class="flex items-center justify-end mt-4">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                        Add Book
                    </button>
                </div>
            </form>