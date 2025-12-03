@extends('layouts.app')

@section('title', 'Browse Skills')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Browse Skills</h1>
        <p class="text-gray-600">Find skills to learn or offer your own skills to teach</p>
    </div>

    <!-- Search and Filter -->
    <div class="bg-white rounded-xl shadow p-6 mb-8">
        <form action="/skills" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Search -->
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search Skills</label>
                    <div class="relative">
                        <input type="text" name="search" id="search" value="{{ request('search') }}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Search for skills...">
                        <button type="submit" class="absolute right-3 top-2 text-gray-400 hover:text-gray-600">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>

                <!-- Category Filter -->
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select name="category" id="category" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                        <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-end space-x-3">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        <i class="fas fa-filter mr-2"></i>Filter
                    </button>
                    <a href="/skills" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        <i class="fas fa-redo mr-2"></i>Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Skills Grid -->
    <div class="mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Available Skills</h2>
        
        @if($skills->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($skills as $skill)
            <div class="bg-white rounded-xl shadow hover:shadow-md transition-shadow">
                <div class="p-6">
                    <!-- Skill Icon and Title -->
                    <div class="flex items-start space-x-4 mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            @if($skill->icon)
                            <i class="{{ $skill->icon }} text-2xl text-blue-600"></i>
                            @else
                            <i class="fas fa-tools text-2xl text-blue-600"></i>
                            @endif
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 text-lg">{{ $skill->name }}</h3>
                            <span class="inline-block px-3 py-1 bg-gray-100 text-gray-600 text-sm rounded-full mt-1">
                                {{ $skill->category }}
                            </span>
                        </div>
                    </div>

                    <!-- Description -->
                    <p class="text-gray-600 mb-4 line-clamp-2">{{ $skill->description ?? 'No description available.' }}</p>

                    <!-- Stats -->
                    <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                        <div class="flex items-center space-x-4">
                            <span class="flex items-center">
                                <i class="fas fa-user-graduate text-green-500 mr-1"></i>
                                {{ $skill->offeredBy()->count() }} offering
                            </span>
                            <span class="flex items-center">
                                <i class="fas fa-user-graduate text-blue-500 mr-1"></i>
                                {{ $skill->wantedBy()->count() }} wanting
                            </span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex space-x-2">
                        <a href="/skills/{{ $skill->slug }}" 
                           class="flex-1 text-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            View Details
                        </a>
                        @auth
                        <button onclick="quickAddSkill({{ $skill->id }})" 
                                class="px-4 py-2 border border-blue-600 text-blue-600 rounded-lg hover:bg-blue-50">
                            <i class="fas fa-plus"></i>
                        </button>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $skills->links() }}
        </div>
        @else
        <div class="text-center py-12 bg-white rounded-xl shadow">
            <i class="fas fa-search text-gray-300 text-5xl mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No skills found</h3>
            <p class="text-gray-500 mb-6">Try adjusting your search or filter criteria</p>
            <a href="/skills" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Browse All Skills
            </a>
        </div>
        @endif
    </div>

    <!-- Popular Categories -->
    <div class="mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Popular Categories</h2>
        <div class="flex flex-wrap gap-3">
            <a href="/skills?category=Technology" class="px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200">
                <i class="fas fa-laptop-code mr-2"></i>Technology
            </a>
            <a href="/skills?category=Arts" class="px-4 py-2 bg-purple-100 text-purple-700 rounded-lg hover:bg-purple-200">
                <i class="fas fa-paint-brush mr-2"></i>Arts
            </a>
            <a href="/skills?category=Music" class="px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200">
                <i class="fas fa-music mr-2"></i>Music
            </a>
            <a href="/skills?category=Language" class="px-4 py-2 bg-green-100 text-green-700 rounded-lg hover:bg-green-200">
                <i class="fas fa-language mr-2"></i>Language
            </a>
            <a href="/skills?category=Cooking" class="px-4 py-2 bg-yellow-100 text-yellow-700 rounded-lg hover:bg-yellow-200">
                <i class="fas fa-utensils mr-2"></i>Cooking
            </a>
            <a href="/skills?category=Fitness" class="px-4 py-2 bg-pink-100 text-pink-700 rounded-lg hover:bg-pink-200">
                <i class="fas fa-dumbbell mr-2"></i>Fitness
            </a>
        </div>
    </div>
</div>

@auth
<!-- Quick Add Modal -->
<div id="quickAddModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-xl shadow-lg max-w-md w-full">
            <div class="p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">Add Skill to Profile</h3>
                
                <form id="quickAddForm">
                    @csrf
                    <input type="hidden" id="skillId" name="skill_id">
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Skill Type</label>
                            <div class="flex space-x-4">
                                <label class="inline-flex items-center">
                                    <input type="radio" name="type" value="offer" checked 
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500">
                                    <span class="ml-2">I can offer this</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="type" value="want" 
                                           class="h-4 w-4 text-blue-600 focus:ring-blue-500">
                                    <span class="ml-2">I want to learn this</span>
                                </label>
                            </div>
                        </div>
                        
                        <div>
                            <label for="level" class="block text-sm font-medium text-gray-700 mb-1">Proficiency Level</label>
                            <select id="level" name="level" 
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="beginner">Beginner</option>
                                <option value="intermediate" selected>Intermediate</option>
                                <option value="advanced">Advanced</option>
                                <option value="expert">Expert</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description (Optional)</label>
                            <textarea id="description" name="description" rows="3"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                      placeholder="Describe your experience or what you're looking for..."></textarea>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" onclick="closeQuickAddModal()" 
                                class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Add Skill
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function quickAddSkill(skillId) {
    document.getElementById('skillId').value = skillId;
    document.getElementById('quickAddModal').classList.remove('hidden');
}

function closeQuickAddModal() {
    document.getElementById('quickAddModal').classList.add('hidden');
}

document.getElementById('quickAddForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('/skills/quick-add', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Success', 'Skill added to your profile!', 'success');
            closeQuickAddModal();
        } else {
            showToast('Error', data.message || 'Something went wrong', 'error');
        }
    })
    .catch(error => {
        showToast('Error', 'Failed to add skill', 'error');
    });
});

// Close modal when clicking outside
document.getElementById('quickAddModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeQuickAddModal();
    }
});
</script>
@endauth
@endsection