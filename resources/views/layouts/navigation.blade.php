<nav x-data="{ open: false }" class="bg-white border-b-4 border-indigo-500 shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- LEFT SIDE -->
            <div class="flex items-center">

                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <span class="text-3xl">🎯</span>
                        <span class="font-black text-2xl bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">QuizLaravel</span>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden sm:flex sm:items-center sm:space-x-2 sm:ms-8">

                    <a href="{{ route('dashboard') }}" 
                       class="px-5 py-2 rounded-xl font-bold text-sm transition-all duration-200
                              {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white shadow-md' : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        🏠 Dashboard
                    </a>

                    <a href="{{ route('products.index') }}" 
                       class="px-5 py-2 rounded-xl font-bold text-sm transition-all duration-200
                              {{ request()->routeIs('products.*') ? 'bg-indigo-600 text-white shadow-md' : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        🎮 Produk
                    </a>

                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" 
                               class="px-5 py-2 rounded-xl font-bold text-sm bg-gradient-to-r from-amber-500 to-orange-500 text-white shadow-md hover:from-amber-600 hover:to-orange-600 transition-all duration-200">
                                👑 Admin Panel
                            </a>
                        @endif
                    @endauth

                </div>
            </div>

            <!-- RIGHT SIDE USER -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 rounded-xl font-bold text-sm bg-gradient-to-r from-indigo-50 to-purple-50 text-indigo-700 hover:from-indigo-100 hover:to-purple-100 transition-all duration-200 border-2 border-indigo-200">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm text-white bg-gradient-to-r from-indigo-600 to-purple-600 font-bold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span class="text-gray-800">{{ Auth::user()->name }}</span>
                            </div>
                            <svg class="ms-2 fill-current h-4 w-4 text-gray-500" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 text-xs text-gray-500 font-bold uppercase tracking-wider border-b border-gray-100">
                            {{ Auth::user()->role === 'admin' ? '👑 Administrator' : '👤 Student' }}
                        </div>
                        
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-3 text-sm text-gray-700 hover:bg-indigo-50 font-medium transition">
                            ⚙️ Profile Settings
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50 font-medium transition">
                                🚪 Log Out
                            </button>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = !open" class="p-2 rounded-xl text-indigo-600 hover:bg-indigo-50 transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- MOBILE MENU -->
    <div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden bg-white border-t border-gray-200 shadow-lg">
        <div class="pt-3 pb-3 space-y-1 px-4">

            <a href="{{ route('dashboard') }}" 
               class="block px-4 py-3 rounded-xl font-bold text-gray-700 hover:bg-indigo-50 transition
                      {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white' : '' }}">
                🏠 Dashboard
            </a>

            <a href="{{ route('products.index') }}" 
               class="block px-4 py-3 rounded-xl font-bold text-gray-700 hover:bg-indigo-50 transition
                      {{ request()->routeIs('products.*') ? 'bg-indigo-600 text-white' : '' }}">
                🎮 Produk
            </a>

            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" 
                       class="block px-4 py-3 rounded-xl font-bold text-white bg-gradient-to-r from-amber-500 to-orange-500">
                        👑 Admin Panel
                    </a>
                @endif
            @endauth

        </div>

        <div class="pt-4 pb-3 border-t border-gray-200 px-4">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold bg-gradient-to-r from-indigo-600 to-purple-600">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                    <div class="font-bold text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="space-y-1">
                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg text-gray-700 hover:bg-indigo-50 font-medium transition">
                    ⚙️ Profile Settings
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-3 py-2 rounded-lg text-red-600 hover:bg-red-50 font-medium transition">
                        🚪 Log Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>