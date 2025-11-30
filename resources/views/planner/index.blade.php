<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Bird Atlas Planner</title>
    <meta name="description" content="Navigate your ornithological journey with precision and elegance through our advanced expedition planning system">

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Ensure dark mode is always enabled
    const html = document.documentElement;
    html.classList.add('dark');
});
</script>
<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        33% { transform: translateY(-10px) rotate(1deg); }
        66% { transform: translateY(5px) rotate(-1deg); }
    }

    .animate-fade-in-up {
        animation: fadeInUp 0.8s ease-out;
    }

    .animate-pulse-glow {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    .animate-float {
        animation: float 6s ease-in-out infinite;
    }

    .animate-shimmer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.1) 50%, transparent 70%);
        animation: shimmer 3s infinite;
        pointer-events: none;
    }

    .glass-effect {
        backdrop-filter: saturate(180%) blur(25px);
        /* background: rgba(17, 24, 39, 0.85); */
        border: 1px solid rgba(55, 65, 81, 0.2);
    }

    .gradient-accent {
        background: linear-gradient(135deg, theme('colors.blue.500'), theme('colors.purple.500'), theme('colors.pink.500'));
    }

    .gradient-success {
        background: linear-gradient(135deg, theme('colors.green.500'), theme('colors.emerald.600'));
    }

    .gradient-blue {
        background: linear-gradient(135deg, theme('colors.blue.500'), theme('colors.blue.700'));
    }

    /* Sticky table headers */
    .sticky-table {
        max-height: 600px;
        overflow-y: auto;
    }

    .sticky-table thead th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: rgba(31, 41, 55, 0.95);
        backdrop-filter: blur(8px);
        border-bottom: 2px solid rgba(75, 85, 99, 0.5);
    }

    .sticky-table tbody tr:first-child td {
        border-top: none;
    }
</style>



<div class="min-h-screen  transition-all duration-500">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_50%,rgba(120,119,198,0.1),transparent_50%),radial-gradient(circle_at_80%_20%,rgba(255,119,198,0.08),transparent_50%)] animate-pulse"></div>

    <div class="relative z-10 container-fluid px-4 py-16">
        <!-- Hero Section -->
        <div class="text-center mb-16 animate-fade-in-up">
            <h1 class="bg-gradient-to-r from-blue-400 via-purple-400 to-pink-400 bg-clip-text text-transparent text-5xl md:text-6xl lg:text-7xl font-black mb-6 tracking-tight animate-pulse-glow">
                🦅 Bird Atlas Planner
            </h1>
            <p class="text-white/95 text-xl max-w-4xl mx-auto font-light leading-relaxed">
                Navigate your ornithological journey with precision and elegance through our advanced expedition planning system
            </p>
        </div>

        <!-- Filters Panel -->
        <div class="glass-effect rounded-3xl p-10 mb-12 animate-fade-in-up shadow-2xl border backdrop-blur-xl transition-all duration-500 hover:shadow-3xl">
            <form method="get" class="space-y-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-8">

                    <!-- Cluster Filter -->
                    <div class="animate-fade-in-up">
                        <label class="block text-sm font-bold text-white mb-4 flex items-center gap-2">
                            <span class="text-lg">📍</span>
                            Cluster
                        </label>
                        <select name="cluster" class="w-full bg-gray-800/90 border-2 border-gray-white/30 rounded-2xl px-4 py-4 text-sm font-medium backdrop-blur-md shadow-lg focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 hover:bg-gray-800">
                            <option value="">All Clusters</option>
                            @foreach($clusters as $c)
                                <option value="{{ $c }}" @selected(request('cluster')==$c)>{{ $c }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Subcell Filter -->
                    <div class="animate-fade-in-up">
                        <label class="block text-sm font-bold text-white mb-4 flex items-center gap-2">
                            <span class="text-lg">🏠</span>
                            Subcell
                        </label>
                        <select name="subcell" class="w-full bg-gray-800/90 border-2 border-gray-600/30 rounded-2xl px-4 py-4 text-sm font-medium backdrop-blur-md shadow-lg focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 hover:bg-gray-800">
                            <option value="">All Subcells</option>
                            @foreach($subcells as $s)
                                <option value="{{ $s->id }}" @selected(request('subcell')==$s->id)>{{ $s->cellname }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Filter -->
                    <div class="animate-fade-in-up">
                        <label class="block text-sm font-bold text-white mb-4 flex items-center gap-2">
                            <span class="text-lg">📊</span>
                            Status
                        </label>
                        <select name="status" class="w-full bg-gray-800/90 border-2 border-gray-600/30 rounded-2xl px-4 py-4 text-sm font-medium backdrop-blur-md shadow-lg focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 hover:bg-gray-800">
                            <option value="">Any Status</option>
                            @foreach(['COMPLETED','MISSED','PENDING','REJECTED','FORWARDED'] as $st)
                                <option value="{{ $st }}" @selected(request('status')==$st)>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Start Date -->
                    <div class="animate-fade-in-up">
                        <label class="block text-sm font-bold text-white mb-4 flex items-center gap-2">
                            <span class="text-lg">📅</span>
                            Start Date
                        </label>
                        <input type="date" name="start_date" class="w-full bg-gray-800/90 border-2 border-gray-600/30 rounded-2xl px-4 py-4 text-sm font-medium backdrop-blur-md shadow-lg focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 hover:bg-gray-800" value="{{ request('start_date', $start) }}">
                    </div>

                    <!-- Apply Button -->
                    <div class="animate-fade-in-up mb-4 mt-4">
                        {{-- <label class="block text-sm font-bold text-transparent mb-4">.</label> --}}
                        <button type="submit" class="w-full gradient-accent hover:shadow-xl text-white font-bold py-4 px-6 rounded-2xl border border-white/20 transition-all duration-300 hover:scale-105 shadow-lg flex items-center justify-center gap-2">
                            <span class="text-lg">🔍</span>
                            Apply Filters
                        </button>
                    </div>

                    {{-- Grid Toggle removed - redundant with export button at bottom --}}
                </div>

                {{-- Export button removed from filter section - moved to bottom --}}
            </form>
        </div>

        <!-- Results Section -->
        <div class="glass-effect rounded-3xl overflow-hidden animate-fade-in-up shadow-2xl border backdrop-blur-xl transition-all duration-500 hover:shadow-3xl">

            <!-- Table Header -->
            <div class="relative bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500 text-white p-8 overflow-hidden">
                <div class="animate-shimmer"></div>
                <div class="relative z-10 flex items-center gap-4">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <h3 class="text-3xl font-black">Expedition Schedules</h3>
                </div>
            </div>

            <div class="overflow-x-auto sticky-table max-h-[600px] overflow-y-auto">
                <table class="w-full table-auto border-collapse border-separate border-spacing-0">
                    <thead>
                        <tr class="bg-gray-800/50 backdrop-blur-sm border-b-2 border-gray-700">
                            <th class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">🏠 Subcell</th>
                            <th class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">👤 Expedition Lead</th>
                            <th class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">📅 Date & Time</th>
                            <th class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">🗺️ Navigation</th>
                            <th class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">📊 Mission Status</th>
                        </tr>
                    </thead>
                    <tbody style="
    border: white solid 1px;
">
                        @forelse($walks as $w)
                            <tr class="border-b border-gray-700/50 hover:bg-blue-900/20 transition-all duration-300 group relative">
                                <td class="py-6 px-6">
                                    <div>
                                        <div class="font-bold text-white text-lg">{{ $w->subcell?->cellname }}</div>
                                        @if($w->subcell?->place)
                                            <div class="text-sm text-gray-400 italic font-medium">{{ $w->subcell->place }}</div>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-6 px-6">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 via-purple-500 to-pink-500 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg group-hover:scale-110 transition-transform duration-300">
                                            {{ strtoupper(substr($w->lead, 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-white">{{ $w->lead }}</div>
                                            <div class="text-sm text-gray-400">Ornithologist</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-6 px-6">
                                    <div>
                                        <div class="font-bold text-white text-xl">{{ \Carbon\Carbon::parse($w->slot)->format('M j, Y') }}</div>
                                        <div class="text-gray-400 font-semibold">{{ \Carbon\Carbon::parse($w->slot)->format('g:i A') }}</div>
                                    </div>
                                </td>
                                <td class="py-6 px-6">
                                    <span class="text-base">📍</span>
                                </td>
                                <td class="py-6 px-6">
                                    @php
                                        $statusConfig = match($w->status) {
                                            'COMPLETED' => ['bg-gradient-to-r from-emerald-400 to-green-500 text-white border-emerald-300', '✅'],
                                            'PENDING' => ['bg-gradient-to-r from-amber-400 to-yellow-500 text-white border-amber-300', '⏳'],
                                            'MISSED' => ['bg-gradient-to-r from-red-400 to-red-500 text-white border-red-300', '❌'],
                                            'REJECTED' => ['bg-gradient-to-r from-gray-400 to-gray-500 text-white border-gray-300', '🚫'],
                                            'FORWARDED' => ['bg-gradient-to-r from-indigo-400 to-blue-500 text-white border-indigo-300', '➡️'],
                                            default => ['bg-gradient-to-r from-gray-400 to-gray-500 text-white border-gray-300', '❓']
                                        };
                                    @endphp
                                    <span class="inline-flex items-center gap-2 {{ $statusConfig[0] }} px-4 py-2 rounded-full font-bold text-xs uppercase tracking-wide shadow-md">
                                        {{ $statusConfig[1] }} {{ $w->status }}
                                    </span>
                                </td>
                            </tr>
                            <!-- Blue accent line that appears on hover -->
                            <tr class="absolute inset-x-0 h-0.5 bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500 scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left pointer-events-none">
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-16">
                                    <div class="text-center">
                                        <div class="max-w-md mx-auto">
                                            <svg class="w-24 h-24 text-gray-600 mx-auto mb-8 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                            </svg>
                                            <h3 class="text-3xl font-bold text-white mb-4">No Expeditions Found</h3>
                                            <p class="text-gray-400 text-lg leading-relaxed">
                                                Refine your search parameters to discover avian exploration opportunities in your vicinity.
                                            </p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($walks->hasPages())
                <div class="bg-gray-800/90 px-10 py-8 border-t border-gray-700/30 backdrop-blur-sm">
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                        <div class="text-sm font-semibold text-gray-300">
                            📊 Displaying {{ $walks->firstItem() }} to {{ $walks->lastItem() }} of {{ $walks->total() }} expeditions
                        </div>
                        <div class="flex gap-2">
                            <!-- Custom pagination with Tailwind -->
                            {{ $walks->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Export to Excel Button at Bottom -->
    <div class="flex justify-center mt-12 mb-8">
        <a href="{{ route('planner.export', request()->all()) }}" class="gradient-success text-white font-bold py-4 px-8 rounded-2xl border border-white/20 transition-all duration-300 hover:scale-105 shadow-lg hover:shadow-xl flex items-center gap-3 text-lg">
            <span class="text-2xl">📥</span>
            Export to Excel
        </a>
    </div>
</div>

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
            });
    });
</script>
