<nav class="bg-white shadow-lg sticky top-0 z-50">
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="/" class="text-2xl font-bold text-green-700 flex">
                    Lorem<span><h1 class="text-yellow-400">Ipsum</h1> 
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-8 " >
                <a href="/" class="text-gray-700 hover:text-blue-600 transition duration-300 font-medium">
                    Beranda
                </a>
                <a href="/about" class="text-gray-700 hover:text-blue-600 transition duration-300 font-medium">
                    Tentang
                </a>
                <a href="/fasilitas" class="text-gray-700 hover:text-blue-600 transition duration-300 font-medium">
                    Fasilitas
                </a>
                <a href="/contact" class="text-gray-700 hover:text-blue-600 transition duration-300 font-medium">
                    Kontak
                </a>
            </div>

            <!-- Auth Buttons -->
            <div class="hidden md:flex items-center space-x-4">
                @auth
                    <div class="relative">
                        <button id="profile-btn" class="flex items-center space-x-2 px-4 py-2 rounded-lg hover:bg-gray-50 transition duration-200 cursor-pointer group">
                            <div class="flex items-center justify-center w-9 h-9 rounded-full bg-gradient-to-r from-green-500 to-green-600 text-white font-bold shadow-md">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <span class="text-sm font-semibold text-gray-900 max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4 text-gray-500 group-hover:text-green-600 transition flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <!-- Dropdown -->
                        <div id="profile-menu" class="hidden absolute right-0 mt-2 w-72 bg-white rounded-lg shadow-xl border border-gray-200 z-50 overflow-hidden">
                            <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500 mt-0.5 truncate">{{ auth()->user()->email }}</p>
                            </div>
                            
                            <div class="py-1">
                                <button onclick="openProfileModal(); document.getElementById('profile-menu').classList.add('hidden');" class="w-full text-left px-4 py-2.5 text-gray-700 hover:bg-gray-50 flex items-center space-x-3 transition">
                                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    <span class="text-sm font-medium">Edit Profile</span>
                                </button>
                                
                                <a href="/daftar-pendaftaran" class="block px-4 py-2.5 text-gray-700 hover:bg-gray-50 transition">
                                    <div class="flex items-center space-x-3">
                                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <span class="text-sm font-medium">Daftar Pendaftaran</span>
                                    </div>
                                </a>
                                
                                <a href="/pendaftaran" class="block px-4 py-2.5 text-gray-700 hover:bg-gray-50 border-b border-gray-100 transition">
                                    <div class="flex items-center space-x-3">
                                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                        <span class="text-sm font-medium">Pendaftaran Baru</span>
                                    </div>
                                </a>
                                
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2.5 text-red-600 hover:bg-red-50 transition">
                                        <div class="flex items-center space-x-3">
                                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                            </svg>
                                            <span class="text-sm font-medium">Logout</span>
                                        </div>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="/login" class="px-4 py-2 text-gray-700 hover:text-green-700 font-medium transition">
                        Login
                    </a>
                    <a href="/register" class="px-4 py-2 bg-green-700 text-white hover:bg-green-600 rounded-lg transition duration-300 font-medium shadow-md hover:shadow-lg">
                        Daftar Akun
                    </a>
                @endauth
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button class="text-gray-700 hover:text-blue-600" id="mobile-menu-btn">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="hidden md:hidden pb-4" id="mobile-menu">
            <a href="/" class="block px-3 py-2 text-gray-700 hover:text-blue-600 font-medium">Beranda</a>
            <a href="/about" class="block px-3 py-2 text-gray-700 hover:text-blue-600 font-medium">Tentang</a>
            <a href="/fasilitas" class="block px-3 py-2 text-gray-700 hover:text-blue-600 font-medium">Fasilitas</a>
            <a href="/contact" class="block px-3 py-2 text-gray-700 hover:text-blue-600 font-medium">Kontak</a>
            <div class="border-t mt-2 pt-2">
                @auth
                    <div class="px-3 py-2 text-gray-700 font-medium border-b">{{ auth()->user()->name }}</div>
                    <button onclick="openProfileModal()" class="w-full text-left px-3 py-2 text-gray-700 hover:text-green-600 font-medium">Edit Profile</button>
                    <a href="/daftar-pendaftaran" class="block px-3 py-2 text-gray-700 hover:text-green-600 font-medium">Daftar Pendaftaran</a>
                    <a href="/pendaftaran" class="block px-3 py-2 bg-green-700 text-white rounded font-medium">Pendaftaran Baru</a>
                    <form method="POST" action="{{ route('logout') }}" class="block">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 text-red-600 hover:bg-red-50 font-medium">Logout</button>
                    </form>
                @else
                    <a href="/login" class="block px-3 py-2 text-green-700 font-medium">Login</a>
                    <a href="/register" class="block px-3 py-2 bg-green-700 text-white rounded font-medium">Daftar Akun</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<script>
    // Mobile menu toggle
    document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    });

    // Profile dropdown toggle
    document.getElementById('profile-btn')?.addEventListener('click', function() {
        const menu = document.getElementById('profile-menu');
        menu.classList.toggle('hidden');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const profileBtn = document.getElementById('profile-btn');
        const profileMenu = document.getElementById('profile-menu');
        if (profileBtn && profileMenu && !profileBtn.contains(event.target) && !profileMenu.contains(event.target)) {
            profileMenu.classList.add('hidden');
        }
    });
</script>
