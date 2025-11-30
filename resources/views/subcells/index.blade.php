<x-layouts.app :title="'Subcell Management'">
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Ensure dark mode is always enabled
            const html = document.documentElement;
            html.classList.add('dark');

            // Sync top scrollbar with table
            const tableContainer = document.getElementById('table-container');
            const topScrollbar = document.querySelector('.top-scrollbar-container');

            if (tableContainer && topScrollbar) {
                // Set the top scrollbar width to match the table content
                const table = tableContainer.querySelector('table');
                if (table) {
                    const tableWidth = table.offsetWidth;
                    topScrollbar.querySelector('.top-scrollbar-content').style.width = tableWidth + 'px';
                }

                // Sync scroll positions
                tableContainer.addEventListener('scroll', function() {
                    topScrollbar.scrollLeft = tableContainer.scrollLeft;
                });

                topScrollbar.addEventListener('scroll', function() {
                    tableContainer.scrollLeft = topScrollbar.scrollLeft;
                });

                // Update on window resize
                window.addEventListener('resize', function() {
                    const table = tableContainer.querySelector('table');
                    if (table) {
                        const tableWidth = table.offsetWidth;
                        topScrollbar.querySelector('.top-scrollbar-content').style.width = tableWidth +
                        'px';
                    }
                });
            }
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

        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out;
        }

        .glass-effect {
            backdrop-filter: saturate(180%) blur(25px);
            background: rgba(17, 24, 39, 0.85);
            border: 1px solid rgba(55, 65, 81, 0.2);
        }

        .gradient-accent {
            background: linear-gradient(135deg, theme('colors.blue.500'), theme('colors.purple.500'), theme('colors.pink.500'));
        }

        .gradient-success {
            background: linear-gradient(135deg, theme('colors.green.500'), theme('colors.emerald.600'));
        }

        /* Sticky table headers and scrollbar */
        .sticky-table {
            max-height: 600px;
            overflow-y: auto;
            overflow-x: auto;
        }

        .sticky-table thead th {
            position: sticky;
            top: 0;
            z-index: 10;
            background: rgba(31, 41, 55, 0.95);
            backdrop-filter: blur(8px);
            border-bottom: 2px solid rgba(75, 85, 99, 0.5);
        }

        .sticky-table thead th:nth-child(2) {
            position: sticky;
            left: 0;
            z-index: 15;
            background: rgba(31, 41, 55, 0.95);
            backdrop-filter: blur(8px);
            min-width: 120px;
        }

        .sticky-table tbody td:nth-child(2) {
            position: sticky;
            left: 0;
            background: rgba(17, 24, 39, 0.95);
            backdrop-filter: blur(8px);
            z-index: 5;
            min-width: 120px;
        }

        .sticky-table tbody tr:first-child td {
            border-top: none;
        }

        /* Top scrollbar container */
        .top-scrollbar-container {
            position: relative;
            width: 100%;
            height: 20px;
            overflow-x: auto;
            overflow-y: hidden;
            margin-bottom: 10px;
        }

        .top-scrollbar {
            height: 20px;
            width: 2000px;
            /* Large width to ensure scrollbar appears */
        }

        /* Custom scrollbar */
        .sticky-table::-webkit-scrollbar,
        .top-scrollbar-container::-webkit-scrollbar {
            width: 12px;
            height: 12px;
        }

        .sticky-table::-webkit-scrollbar-track,
        .top-scrollbar-container::-webkit-scrollbar-track {
            background: rgba(55, 65, 81, 0.3);
            border-radius: 6px;
        }

        .sticky-table::-webkit-scrollbar-thumb,
        .top-scrollbar-container::-webkit-scrollbar-thumb {
            background: rgba(156, 163, 175, 0.6);
            border-radius: 6px;
        }

        .sticky-table::-webkit-scrollbar-thumb:hover,
        .top-scrollbar-container::-webkit-scrollbar-thumb:hover {
            background: rgba(156, 163, 175, 0.8);
        }
    </style>

    <div class="min-h-screen  transition-all duration-500">
        <div
            class="absolute inset-0 bg-[radial-gradient(circle_at_20%_50%,rgba(120,119,198,0.1),transparent_50%),radial-gradient(circle_at_80%_20%,rgba(255,119,198,0.08),transparent_50%)] animate-pulse">
        </div>

        <div class="relative z-10 container-fluid px-4 py-16">
            <!-- Header Section -->
            <div class="text-center mb-16 animate-fade-in-up">
                <h1
                    class="bg-gradient-to-r from-blue-400 via-purple-400 to-pink-400 bg-clip-text text-transparent text-5xl md:text-6xl lg:text-7xl font-black mb-6 tracking-tight">
                    📍 Subcell Manager
                </h1>
                <p class="text-white/90 text-xl max-w-4xl mx-auto font-light leading-relaxed">
                    Manage geographical subcells for bird watching activities
                </p>
            </div>

            <!-- Content Panel -->
            <div
                class="glass-effect rounded-3xl p-10 mb-12 animate-fade-in-up shadow-2xl border backdrop-blur-xl transition-all duration-500 hover:shadow-3xl max-w-full mx-auto">
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h2 class="text-3xl font-black text-white mb-2">Geographical Management</h2>
                        <p class="text-white/90">Organize and manage bird watching subcells</p>
                    </div>
                    <a href="{{ route('subcells.create') }}"
                        class="gradient-accent hover:shadow-xl text-white font-bold py-4 px-6 rounded-2xl transition-all duration-300 hover:scale-105 shadow-lg flex items-center gap-2">
                        <span class="text-lg">➕</span>
                        Create Subcell
                    </a>
                </div>

                @if (session('success'))
                    <div
                        class="bg-emerald-500/20 border border-emerald-500/30 text-emerald-300 px-6 py-4 rounded-2xl mb-8 backdrop-blur-sm">
                        <div class="flex items-center gap-3">
                            <span class="text-xl">✅</span>
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                <!-- Top scrollbar container -->
                <div class="top-scrollbar-container">
                    <div class="top-scrollbar-content"></div>
                </div>

                <div class="overflow-x-auto sticky-table max-h-[600px] overflow-y-auto" id="table-container">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-700">
                                <th
                                    class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">
                                    🏢 Cluster</th>
                                <th
                                    class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">
                                    📍 Subcell</th>
                                <th
                                    class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">
                                    🏷️ Cell Name</th>
                                <th
                                    class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">
                                    📌 Location</th>
                                <th
                                    class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">
                                    📊 Startup</th>
                                <th
                                    class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">
                                    ✅ Completed</th>
                                <th
                                    class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">
                                    ⏳ Coming Up</th>
                                <th
                                    class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">
                                    ⚡ Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($subcells as $subcell)
                                <tr
                                    class="border-b border-gray-700/50 hover:bg-blue-900/20 transition-all duration-300 group">
                                    <td class="py-6 px-6">
                                        <div class="font-bold text-white text-lg">{{ $subcell->cluster }}</div>
                                    </td>
                                    <td class="py-6 px-6">
                                        <div class="font-bold text-white text-lg">{{ $subcell->subcell }}</div>
                                    </td>
                                    <td class="py-6 px-6">
                                        <div class="font-bold text-white">{{ $subcell->cellname }}</div>
                                    </td>
                                    <td class="py-6 px-6">
                                        <div class="text-gray-300">{{ $subcell->place ?? 'Not specified' }}</div>
                                    </td>
                                    <td class="py-6 px-6">
                                        <span
                                            class="inline-flex items-center gap-2 bg-orange-500/20 border border-orange-500/30 text-orange-300 px-3 py-1 rounded-full font-bold text-sm">
                                            {{ $subcell->startupcompleted }}
                                        </span>
                                    </td>
                                    <td class="py-6 px-6">
                                        <span
                                            class="inline-flex items-center gap-2 bg-green-500/20 border border-green-500/30 text-green-300 px-3 py-1 rounded-full font-bold text-sm">
                                            ✅ {{ $subcell->completed }}
                                        </span>
                                    </td>
                                    <td class="py-6 px-6">
                                        <span
                                            class="inline-flex items-center gap-2 bg-blue-500/20 border border-blue-500/30 text-blue-300 px-3 py-1 rounded-full font-bold text-sm">
                                            ⏳ {{ $subcell->coming_up }}
                                        </span>
                                    </td>
                                    <td class="py-6 px-6">
                                        <div class="flex gap-3">
                                            <a href="{{ route('subcells.edit', $subcell) }}"
                                                class="text-blue-400 hover:text-blue-300 transition-colors font-semibold">
                                                ✏️ Edit
                                            </a>
                                            <span class="text-gray-600">•</span>
                                            <form action="{{ route('subcells.destroy', $subcell) }}" method="POST"
                                                class="inline"
                                                onsubmit="return confirm('Are you sure you want to delete this subcell? All associated walks will also be deleted.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-red-400 hover:text-red-300 transition-colors font-semibold">
                                                    🗑️ Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-16">
                                        <div class="text-center">
                                            <div class="max-w-md mx-auto">
                                                <svg class="w-24 h-24 text-gray-600 mx-auto mb-8 animate-pulse"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                                <h3 class="text-3xl font-bold text-white mb-4">No Subcells Yet</h3>
                                                <p class="text-gray-400 text-lg leading-relaxed mb-8">
                                                    Start by creating geographical areas for bird watching activities.
                                                </p>
                                                <a href="{{ route('subcells.create') }}"
                                                    class="gradient-accent text-white font-bold py-4 px-8 rounded-2xl transition-all duration-300 hover:scale-105 shadow-lg hover:shadow-xl flex items-center gap-2 justify-center mx-auto w-fit">
                                                    <span class="text-lg">🚀</span>
                                                    Create First Subcell
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination will be added if needed --}}
                {{-- @if ($subcells->hasPages())
                <div class="mt-8 bg-gray-800/50 backdrop-blur-sm px-6 py-4 rounded-2xl">
                    <div class="flex justify-center">
                        {{ $subcells->links() }}
                    </div>
                </div>
            @endif --}}
            </div>
        </div>
    </div>
</x-layouts.app>
