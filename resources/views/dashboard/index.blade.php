@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl p-6 text-white mb-8">
        <h1 class="text-2xl font-bold mb-2">Welcome back, {{ $user->name }}! 👋</h1>
        <p class="opacity-90">Ready to exchange skills and learn something new today?</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Exchanges</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['total_exchanges'] }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-exchange-alt text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Completed</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['completed_exchanges'] }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Average Rating</p>
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($stats['avg_rating'], 1) }}/5</p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-full">
                    <i class="fas fa-star text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Points</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['points'] }}</p>
                </div>
                <div class="bg-purple-100 p-3 rounded-full">
                    <i class="fas fa-trophy text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Matches Section -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow mb-8">
                <div class="p-6 border-b">
                    <h2 class="text-xl font-bold text-gray-800">Top Matches for You</h2>
                    <p class="text-gray-600 text-sm mt-1">People who have skills you want and want skills you have</p>
                </div>
                
                <div class="divide-y">
                    @forelse($matches as $match)
                    <div class="p-6 hover:bg-gray-50">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start space-x-4">
                                <img src="{{ $match['user']->profile_photo_url }}" alt="{{ $match['user']->name }}" class="h-12 w-12 rounded-full">
                                <div>
                                    <div class="flex items-center space-x-2">
                                        <h3 class="font-semibold text-gray-800">{{ $match['user']->name }}</h3>
                                        <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-full font-medium">
                                            {{ $match['compatibility'] }}% Match
                                        </span>
                                    </div>
                                    <p class="text-gray-600 text-sm mt-1">{{ $match['reason'] }}</p>
                                    <div class="flex items-center space-x-4 mt-2">
                                        <span class="text-sm text-gray-500">
                                            <i class="fas fa-star text-yellow-500 mr-1"></i>
                                            {{ number_format($match['user']->averageRating(), 1) }}
                                        </span>
                                        <span class="text-sm text-gray-500">
                                            <i class="fas fa-map-marker-alt mr-1"></i>
                                            {{ $match['user']->location }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <a href="/profile/{{ $match['user']->id }}" class="px-4 py-2 text-sm border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                                    View Profile
                                </a>
                                <a href="/exchanges/create/{{ $match['user']->id }}" class="px-4 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                    Exchange
                                </a>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="p-8 text-center">
                        <i class="fas fa-users text-gray-300 text-4xl mb-4"></i>
                        <p class="text-gray-500">No matches found yet. Add more skills to your profile!</p>
                        <a href="/skills/manage" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Add Skills
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Upcoming Exchanges -->
            <div class="bg-white rounded-xl shadow">
                <div class="p-6 border-b">
                    <h2 class="text-xl font-bold text-gray-800">Upcoming Exchanges</h2>
                </div>
                
                <div class="divide-y">
                    @forelse($upcomingExchanges as $exchange)
                    <div class="p-6 hover:bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="flex items-center space-x-3">
                                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                    <h3 class="font-medium text-gray-800">
                                        {{ $exchange->requestedSkill->skill->name }} ↔ {{ $exchange->offeredSkill->skill->name }}
                                    </h3>
                                </div>
                                <div class="mt-2 space-y-1">
                                    <p class="text-sm text-gray-600">
                                        <i class="far fa-calendar mr-2"></i>
                                        {{ $exchange->proposed_date->format('M d, Y h:i A') }}
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        <i class="far fa-clock mr-2"></i>
                                        {{ $exchange->duration_minutes }} minutes
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-user mr-2"></i>
                                        With {{ $exchange->getOtherParty($user)->name }}
                                    </p>
                                </div>
                            </div>
                            <a href="/exchanges/{{ $exchange->id }}" class="px-4 py-2 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                                View Details
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="p-8 text-center">
                        <i class="far fa-calendar text-gray-300 text-4xl mb-4"></i>
                        <p class="text-gray-500">No upcoming exchanges scheduled</p>
                        <a href="/skills" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Browse Skills
                        </a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Sidebar -->
        <div class="space-y-8">
            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="font-bold text-gray-800 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="/skills/manage" class="flex items-center p-3 bg-gray-50 hover:bg-gray-100 rounded-lg">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-tools text-blue-600"></i>
                        </div>
                        <span class="font-medium text-gray-700">Manage Skills</span>
                    </a>
                    <a href="/exchanges/create" class="flex items-center p-3 bg-gray-50 hover:bg-gray-100 rounded-lg">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-plus text-green-600"></i>
                        </div>
                        <span class="font-medium text-gray-700">New Exchange</span>
                    </a>
                    <a href="/chat" class="flex items-center p-3 bg-gray-50 hover:bg-gray-100 rounded-lg">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-comments text-purple-600"></i>
                        </div>
                        <span class="font-medium text-gray-700">Messages</span>
                    </a>
                    @if($pendingExchanges > 0)
                    <a href="/exchanges?status=pending" class="flex items-center p-3 bg-yellow-50 hover:bg-yellow-100 rounded-lg">
                        <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-clock text-yellow-600"></i>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Pending Requests</span>
                            <span class="ml-2 px-2 py-1 bg-yellow-500 text-white text-xs rounded-full">{{ $pendingExchanges }}</span>
                        </div>
                    </a>
                    @endif
                </div>
            </div>

            <!-- Badges -->
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="font-bold text-gray-800 mb-4">Your Badges</h3>
                <div class="grid grid-cols-3 gap-4">
                    @forelse($user->badges as $badge)
                    <div class="text-center group cursor-pointer relative">
                        <div class="w-12 h-12 mx-auto rounded-full flex items-center justify-center mb-2" style="background-color: {{ $badge->color }}20">
                            <i class="{{ $badge->icon }} text-lg" style="color: {{ $badge->color }}"></i>
                        </div>
                        <p class="text-xs font-medium text-gray-700">{{ $badge->name }}</p>
                        <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 hidden group-hover:block">
                            <div class="bg-gray-900 text-white text-xs rounded py-1 px-2 whitespace-nowrap">
                                {{ $badge->description }}
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-3 text-center py-4">
                        <i class="fas fa-award text-gray-300 text-3xl mb-2"></i>
                        <p class="text-gray-500 text-sm">No badges yet. Complete exchanges to earn badges!</p>
                    </div>
                    @endforelse
                </div>
                @if($user->badges->count() > 0)
                <a href="/profile#badges" class="block mt-4 text-center text-sm text-blue-600 hover:text-blue-800">
                    View all badges
                </a>
                @endif
            </div>

            <!-- Leaderboard -->
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="font-bold text-gray-800 mb-4">Top Contributors</h3>
                <div class="space-y-4">
                    @php
                        $topUsers = App\Models\User::withCount(['exchanges' => function($query) {
                            $query->where('status', 'completed');
                        }])->orderBy('exchanges_count', 'desc')->limit(5)->get();
                    @endphp
                    
                    @foreach($topUsers as $index => $topUser)
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold mr-3
                            {{ $index === 0 ? 'bg-yellow-100 text-yellow-800' : 
                               $index === 1 ? 'bg-gray-100 text-gray-800' : 
                               $index === 2 ? 'bg-orange-100 text-orange-800' : 
                               'bg-blue-100 text-blue-800' }}">
                            {{ $index + 1 }}
                        </div>
                        <img src="{{ $topUser->profile_photo_url }}" alt="{{ $topUser->name }}" class="w-8 h-8 rounded-full mr-3">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-700">{{ $topUser->name }}</p>
                            <p class="text-xs text-gray-500">{{ $topUser->exchanges_count }} exchanges</p>
                        </div>
                        <span class="text-sm font-bold text-gray-800">{{ $topUser->points }} pts</span>
                    </div>
                    @endforeach
                </div>
                @if($user->isAdmin())
                <a href="/admin/leaderboard" class="block mt-4 text-center text-sm text-blue-600 hover:text-blue-800">
                    Full Leaderboard
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection