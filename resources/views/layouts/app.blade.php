<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Skill Exchange')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Pusher -->
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
    
    @yield('styles')
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/" class="flex items-center space-x-2">
                        <i class="fas fa-exchange-alt text-blue-600 text-2xl"></i>
                        <span class="text-xl font-bold text-gray-800">SkillExchange</span>
                    </a>
                    
                    @auth
                    <div class="hidden md:flex items-center space-x-4 ml-10">
                        <a href="/dashboard" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">Dashboard</a>
                        <a href="/skills" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">Skills</a>
                        <a href="/exchanges" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">Exchanges</a>
                        <a href="/chat" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">Chat</a>
                        @if(auth()->user()->isAdmin())
                        <a href="/admin/dashboard" class="text-red-600 hover:text-red-800 px-3 py-2 rounded-md text-sm font-medium">Admin</a>
                        @endif
                    </div>
                    @endauth
                </div>
                
                <div class="flex items-center space-x-4">
                    @auth
                    <div class="relative">
                        <button id="notificationBtn" class="relative p-2 text-gray-600 hover:text-blue-600">
                            <i class="fas fa-bell text-xl"></i>
                            <span id="notificationCount" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center hidden">0</span>
                        </button>
                        <div id="notificationDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl z-50">
                            <div class="p-4 border-b">
                                <h3 class="font-semibold text-gray-800">Notifications</h3>
                            </div>
                            <div id="notificationList" class="max-h-96 overflow-y-auto">
                                <!-- Notifications will be loaded here -->
                            </div>
                            <div class="p-3 border-t">
                                <a href="/notifications" class="text-blue-600 text-sm hover:underline">View all notifications</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="relative">
                        <button id="userMenuBtn" class="flex items-center space-x-2 text-gray-700 hover:text-blue-600">
                            <img src="{{ auth()->user()->profile_photo_url }}" alt="Profile" class="h-8 w-8 rounded-full">
                            <span class="hidden md:inline">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>
                        <div id="userMenuDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-50">
                            <a href="/profile" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">Profile</a>
                            <a href="/profile/edit" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">Edit Profile</a>
                            <a href="/skills/manage" class="block px-4 py-3 text-gray-700 hover:bg-gray-100">Manage Skills</a>
                            <div class="border-t"></div>
                            <form method="POST" action="/logout">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-3 text-red-600 hover:bg-gray-100">Logout</button>
                            </form>
                        </div>
                    </div>
                    @else
                    <a href="/login" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">Login</a>
                    <a href="/register" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile menu -->
    @auth
    <div class="md:hidden bg-white border-t">
        <div class="flex justify-around py-2">
            <a href="/dashboard" class="flex flex-col items-center text-gray-600">
                <i class="fas fa-home"></i>
                <span class="text-xs mt-1">Home</span>
            </a>
            <a href="/skills" class="flex flex-col items-center text-gray-600">
                <i class="fas fa-tools"></i>
                <span class="text-xs mt-1">Skills</span>
            </a>
            <a href="/exchanges" class="flex flex-col items-center text-gray-600">
                <i class="fas fa-exchange-alt"></i>
                <span class="text-xs mt-1">Exchanges</span>
            </a>
            <a href="/chat" class="flex flex-col items-center text-gray-600">
                <i class="fas fa-comments"></i>
                <span class="text-xs mt-1">Chat</span>
            </a>
            <a href="/profile" class="flex flex-col items-center text-gray-600">
                <i class="fas fa-user"></i>
                <span class="text-xs mt-1">Profile</span>
            </a>
        </div>
    </div>
    @endauth

    <!-- Main Content -->
    <main class="py-6">
        @yield('content')
    </main>

    <!-- Flash Messages -->
    @if(session('success'))
    <div class="fixed top-20 right-4 z-50">
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow-lg">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="fixed top-20 right-4 z-50">
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg shadow-lg">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    </div>
    @endif

    <!-- Scripts -->
    <script>
        // Toggle dropdowns
        document.addEventListener('DOMContentLoaded', function() {
            const notificationBtn = document.getElementById('notificationBtn');
            const notificationDropdown = document.getElementById('notificationDropdown');
            const userMenuBtn = document.getElementById('userMenuBtn');
            const userMenuDropdown = document.getElementById('userMenuDropdown');

            if (notificationBtn) {
                notificationBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    notificationDropdown.classList.toggle('hidden');
                    userMenuDropdown.classList.add('hidden');
                });
            }

            if (userMenuBtn) {
                userMenuBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    userMenuDropdown.classList.toggle('hidden');
                    notificationDropdown.classList.add('hidden');
                });
            }

            // Close dropdowns when clicking outside
            document.addEventListener('click', function() {
                notificationDropdown.classList.add('hidden');
                userMenuDropdown.classList.add('hidden');
            });

            // Load notifications
            loadNotifications();

            // Setup Pusher for real-time notifications
            @auth
            const pusher = new Pusher('{{ env("PUSHER_APP_KEY") }}', {
                cluster: '{{ env("PUSHER_APP_CLUSTER") }}',
                encrypted: true
            });

            // Subscribe to user's private channel
            const channel = pusher.subscribe('private-user.{{ auth()->id() }}');
            
            channel.bind('exchange.requested', function(data) {
                showToast('New Exchange Request', data.message, 'info');
                loadNotifications();
            });

            channel.bind('exchange.status.updated', function(data) {
                showToast('Exchange Updated', data.message, 'info');
                loadNotifications();
            });
            @endauth
        });

        function loadNotifications() {
            fetch('/notifications/unread')
                .then(response => response.json())
                .then(data => {
                    const countElement = document.getElementById('notificationCount');
                    const listElement = document.getElementById('notificationList');
                    
                    if (countElement) {
                        countElement.textContent = data.count;
                        countElement.classList.toggle('hidden', data.count === 0);
                    }
                    
                    if (listElement && data.notifications) {
                        listElement.innerHTML = data.notifications.map(notification => `
                            <div class="p-3 border-b hover:bg-gray-50">
                                <div class="flex items-start">
                                    <i class="fas fa-bell text-blue-500 mt-1 mr-3"></i>
                                    <div class="flex-1">
                                        <p class="text-sm text-gray-800">${notification.data.message || 'New notification'}</p>
                                        <p class="text-xs text-gray-500 mt-1">${new Date(notification.created_at).toLocaleString()}</p>
                                    </div>
                                </div>
                            </div>
                        `).join('');
                    }
                });
        }

        function showToast(title, message, type = 'info') {
            const toast = document.createElement('div');
            toast.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg ${
                type === 'info' ? 'bg-blue-100 border-blue-400 text-blue-700' :
                type === 'success' ? 'bg-green-100 border-green-400 text-green-700' :
                'bg-red-100 border-red-400 text-red-700'
            } border`;
            
            toast.innerHTML = `
                <div class="flex items-center">
                    <i class="fas fa-${type === 'info' ? 'info-circle' : type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-2"></i>
                    <div>
                        <p class="font-semibold">${title}</p>
                        <p class="text-sm">${message}</p>
                    </div>
                </div>
            `;
            
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.remove();
            }, 5000);
        }
    </script>
    
    @yield('scripts')
</body>
</html>