<x-layouts.app :title="'Walk Management'">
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

        .status-select {
            background: rgba(55, 65, 81, 0.5);
            border: 1px solid rgba(75, 85, 99, 0.3);
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            line-height: 1.25rem;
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
        <div
            class="absolute inset-0 bg-[radial-gradient(circle_at_20%_50%,rgba(120,119,198,0.1),transparent_50%),radial-gradient(circle_at_80%_20%,rgba(255,119,198,0.08),transparent_50%)] animate-pulse">
        </div>

        <div class="relative z-10 container-fluid px-4 py-16">
            <!-- Header Section -->
            <div class="text-center mb-16 animate-fade-in-up">
                <h1
                    class="bg-gradient-to-r from-blue-400 via-purple-400 to-pink-400 bg-clip-text text-transparent text-5xl md:text-6xl lg:text-7xl font-black mb-6 tracking-tight">
                    🚶 Walk Manager
                </h1>
                <p class="text-white/90 text-xl max-w-4xl mx-auto font-light leading-relaxed">
                    Organize and schedule bird watching walks across all subcells
                </p>
            </div>

            <!-- Filters Panel -->
            <div
                class="glass-effect rounded-3xl p-10 mb-12 animate-fade-in-up shadow-2xl border backdrop-blur-xl transition-all duration-500 hover:shadow-3xl">
                <form method="get" class="space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-8">

                        <!-- Subcell Filter -->
                        <div class="animate-fade-in-up">
                            <label class="block text-sm font-bold text-white mb-4 flex items-center gap-2">
                                <span class="text-lg">🏠</span>
                                Subcell
                            </label>
                            <select name="subcell"
                                class="w-full bg-gray-800/90 border-2 border-gray-600/30 rounded-2xl px-4 py-4 text-sm font-medium backdrop-blur-md shadow-lg focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 hover:bg-gray-800">
                                <option value="">All Subcells</option>
                                @foreach ($subcells as $s)
                                    <option value="{{ $s->id }}" @selected(request('subcell') == $s->id)>
                                        {{ $s->subcell }} - {{ $s->cellname }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Lead Filter -->
                        <div class="animate-fade-in-up">
                            <label class="block text-sm font-bold text-white mb-4 flex items-center gap-2">
                                <span class="text-lg">👤</span>
                                Lead
                            </label>
                            <select name="lead"
                                class="w-full bg-gray-800/90 border-2 border-gray-600/30 rounded-2xl px-4 py-4 text-sm font-medium backdrop-blur-md shadow-lg focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 hover:bg-gray-800">
                                <option value="">All Leads</option>
                                @foreach ($leads as $l)
                                    <option value="{{ $l }}" @selected(request('lead') == $l)>{{ $l }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Status Filter -->
                        <div class="animate-fade-in-up">
                            <label class="block text-sm font-bold text-white mb-4 flex items-center gap-2">
                                <span class="text-lg">📊</span>
                                Status
                            </label>
                            <select name="status"
                                class="w-full bg-gray-800/90 border-2 border-gray-600/30 rounded-2xl px-4 py-4 text-sm font-medium backdrop-blur-md shadow-lg focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 hover:bg-gray-800">
                                <option value="">Any Status</option>
                                @foreach (['COMPLETED', 'MISSED', 'PENDING', 'REJECTED', 'FORWARDED'] as $st)
                                    <option value="{{ $st }}" @selected(request('status') == $st)>{{ $st }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Start Date -->
                        <div class="animate-fade-in-up">
                            <label class="block text-sm font-bold text-white mb-4 flex items-center gap-2">
                                <span class="text-lg">📅</span>
                                Start Date
                            </label>
                            <input type="date" name="start_date"
                                class="w-full bg-gray-800/90 border-2 border-gray-600/30 rounded-2xl px-4 py-4 text-sm font-medium backdrop-blur-md shadow-lg focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 hover:bg-gray-800"
                                value="{{ request('start_date') }}">
                        </div>

                        <!-- End Date -->
                        <div class="animate-fade-in-up">
                            <label class="block text-sm font-bold text-white mb-4 flex items-center gap-2">
                                <span class="text-lg">📅</span>
                                End Date
                            </label>
                            <input type="date" name="end_date"
                                class="w-full bg-gray-800/90 border-2 border-gray-600/30 rounded-2xl px-4 py-4 text-sm font-medium backdrop-blur-md shadow-lg focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 hover:bg-gray-800"
                                value="{{ request('end_date') }}">
                        </div>

                        <!-- Apply Button -->
                        <div class="animate-fade-in-up mb-4 mt-10">
                            <button type="submit"
                                class="w-full gradient-accent hover:shadow-xl text-white font-bold py-4 px-6 rounded-2xl border border-white/20 transition-all duration-300 hover:scale-105 shadow-lg flex items-center justify-center gap-2">
                                <span class="text-lg">🔍</span>
                                Apply Filters
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Content Panel -->
            <div
                class="glass-effect rounded-3xl p-10 mb-12 animate-fade-in-up shadow-2xl border backdrop-blur-xl transition-all duration-500 hover:shadow-3xl max-w-full mx-auto">
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h2 class="text-3xl font-black text-white mb-2">Scheduled Activities</h2>
                        <p class="text-white/90">Manage all bird watching walk schedules</p>
                    </div>
                    <a href="{{ route('walks.create') }}"
                        class="gradient-accent hover:shadow-xl text-white font-bold py-4 px-6 rounded-2xl transition-all duration-300 hover:scale-105 shadow-lg flex items-center gap-2">
                        <span class="text-lg">🚶</span>
                        Schedule New Walk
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

                <div class="overflow-x-auto sticky-table max-h-[600px] overflow-y-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-700">
                                <th
                                    class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">
                                    📍 Subcell</th>
                                <th
                                    class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">
                                    👤 Lead Walker</th>
                                <th
                                    class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">
                                    📅 Date & Time</th>
                                <th
                                    class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">
                                    🔗 Group Link</th>
                                <th
                                    class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">
                                    📊 Status</th>
                                <th
                                    class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">
                                    ⚡ Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($walks as $walk)
                                <tr
                                    class="border-b border-gray-700/50 hover:bg-blue-900/20 transition-all duration-300 group">
                                    <td class="py-6 px-6">
                                        <div class="font-bold text-white">{{ $walk->subcell?->subcell ?? 'Unknown' }}
                                        </div>
                                        <div class="text-gray-400 text-sm">{{ $walk->subcell?->cellname ?? 'Unknown' }}
                                        </div>
                                    </td>
                                    <td class="py-6 px-6">
                                        <div class="font-bold text-white text-lg">{{ $walk->lead }}</div>
                                    </td>
                                    <td class="py-6 px-6">
                                        <div class="text-gray-300 font-mono text-sm">
                                            {{ $walk->slot ? \Carbon\Carbon::parse($walk->slot)->format('M j, Y H:i') : 'Not set' }}
                                        </div>
                                    </td>
                                    <td class="py-6 px-6">
                                        @if ($walk->grouplink)
                                            <a href="{{ $walk->grouplink }}" target="_blank"
                                                class="text-blue-400 hover:text-blue-300 transition-colors font-mono text-sm underline">
                                                WhatsApp Group
                                            </a>
                                        @else
                                            <span class="text-gray-500 text-sm">No link</span>
                                        @endif
                                    </td>
                                    <td class="py-6 px-6">
                                        @if (auth()->user()->isCoordinator())
                                            <form action="{{ route('walks.updateStatus', $walk) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                <select name="status" class="status-select"
                                                    onchange="this.form.submit()">
                                                    <option value="PENDING"
                                                        {{ $walk->status === 'PENDING' ? 'selected' : '' }}>⏳ Pending
                                                    </option>
                                                    <option value="COMPLETED"
                                                        {{ $walk->status === 'COMPLETED' ? 'selected' : '' }}>✅
                                                        Completed</option>
                                                    <option value="MISSED"
                                                        {{ $walk->status === 'MISSED' ? 'selected' : '' }}>❌ Missed
                                                    </option>
                                                    <option value="REJECTED"
                                                        {{ $walk->status === 'REJECTED' ? 'selected' : '' }}>🚫
                                                        Rejected</option>
                                                    <option value="FORWARDED"
                                                        {{ $walk->status === 'FORWARDED' ? 'selected' : '' }}>➡️
                                                        Forwarded – Completed and sent for updation</option>
                                                </select>
                                            </form>
                                        @else
                                            @switch($walk->status)
                                                @case('PENDING')
                                                    <span
                                                        class="inline-flex items-center gap-2 bg-yellow-500/20 border border-yellow-500/30 text-yellow-300 px-3 py-1 rounded-full font-bold text-sm">
                                                        ⏳ Pending
                                                    </span>
                                                @break

                                                @case('COMPLETED')
                                                    <span
                                                        class="inline-flex items-center gap-2 bg-green-500/20 border border-green-500/30 text-green-300 px-3 py-1 rounded-full font-bold text-sm">
                                                        ✅ Completed
                                                    </span>
                                                @break

                                                @case('MISSED')
                                                    <span
                                                        class="inline-flex items-center gap-2 bg-red-500/20 border border-red-500/30 text-red-300 px-3 py-1 rounded-full font-bold text-sm">
                                                        ❌ Missed
                                                    </span>
                                                @break

                                                @case('REJECTED')
                                                    <span
                                                        class="inline-flex items-center gap-2 bg-gray-500/20 border border-gray-500/30 text-gray-300 px-3 py-1 rounded-full font-bold text-sm">
                                                        🚫 Rejected
                                                    </span>
                                                @break

                                                @case('FORWARDED')
                                                    <span
                                                        class="inline-flex items-center gap-2 bg-blue-500/20 border border-blue-500/30 text-blue-300 px-3 py-1 rounded-full font-bold text-sm">
                                                        ➡️ Forwarded – Completed and sent for updation
                                                    </span>
                                                @break
                                            @endswitch
                                        @endif
                                    </td>
                                    <td class="py-6 px-6">
                                        <div class="flex gap-3">
                                            @auth
                                                @if (auth()->user()->isCoordinator() || auth()->user()->isUserAdmin())
                                                    <!-- Coordinators and admins can edit all walks -->
                                                    <a href="{{ route('walks.edit', $walk) }}"
                                                        class="text-blue-400 hover:text-blue-300 transition-colors font-semibold">
                                                        ✏️ Edit
                                                    </a>
                                                    <span class="text-gray-600">•</span>
                                                    <form action="{{ route('walks.destroy', $walk) }}" method="POST"
                                                        class="inline"
                                                        onsubmit="return confirm('Are you sure you want to delete this walk?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="text-red-400 hover:text-red-300 transition-colors font-semibold">
                                                            🗑️ Delete
                                                        </button>
                                                    </form>
                                                @elseif(auth()->user()->isLead() && $walk->lead === auth()->user()->name)
                                                    <!-- Lead users can only edit their own walks -->
                                                    <a href="{{ route('walks.editForLead', $walk) }}"
                                                        class="text-blue-400 hover:text-blue-300 transition-colors font-semibold">
                                                        ✏️ Edit
                                                    </a>
                                                @endif
                                            @endauth
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-16">
                                            <div class="text-center">
                                                <div class="max-w-md mx-auto">
                                                    <svg class="w-24 h-24 text-gray-600 mx-auto mb-8 animate-pulse"
                                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                                    </svg>
                                                    <h3 class="text-3xl font-bold text-white mb-4">No Walks Scheduled</h3>
                                                    <p class="text-gray-400 text-lg leading-relaxed mb-8">
                                                        Start scheduling bird watching activities across different subcells.
                                                    </p>
                                                    <a href="{{ route('walks.create') }}"
                                                        class="gradient-accent text-white font-bold py-4 px-8 rounded-2xl transition-all duration-300 hover:scale-105 shadow-lg hover:shadow-xl flex items-center gap-2 justify-center mx-auto w-fit">
                                                        <span class="text-lg">🚀</span>
                                                        Schedule First Walk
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
                    {{-- @if ($walks->hasPages())
                <div class="mt-8 bg-gray-800/50 backdrop-blur-sm px-6 py-4 rounded-2xl">
                    <div class="flex justify-center">
                        {{ $walks->links() }}
                    </div>
                </div>
            @endif --}}
                </div>
            </div>
        </div>
    </x-layouts.app>
