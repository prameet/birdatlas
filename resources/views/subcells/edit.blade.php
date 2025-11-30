<x-layouts.app :title="'Edit Subcell'">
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

    .form-input {
        background: rgba(55, 65, 81, 0.5);
        border: 1px solid rgba(75, 85, 99, 0.3);
        color: white;
    }

    .form-input:focus {
        border-color: rgba(59, 130, 246, 0.5);
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
    }

    .form-label {
        color: rgba(229, 231, 235, 0.9);
        font-weight: 600;
    }
</style>

<div class="min-h-screen  transition-all duration-500">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_50%,rgba(120,119,198,0.1),transparent_50%),radial-gradient(circle_at_80%_20%,rgba(255,119,198,0.08),transparent_50%)] animate-pulse"></div>

    <div class="relative z-10 container-fluid px-4 py-16">
        <!-- Header Section -->
        <div class="text-center mb-16 animate-fade-in-up">
            <h1 class="bg-gradient-to-r from-blue-400 via-purple-400 to-pink-400 bg-clip-text text-transparent text-5xl md:text-6xl lg:text-7xl font-black mb-6 tracking-tight">
                ✏️ Edit Subcell
            </h1>
            <p class="text-white/90 text-xl max-w-4xl mx-auto font-light leading-relaxed">
                Update subcell information and geographical details
            </p>
        </div>

        <!-- Form Panel -->
        <div class="glass-effect rounded-3xl p-10 mb-12 animate-fade-in-up shadow-2xl border backdrop-blur-xl transition-all duration-500 hover:shadow-3xl max-w-full mx-auto">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-3xl font-black text-white mb-2">Edit Subcell Details</h2>
                    <p class="text-white/90">Modify the subcell information below</p>
                </div>
                <a href="{{ route('subcells.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-3 px-5 rounded-2xl transition-all duration-300 hover:scale-105 shadow-lg">
                    ← Back to Subcells
                </a>
            </div>

            @if($errors->any())
                <div class="bg-red-500/20 border border-red-500/30 text-red-300 px-6 py-4 rounded-2xl mb-8 backdrop-blur-sm">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="text-xl">❌</span>
                        <strong>Please fix the following errors:</strong>
                    </div>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Subcell Info -->
            <div class="bg-blue-900/20 border border-blue-500/30 rounded-2xl p-6 mb-8">
                <h3 class="text-lg font-bold text-blue-300 mb-4">ℹ️ Subcell Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-400">Total Walks:</span>
                        <span class="text-white ml-2">{{ $subcell->walks->count() }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400">Completed Walks:</span>
                        <span class="text-white ml-2">{{ $subcell->getCompletedAttribute() }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400">Coming Up:</span>
                        <span class="text-white ml-2">{{ $subcell->getComingUpAttribute() }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400">Subcell ID:</span>
                        <span class="text-white ml-2">#{{ $subcell->id }}</span>
                    </div>
                </div>
            </div>

            <form action="{{ route('subcells.update', $subcell) }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')

                <!-- Cluster Field -->
                <div>
                    <label for="cluster" class="form-label block text-sm mb-3">🏢 Cluster Number *</label>
                    <input type="number" id="cluster" name="cluster" value="{{ old('cluster', $subcell->cluster) }}" required
                           class="form-input w-full px-4 py-4 rounded-2xl text-lg focus:outline-none transition-all duration-300" min="1">
                    <p class="mt-2 text-sm text-gray-400">Enter the cluster number this subcell belongs to.</p>
                </div>

                <!-- Subcell Field -->
                <div>
                    <label for="subcell" class="form-label block text-sm mb-3">📍 Subcell Number *</label>
                    <input type="number" id="subcell" name="subcell" value="{{ old('subcell', $subcell->subcell) }}" required
                           class="form-input w-full px-4 py-4 rounded-2xl text-lg focus:outline-none transition-all duration-300" min="1">
                    <p class="mt-2 text-sm text-gray-400">Unique identifier for this subcell within its cluster.</p>
                </div>

                <!-- Cell Name Field -->
                <div>
                    <label for="cellname" class="form-label block text-sm mb-3">🏷️ Cell Name *</label>
                    <input type="text" id="cellname" name="cellname" value="{{ old('cellname', $subcell->cellname) }}" required maxlength="100"
                           class="form-input w-full px-4 py-4 rounded-2xl text-lg focus:outline-none transition-all duration-300">
                    <p class="mt-2 text-sm text-gray-400">Human-readable name for this subcell location.</p>
                </div>

                <!-- Place Field -->
                <div>
                    <label for="place" class="form-label block text-sm mb-3">📌 Place</label>
                    <input type="text" id="place" name="place" value="{{ old('place', $subcell->place) }}" maxlength="200"
                           class="form-input w-full px-4 py-4 rounded-2xl text-lg focus:outline-none transition-all duration-300">
                    <p class="mt-2 text-sm text-gray-400">Optional: Additional location details or landmark.</p>
                </div>

                <!-- Startup Completed Field -->
                <div>
                    <label for="startupcompleted" class="form-label block text-sm mb-3">✅ Startup Completed</label>
                    <input type="number" id="startupcompleted" name="startupcompleted" value="{{ old('startupcompleted', $subcell->startupcompleted) }}"
                           class="form-input w-full px-4 py-4 rounded-2xl text-lg focus:outline-none transition-all duration-300" min="0">
                    <p class="mt-2 text-sm text-gray-400">Number of completed startup walks for this subcell.</p>
                </div>

                <!-- Submit Buttons -->
                <div class="flex gap-4 pt-6">
                    <button type="submit" class="w-full gradient-accent hover:shadow-xl text-white font-bold py-4 px-6 rounded-2xl border border-white/20 transition-all duration-300 hover:scale-105 shadow-lg flex items-center justify-center gap-2">
                        <span class="text-xl">💾</span>
                        Update Subcell
                    </button>
                    <a href="{{ route('subcells.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-4 px-8 rounded-2xl transition-all duration-300 hover:scale-105 shadow-lg">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
</x-layouts.app>
