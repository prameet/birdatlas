<x-layouts.app :title="'Edit Walk'">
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

        .form-input,
        .form-select {
            background: rgba(55, 65, 81, 0.5);
            border: 1px solid rgba(75, 85, 99, 0.3);
            color: white;
        }

        .form-input:focus,
        .form-select:focus {
            border-color: rgba(59, 130, 246, 0.5);
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
        }

        .form-label {
            color: rgba(229, 231, 235, 0.9);
            font-weight: 600;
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
                    ✏️ Edit Walk
                </h1>
                <p class="text-white/90 text-xl max-w-4xl mx-auto font-light leading-relaxed">
                    Update walk details and scheduling information
                </p>
            </div>

            <!-- Form Panel -->
            <div
                class="glass-effect rounded-3xl p-10 mb-12 animate-fade-in-up shadow-2xl border backdrop-blur-xl transition-all duration-500 hover:shadow-3xl max-w-full mx-auto">
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h2 class="text-3xl font-black text-white mb-2">Edit Walk Details</h2>
                        <p class="text-white/90">Modify the walk information below</p>
                    </div>
                    <a href="{{ route('walks.index') }}"
                        class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-3 px-5 rounded-2xl transition-all duration-300 hover:scale-105 shadow-lg">
                        ← Back to Walks
                    </a>
                </div>

                @if ($errors->any())
                    <div
                        class="bg-red-500/20 border border-red-500/30 text-red-300 px-6 py-4 rounded-2xl mb-8 backdrop-blur-sm">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="text-xl">❌</span>
                            <strong>Please fix the following errors:</strong>
                        </div>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Walk Info -->
                <div class="bg-blue-900/20 border border-blue-500/30 rounded-2xl p-6 mb-8">
                    <h3 class="text-lg font-bold text-blue-300 mb-4">ℹ️ Walk Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-400">Created:</span>
                            <span
                                class="text-white ml-2">{{ $walk->created_at ? $walk->created_at->format('M j, Y H:i') : 'N/A' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400">Walk ID:</span>
                            <span class="text-white ml-2">#{{ $walk->id }}</span>
                        </div>
                    </div>
                </div>

                <form action="{{ route('walks.update', $walk) }}" method="POST" class="space-y-8">
                    @csrf
                    @method('PUT')

                    <!-- Subcell Field -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label for="subcell_id" class="form-label block text-sm mb-3">📍 Subcell *</label>
                            <select id="subcell_id" name="subcell_id" required
                                class="form-select w-full px-4 py-4 rounded-2xl text-lg focus:outline-none transition-all duration-300">
                                <option value="">Select a subcell...</option>
                                @foreach ($subcells as $subcell)
                                    <option value="{{ $subcell->id }}"
                                        {{ old('subcell_id', $walk->subcell_id) == $subcell->id ? 'selected' : '' }}>
                                        {{ $subcell->display_name }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-2 text-sm text-gray-400">Choose the subcell where this walk will take place.
                            </p>
                        </div>

                        <!-- Lead Field -->
                        <div>
                            <label for="lead" class="form-label block text-sm mb-3">👤 Lead Walker *</label>
                            <input type="text" id="lead" name="lead" value="{{ old('lead', $walk->lead) }}"
                                required maxlength="100"
                                class="form-input w-full px-4 py-4 rounded-2xl text-lg focus:outline-none transition-all duration-300">
                            <p class="mt-2 text-sm text-gray-400">Name of the person leading this walk.</p>
                        </div>
                    </div>

                    <!-- Slot Field -->
                    <div>
                        <label for="slot" class="form-label block text-sm mb-3">📅 Walk Date & Time *</label>
                        <input type="datetime-local" id="slot" name="slot"
                            value="{{ old('slot', $walk->slot ? \Carbon\Carbon::parse($walk->slot)->format('Y-m-d\TH:i') : '') }}"
                            required
                            class="form-input w-full px-4 py-4 rounded-2xl text-lg focus:outline-none transition-all duration-300">
                        <p class="mt-2 text-sm text-gray-400">Select the date and time when this walk will occur.</p>
                    </div>

                    <!-- Group Link Field -->
                    <div>
                        <label for="grouplink" class="form-label block text-sm mb-3">🔗 Group Link *</label>
                        <input type="url" id="grouplink" name="grouplink"
                            value="{{ old('grouplink', $walk->grouplink) }}" required maxlength="2083"
                            placeholder="https://chat.whatsapp.com/..."
                            class="form-input w-full px-4 py-4 rounded-2xl text-lg focus:outline-none transition-all duration-300">
                        <p class="mt-2 text-sm text-gray-400">WhatsApp group link for walk participants to join.</p>
                    </div>

                    <!-- Status Field -->
                    <div>
                        <label for="status" class="form-label block text-sm mb-3">📊 Walk Status *</label>
                        <select id="status" name="status" required
                            class="form-select w-full px-4 py-4 rounded-2xl text-lg focus:outline-none transition-all duration-300">
                            <option value="PENDING" {{ old('status', $walk->status) === 'PENDING' ? 'selected' : '' }}>
                                ⏳ Pending - Walk scheduled</option>
                            <option value="COMPLETED"
                                {{ old('status', $walk->status) === 'COMPLETED' ? 'selected' : '' }}>✅ Completed - Walk
                                finished successfully</option>
                            <option value="MISSED" {{ old('status', $walk->status) === 'MISSED' ? 'selected' : '' }}>❌
                                Missed - Walk did not happen</option>
                            <option value="REJECTED"
                                {{ old('status', $walk->status) === 'REJECTED' ? 'selected' : '' }}>🚫 Rejected - Walk
                                cancelled</option>
                            <option value="FORWARDED"
                                {{ old('status', $walk->status) === 'FORWARDED' ? 'selected' : '' }}>➡️ Forwarded –
                                Completed and sent for updation</option>
                        </select>
                        <p class="mt-2 text-sm text-gray-400">Update the current status of this walk.</p>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex gap-4 pt-6">
                        <button type="submit"
                            class="w-full gradient-accent hover:shadow-xl text-white font-bold py-4 px-6 rounded-2xl border border-white/20 transition-all duration-300 hover:scale-105 shadow-lg flex items-center justify-center gap-2">
                            <span class="text-xl">💾</span>
                            Update Walk
                        </button>
                        <a href="{{ route('walks.index') }}"
                            class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-4 px-8 rounded-2xl transition-all duration-300 hover:scale-105 shadow-lg">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
