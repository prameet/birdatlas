<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $homePage->meta_title }}</title>
    <meta name="description" content="{{ $homePage->meta_description }}">

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />


    @vite(['resources/css/app.css'])
    @vite(['resources/js/app.js'])
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Ensure dark mode is always enabled
        const html = document.documentElement;
        html.classList.add('dark');
    });
    </script>
    <style>
        body {
            background: linear-gradient(135deg, #0f172a, #1e293b, #334155);
            min-height: 100vh;
        }
    </style>

</head>

<body>
    <!-- Header -->
    <header class="dark:bg-gray-900 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">🐦 Bird Atlas</h1>
                </div>

                <!-- Top Navigation Menu -->
                <nav class="hidden md:flex space-x-8">
                    <a href="#home" class="text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition duration-300">Home</a>
                    <a href="#output-grid" class="text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition duration-300">Activity Grid</a>
                    <a href="#features" class="text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition duration-300">Features</a>
                    <a href="#about" class="text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition duration-300">About</a>
                    <a href="#contact" class="text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition duration-300">Contact</a>
                    <a href="/planner" class="text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition duration-300">Planner</a>
                </nav>

                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            @if(auth()->user()->isUserAdmin())
                                <a href="{{ route('admin.pages.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                                    Admin
                                </a>
                            @endif
                            <a href="{{ url('/dashboard') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button type="button" class="text-gray-500 hover:text-gray-600 dark:hover:text-gray-400 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500" onclick="toggleMobileMenu()">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Navigation Menu -->
            <div class="md:hidden hidden" id="mobile-menu">
                <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-gray-50 dark:bg-gray-800 rounded-md mt-2">
                    <a href="#home" class="block px-3 py-2 text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400">Home</a>
                    <a href="#output-grid" class="block px-3 py-2 text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400">Activity Grid</a>
                    <a href="#features" class="block px-3 py-2 text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400">Features</a>
                    <a href="#about" class="block px-3 py-2 text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400">About</a>
                    <a href="#contact" class="block px-3 py-2 text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400">Contact</a>
                    <a href="/planner" class="block px-3 py-2 text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400">Planner</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero/Slider Section -->
    <section class="relative bg-gradient-to-r from-blue-600 to-purple-700 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-4xl md:text-6xl font-bold mb-4">{{ $homePage->title }}</h2>
                <p class="text-xl md:text-2xl mb-8 opacity-90">Discover and track bird species in your area</p>

                <!-- Hero Image Placeholder -->
                <div class="relative mx-auto max-w-md mb-8">
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg p-8">
                        <svg class="mx-auto h-24 w-24 text-white opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"/>
                        </svg>
                        <p class="text-center text-sm opacity-75 mt-2">Bird Species Image</p>
                    </div>
                </div>

                <a href="#about" class="inline-block bg-white text-blue-600 px-8 py-3 rounded-full font-semibold hover:bg-gray-100 transition duration-300">
                    Learn More
                </a>
            </div>
        </div>

        <!-- Scroll indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2">
            <div class="animate-bounce">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                </svg>
            </div>
        </div>
    </section>

    <!-- Main Content Section -->
    <main class="py-16 bg-gray-50 dark:bg-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <section id="home" class="mb-16">
                <div class="text-center mb-12">
                    <h3 class="text-3xl font-bold text-white dark:text-white mb-4">Welcome</h3>
                    <div class="w-24 h-1 bg-blue-600 mx-auto"></div>
                </div>

                <div class="bg-white dark:bg-gray-900 rounded-lg shadow-lg p-8 text-gray-300">
                    {!! $homePage->content !!}
                </div>
            </section>

            <!-- Features Section -->
            <section id="features" class="mb-16">
                <div class="text-center mb-12">
                    <h3 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Features</h3>
                    <div class="w-24 h-1 bg-green-600 mx-auto"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white dark:bg-gray-900 p-6 rounded-lg shadow-lg text-center">
                        <div class="mb-4">
                            <svg class="mx-auto h-16 w-16 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h4 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Track Species</h4>
                        <p class="text-gray-600 dark:text-gray-400">Keep track of bird species you've observed</p>
                    </div>

                    <div class="bg-white dark:bg-gray-900 p-6 rounded-lg shadow-lg text-center">
                        <div class="mb-4">
                            <svg class="mx-auto h-16 w-16 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <h4 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Location Mapping</h4>
                        <p class="text-gray-600 dark:text-gray-400">Map and track bird sightings by location</p>
                    </div>

                    <div class="bg-white dark:bg-gray-900 p-6 rounded-lg shadow-lg text-center">
                        <div class="mb-4">
                            <svg class="mx-auto h-16 w-16 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <h4 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Community</h4>
                        <p class="text-gray-600 dark:text-gray-400">Connect with other bird enthusiasts</p>
                    </div>
                </div>
            </section>

            <!-- Lead User Walk Scheduling Section -->
            @auth
                @if(auth()->user()->isLead())
                    <section id="schedule-walk" class="mb-16">
                        <div class="text-center mb-12">
                            <h3 class="text-3xl font-bold text-white dark:text-white mb-4">Schedule Your Walk</h3>
                            <div class="w-24 h-1 bg-green-600 mx-auto mb-4"></div>
                            <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">Ready to lead a bird watching expedition? Schedule your walk and invite other enthusiasts to join you.</p>
                        </div>

                        <div class="bg-white dark:bg-gray-900 rounded-lg shadow-lg p-8">
                            <div class="text-center">
                                <div class="mb-6">
                                    <svg class="mx-auto h-16 w-16 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <h4 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">Lead a Bird Walking Expedition</h4>
                                <p class="text-gray-600 dark:text-gray-400 mb-8 max-w-md mx-auto">
                                    Create and schedule your own bird watching walks. Share your passion with the community and help others discover local bird species.
                                </p>
                                <a href="{{ route('walks.createForLead') }}" class="inline-flex items-center gap-3 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white font-bold py-4 px-8 rounded-2xl transition-all duration-300 hover:scale-105 shadow-lg hover:shadow-xl">
                                    <span class="text-2xl">🚶</span>
                                    Schedule New Walk
                                </a>
                            </div>
                        </div>
                    </section>
                @endif
            @endauth

            <!-- Output Grid Preview Section -->
            <section id="output-grid" class="mb-16">
                <div class="text-center mb-12">
                    <h3 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Live Activity Grid</h3>
                    <div class="w-24 h-1 bg-blue-600 mx-auto mb-4"></div>
                    <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">See real-time birding activities and walk schedules across different locations and dates</p>
                </div>

                <div class="bg-white dark:bg-gray-900 rounded-lg shadow-lg p-6">
                    <div class="mb-4 text-center">
                        <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Activity Overview</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400">This is a preview of our live activity tracking system</p>
                    </div>

                    <!-- Sample Grid Preview -->
                    @if(isset($gridData) && $gridData['subcells']->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto border-collapse border border-gray-300 dark:border-gray-600 text-xs">
                                <thead class="bg-gray-100 dark:bg-gray-800">
                                    <tr>
                                        <th class="border border-gray-300 dark:border-gray-600 px-2 py-1 text-left font-semibold text-gray-600">Location</th>
                                        <th class="border border-gray-300 dark:border-gray-600 px-2 py-1 text-center font-semibold min-w-[80px] text-gray-600">Completed</th>
                                        <th class="border border-gray-300 dark:border-gray-600 px-2 py-1 text-center font-semibold min-w-[80px] text-gray-600">Upcoming</th>
                                        @if(count($gridData['dates']) > 0)
                                            @foreach(array_slice($gridData['dates'], 0, 5) as $date)
                                                <th class="border border-gray-300 dark:border-gray-600 px-2 py-1 text-center font-semibold min-w-[100px] whitespace-nowrap text-gray-600">{{ $date['label'] }}</th>
                                            @endforeach
                                            @if(count($gridData['dates']) > 5)
                                                <th class="border border-gray-300 dark:border-gray-600 px-2 py-1 text-center font-semibold min-w-[100px] text-gray-600">More...</th>
                                            @endif
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($gridData['subcells']->take(100) as $subcell)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                            <td class="border border-gray-300 dark:border-gray-600 px-2 py-1">
                                                <div class="font-semibold text-gray-900 dark:text-white">{{ $subcell->cellname }}
                                                    <a  href="{{ $subcell->place }}" target="_blank" class="underline hover:text-blue-400 transition-colors mx-2">
                                                        📍
                                                    </a>
                                                </div>
                                                {{-- <div class="text-xs text-gray-500 dark:text-gray-400">{{ $subcell->place }}</div> --}}

                                            </td>
                                            <td class="border border-gray-300 dark:border-gray-600 px-2 py-1 text-center">
                                                @php
                                                    $completed = (int)$subcell->startupcompleted + (int)$subcell->walks()->whereIn('status',['COMPLETED','FORWARDED'])->count();
                                                @endphp
                                                <span class="font-semibold text-green-600">{{ $completed }}</span>
                                            </td>
                                            <td class="border border-gray-300 dark:border-gray-600 px-2 py-1 text-center">
                                                @php
                                                    $start = \Carbon\Carbon::now(config('app.timezone', 'UTC'))->startOfDay();
                                                    $end = $start->copy()->addDays(30)->endOfDay();
                                                    $comingUp = (int)$subcell->walks()->where('status','PENDING')
                                                        ->whereBetween('slot', [$start->toDateTimeString(), $end->toDateTimeString()])->count();
                                                @endphp
                                                <span class="font-semibold text-yellow-400">{{ $comingUp }}</span>
                                            </td>
                                            @if(count($gridData['dates']) > 0)
                                                @foreach(array_slice($gridData['dates'], 0, 5) as $date)
                                                    <td class="border border-gray-300 dark:border-gray-600 px-2 py-1 text-center">
                                                        @php
                                                            $walksOnDate = $gridData['groupedWalks'][$subcell->id][$date['date']] ?? null;
                                                        @endphp
                                                        @if($walksOnDate && $walksOnDate->count())
                                                            <div class="space-y-1">
                                                                @foreach($walksOnDate->take(2) as $w)
                                                                    <div class="text-xs text-white">
                                                                        <span class="inline-block w-2 h-2 rounded-full
                                                                            @if($w->status == 'COMPLETED') bg-green-500
                                                                            @elseif($w->status == 'PENDING') bg-blue-500
                                                                            @elseif($w->status == 'MISSED') bg-red-500
                                                                            @else bg-gray-500
                                                                            @endif mr-1"></span>
                                                                        {{ $w->lead ?: '-' }}
                                                                        @if($w->lead && $w->grouplink)
                                                                            <a href="{{ $w->grouplink }}" target="_blank" class="inline-block ml-1 hover:opacity-75 transition-opacity">
                                                                                <svg class="w-3 h-3" fill="green" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.742.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                                                                </svg>
                                                                            </a>
                                                                        @endif
                                                                    </div>
                                                                @endforeach
                                                                @if($walksOnDate->count() > 2)
                                                                    <div class="text-xs text-gray-500 dark:text-gray-400">+{{ $walksOnDate->count() - 2 }} more</div>
                                                                @endif
                                                            </div>
                                                        @else
                                                            <span class="text-gray-400">-</span>
                                                        @endif
                                                    </td>
                                                @endforeach
                                                @if(count($gridData['dates']) > 5)
                                                    <td class="border border-gray-300 dark:border-gray-600 px-2 py-1 text-center text-gray-400">
                                                        ...
                                                    </td>
                                                @endif
                                            @endif
                                        </tr>
                                    @endforeach
                                    <!-- Totals Row -->
                                    <tr class="bg-gray-100 dark:bg-gray-800 font-semibold">
                                        <td class="border border-gray-300 dark:border-gray-600 px-2 py-1 font-semibold">Totals</td>
                                        <td class="border border-gray-300 dark:border-gray-600 px-2 py-1 text-center text-green-600">{{ $gridData['totals']['completed'] ?? 0 }}</td>
                                        <td class="border border-gray-300 dark:border-gray-600 px-2 py-1 text-center text-blue-600">{{ $gridData['totals']['coming_up'] ?? 0 }}</td>
                                        @if(count($gridData['dates']) > 0)
                                            @foreach(array_slice($gridData['dates'], 0, 5) as $i => $date)
                                                <td class="border border-gray-300 dark:border-gray-600 px-2 py-1 text-center">
                                                    {{ $gridData['totals']['by_date'][$i] ?? 0 }}
                                                </td>
                                            @endforeach
                                            @if(count($gridData['dates']) > 5)
                                                <td class="border border-gray-300 dark:border-gray-600 px-2 py-1 text-center">...</td>
                                            @endif
                                        @endif
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 text-center">
                            <a href="{{ route('planner') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold text-sm transition duration-300">
                                View Full Planner
                            </a>
                        </div>
                    @else
                        <!-- Fallback when no data -->
                        <div class="text-center py-8">
                            <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <p class="text-gray-500 dark:text-gray-400 mb-4">Activity data is being prepared...</p>
                            <a href="/planner" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold text-sm transition duration-300">
                                Access Planner
                            </a>
                        </div>
                    @endif
                </div>
            </section>

            <!-- About Section -->
            <section id="about" class="mb-16">
                <div class="bg-white dark:bg-gray-900 rounded-lg shadow-lg p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
                        <div>
                            <h3 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">About Bird Atlas</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-6">
                                Bird Atlas is a comprehensive platform for bird watchers and enthusiasts to track,
                                map, and share their birding experiences. Join our community and contribute to
                                citizen science for bird conservation.
                            </p>
                            <a href="/planner" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-300">
                                Start Exploring
                            </a>
                        </div>

                        <div class="text-center">
                            <!-- Image Placeholder -->
                            <div class="bg-gray-200 dark:bg-gray-700 rounded-lg p-8">
                                <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <p class="text-gray-500 dark:text-gray-400 mt-2">Bird Conservation Image</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <!-- Contact Section -->
    <section id="contact" class="py-16 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h3 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Contact Us</h3>
                <div class="w-24 h-1 bg-purple-600 mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-gray-50 dark:bg-gray-800 p-8 rounded-lg">
                    <h4 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Get In Touch</h4>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <span class="text-gray-700 dark:text-gray-300">contact@birdatlas.com</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span class="text-gray-700 dark:text-gray-300">Global Community</span>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-blue-500 to-purple-600 p-8 rounded-lg text-white">
                    <h4 class="text-xl font-semibold mb-4">Join Our Mission</h4>
                    <p class="mb-6">Help us build the most comprehensive bird observation platform in the world.</p>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Track your observations</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Contribute to science</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Connect with enthusiasts</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <footer class="bg-gray-800 dark:bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-2 md:col-span-1">
                    <h4 class="text-lg font-semibold mb-4">🐦 Bird Atlas</h4>
                    <p class="text-gray-300 text-sm">
                        Connecting bird enthusiasts worldwide through tracking, mapping, and conservation.
                    </p>
                </div>

                <div>
                    <h5 class="font-semibold mb-4">Quick Links</h5>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#home" class="text-gray-300 hover:text-white transition duration-300">Home</a></li>
                        <li><a href="#output-grid" class="text-gray-300 hover:text-white transition duration-300">Activity Grid</a></li>
                        <li><a href="#features" class="text-gray-300 hover:text-white transition duration-300">Features</a></li>
                        <li><a href="#about" class="text-gray-300 hover:text-white transition duration-300">About</a></li>
                        <li><a href="/planner" class="text-gray-300 hover:text-white transition duration-300">Planner</a></li>
                    </ul>
                </div>

                <div>
                    <h5 class="font-semibold mb-4">Resources</h5>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-gray-300 hover:text-white transition duration-300"> Bird Guide</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition duration-300">Conservation</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition duration-300">Research</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition duration-300">Get Involved</a></li>
                    </ul>
                </div>

                <div>
                    <h5 class="font-semibold mb-4">Legal</h5>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-gray-300 hover:text-white transition duration-300">Privacy Policy</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition duration-300">Terms of Service</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition duration-300">Cookie Policy</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-sm text-gray-300">
                <p>&copy; {{ date('Y') }} Bird Atlas. All rights reserved. Made with ❤️ for bird lovers.</p>
            </div>
        </div>
    </footer>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                    // Close mobile menu after clicking
                    if (window.innerWidth < 768) {
                        document.getElementById('mobile-menu').classList.add('hidden');
                    }
                }
            });
        });
    </script>
</body>
</html>
