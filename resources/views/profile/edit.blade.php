@extends('layouts.app')

@section('content')

<div class="py-12 bg-gray-900 min-h-screen">
<div class="max-w-6xl mx-auto sm:px-6 lg:px-8"> {{-- Increased max width for more space --}}

    <div class="bg-gray-800 shadow-xl sm:rounded-xl overflow-hidden">
        
        {{-- Profile Header / Banner --}}
        <div class="p-8 sm:p-10 bg-gray-700 text-white flex flex-col items-center">
            
            {{-- Placeholder Avatar/Icon --}}
            <div class="w-28 h-28 bg-indigo-600 rounded-full flex items-center justify-center mb-4 border-4 border-indigo-400 shadow-xl">
                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>

            {{-- User Name --}}
            <h2 class="text-4xl font-extrabold mb-1">
                {{ $user->name ?? 'Guest User' }}
            </h2>
            
            {{-- Role/Status --}}
            <p class="text-indigo-400 text-base font-medium uppercase tracking-wider">
                Member Since {{ $user->created_at->format('M d, Y') ?? 'N/A' }} | Status: <span class="text-green-400">Active</span>
            </p>
        </div>
        
        {{-- Main Content Grid: Personal Info, Activity, and Settings --}}
        <div class="p-6 sm:p-8 space-y-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- 1. Personal Information Card (Larger column) --}}
                <div class="lg:col-span-2 bg-gray-700 p-6 rounded-lg shadow-md">
                    <h3 class="text-2xl font-bold text-white mb-4 border-b border-gray-600 pb-2 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A8.996 8.996 0 0112 15c2.454 0 4.708.92 6.516 2.804"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14v4M12 14c-1.333 0-2-1.333-2-3s.667-3 2-3M12 14c1.333 0 2-1.333 2-3s-.667-3-2-3"></path></svg>
                        Personal Information
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-300">
                        
                        {{-- Name --}}
                        <div>
                            <p class="text-sm font-semibold uppercase text-indigo-400">Full Name</p>
                            <p class="text-lg font-medium">{{ $user->name ?? 'N/A' }}</p>
                        </div>

                        {{-- Email --}}
                        <div>
                            <p class="text-sm font-semibold uppercase text-indigo-400">Email Address</p>
                            <p class="text-lg font-medium truncate">{{ $user->email ?? 'N/A' }}</p>
                        </div>
                        
                        {{-- User ID --}}
                        <div>
                            <p class="text-sm font-semibold uppercase text-indigo-400">Unique User ID</p>
                            <p class="text-lg font-medium">{{ $user->id ?? 'N/A' }}</p>
                        </div>

                        {{-- Last Login (Mock Detail) --}}
                        <div>
                            <p class="text-sm font-semibold uppercase text-indigo-400">Last Activity</p>
                            <p class="text-lg font-medium">Today, 5 minutes ago (Mock)</p>
                        </div>
                        
                        {{-- Account Tier --}}
                        <div>
                            <p class="text-sm font-semibold uppercase text-indigo-400">Account Tier</p>
                            <p class="text-lg font-medium text-yellow-400">Standard</p>
                        </div>

                        {{-- Role --}}
                        <div>
                            <p class="text-sm font-semibold uppercase text-indigo-400">User Role</p>
                            <p class="text-lg font-medium">Content Creator</p>
                        </div>
                    </div>
                </div>

                {{-- 2. Activity Overview Card (Smaller Column) --}}
                <div class="bg-gray-700 p-6 rounded-lg shadow-md">
                    <h3 class="text-2xl font-bold text-white mb-4 border-b border-gray-600 pb-2 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5.713a2 2 0 011.895.961l1.895 2.842a2 2 0 001.761.942H20a2 2 0 012 2v10a2 2 0 01-2 2H4a2 2 0 01-2-2V9a2 2 0 012-2h3"></path></svg>
                        Activity Overview
                    </h3>
                    
                    <div class="space-y-4 text-gray-300">
                        <div class="p-3 bg-gray-800 rounded-md">
                            <p class="text-sm font-semibold uppercase text-indigo-400">Total Books Added</p>
                            <p class="text-2xl font-extrabold text-green-400">42</p> {{-- Mock data --}}
                        </div>
                        <div class="p-3 bg-gray-800 rounded-md">
                            <p class="text-sm font-semibold uppercase text-indigo-400">Unread/Pending</p>
                            <p class="text-2xl font-extrabold text-red-400">5</p> {{-- Mock data --}}
                        </div>
                        <div class="p-3 bg-gray-800 rounded-md">
                            <p class="text-sm font-semibold uppercase text-indigo-400">Years of Membership</p>
                            <p class="text-2xl font-extrabold text-indigo-400">{{ $user->created_at ? $user->created_at->diffInYears(\Carbon\Carbon::now()) : 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. Settings & Action Buttons --}}
            <div class="bg-gray-700 p-6 rounded-lg shadow-md">
                <h3 class="text-2xl font-bold text-white mb-4 border-b border-gray-600 pb-2 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37a1.724 1.724 0 002.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Settings & Actions
                </h3>
                
               
            </div>

        </div>
        
    </div>
</div>

</div>
@endsection