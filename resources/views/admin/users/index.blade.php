<x-layouts.app :title="'User Management'">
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

    .gradient-warning {
        background: linear-gradient(135deg, theme('colors.yellow.500'), theme('colors.orange.600'));
    }

    .gradient-danger {
        background: linear-gradient(135deg, theme('colors.red.500'), theme('colors.pink.600'));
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
        <!-- Header Section -->
        <div class="text-center mb-16 animate-fade-in-up">
            <h1 class="bg-gradient-to-r from-blue-400 via-purple-400 to-pink-400 bg-clip-text text-transparent text-5xl md:text-6xl lg:text-7xl font-black mb-6 tracking-tight">
                👥 User Manager
            </h1>
            <p class="text-white/90 text-xl max-w-4xl mx-auto font-light leading-relaxed">
                Manage system users and their permissions
            </p>
        </div>

        <!-- Content Panel -->
        <div class="glass-effect rounded-3xl p-10 mb-12 animate-fade-in-up shadow-2xl border backdrop-blur-xl transition-all duration-500 hover:shadow-3xl max-w-full mx-auto">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-3xl font-black text-white mb-2">User Management</h2>
                    <p class="text-white/90">Create and manage system users</p>
                </div>
                <a href="{{ route('admin.users.create') }}" class="gradient-accent hover:shadow-xl text-white font-bold py-4 px-6 rounded-2xl transition-all duration-300 hover:scale-105 shadow-lg flex items-center gap-2">
                    <span class="text-lg">✨</span>
                    Create User
                </a>
            </div>

            @if(session('success'))
                <div class="bg-emerald-500/20 border border-emerald-500/30 text-emerald-300 px-6 py-4 rounded-2xl mb-8 backdrop-blur-sm">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">✅</span>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-500/20 border border-red-500/30 text-red-300 px-6 py-4 rounded-2xl mb-8 backdrop-blur-sm">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">❌</span>
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            <div class="overflow-x-auto sticky-table max-h-[600px] overflow-y-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-700">
                            <th class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">👤 Name</th>
                            <th class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">📧 Email</th>
                            <th class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">🛡️ Role</th>
                            <th class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">📅 Created</th>
                            <th class="text-left font-bold text-white py-5 px-6 text-sm uppercase tracking-wide sticky top-0 z-10 bg-gray-800/95 backdrop-blur-sm border-b-2 border-gray-600/50">⚡ Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr class="border-b border-gray-700/50 hover:bg-blue-900/20 transition-all duration-300 group">
                                <td class="py-6 px-6">
                                    <div class="font-bold text-white text-lg">{{ $user->name }}</div>
                                    <div class="text-gray-400 text-sm">{{ $user->initials() }}</div>
                                </td>
                                <td class="py-6 px-6">
                                    <div class="text-gray-300 font-mono text-sm">{{ $user->email }}</div>
                                </td>
                                <td class="py-6 px-6">
                                    @switch($user->role)
                                        @case('useradmin')
                                            <span class="inline-flex items-center gap-2 bg-purple-500/20 border border-purple-500/30 text-purple-300 px-4 py-2 rounded-full font-bold text-xs uppercase tracking-wide">
                                                <span>👑</span> Admin
                                            </span>
                                            @break
                                        @case('coordinator')
                                            <span class="inline-flex items-center gap-2 bg-blue-500/20 border border-blue-500/30 text-blue-300 px-4 py-2 rounded-full font-bold text-xs uppercase tracking-wide">
                                                <span>🎯</span> Coordinator
                                            </span>
                                            @break
                                        @case('lead')
                                            <span class="inline-flex items-center gap-2 bg-green-500/20 border border-green-500/30 text-green-300 px-4 py-2 rounded-full font-bold text-xs uppercase tracking-wide">
                                                <span>🌟</span> Lead
                                            </span>
                                            @break
                                    @endswitch
                                </td>
                                <td class="py-6 px-6 text-gray-400">
                                    {{ $user->created_at->diffForHumans() }}
                                </td>
                                <td class="py-6 px-6">
                                    <div class="flex gap-3">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-400 hover:text-blue-300 transition-colors font-semibold">
                                            ✏️ Edit
                                        </a>
                                        @if($user->id != auth()->id())
                                            <span class="text-gray-600">•</span>
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-400 hover:text-red-300 transition-colors font-semibold">
                                                    🗑️ Delete
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-16">
                                    <div class="text-center">
                                        <div class="max-w-md mx-auto">
                                            <svg class="w-24 h-24 text-gray-600 mx-auto mb-8 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                                            </svg>
                                            <h3 class="text-3xl font-bold text-white mb-4">No Users Yet</h3>
                                            <p class="text-gray-400 text-lg leading-relaxed mb-8">
                                                Start by creating your first user account.
                                            </p>
                                            <a href="{{ route('admin.users.create') }}" class="gradient-accent text-white font-bold py-4 px-8 rounded-2xl transition-all duration-300 hover:scale-105 shadow-lg hover:shadow-xl flex items-center gap-2 justify-center mx-auto w-fit">
                                                <span class="text-lg">🚀</span>
                                                Create First User
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="mt-8 bg-gray-800/50 backdrop-blur-sm px-6 py-4 rounded-2xl">
                    <div class="flex justify-center">
                        {{ $users->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
</x-layouts.app>
