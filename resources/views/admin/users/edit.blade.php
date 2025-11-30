<x-layouts.app :title="'Edit User'">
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

    .gradient-danger {
        background: linear-gradient(135deg, theme('colors.red.500'), theme('colors.pink.600'));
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

    .form-select {
        background: rgba(55, 65, 81, 0.5);
        border: 1px solid rgba(75, 85, 99, 0.3);
        color: white;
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
                ✏️ Edit User
            </h1>
            <p class="text-white/90 text-xl max-w-4xl mx-auto font-light leading-relaxed">
                Update user information and permissions
            </p>
        </div>

        <!-- Form Panel -->
        <div class="glass-effect rounded-3xl p-10 mb-12 animate-fade-in-up shadow-2xl border backdrop-blur-xl transition-all duration-500 hover:shadow-3xl max-w-full mx-auto">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-3xl font-black text-white mb-2">Edit User Details</h2>
                    <p class="text-white/90">Modify the user information below</p>
                </div>
                <a href="{{ route('admin.users.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-3 px-5 rounded-2xl transition-all duration-300 hover:scale-105 shadow-lg">
                    ← Back to Users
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

            <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')

                <!-- Name Field -->
                <div>
                    <label for="name" class="form-label block text-sm mb-3">👤 Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                           class="form-input w-full px-4 py-4 rounded-2xl text-lg focus:outline-none transition-all duration-300">
                    <p class="mt-2 text-sm text-gray-400">Enter the user's full name as it should appear in the system.</p>
                </div>

                <!-- Email Field -->
                <div>
                    <label for="email" class="form-label block text-sm mb-3">📧 Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="form-input w-full px-4 py-4 rounded-2xl text-lg focus:outline-none transition-all duration-300">
                    <p class="mt-2 text-sm text-gray-400">This will be used for login and account recovery.</p>
                </div>

                <!-- Role Field -->
                <div>
                    <label for="role" class="form-label block text-sm mb-3">🛡️ User Role</label>
                    <select id="role" name="role" required
                            class="form-select w-full px-4 py-4 rounded-2xl text-lg focus:outline-none transition-all duration-300">
                        <option value="">Select a role...</option>
                        <option value="lead" {{ old('role', $user->role) == 'lead' ? 'selected' : '' }}>🌟 Lead - Basic user access</option>
                        <option value="coordinator" {{ old('role', $user->role) == 'coordinator' ? 'selected' : '' }}>🎯 Coordinator - Can manage subcells and walks</option>
                        <option value="useradmin" {{ old('role', $user->role) == 'useradmin' ? 'selected' : '' }}>👑 Admin - Full administrative access</option>
                    </select>
                    <p class="mt-2 text-sm text-gray-400">Choose the appropriate permission level for this user.</p>
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="form-label block text-sm mb-3">🔒 Change Password (Optional)</label>
                    <input type="password" id="password" name="password"
                           class="form-input w-full px-4 py-4 rounded-2xl text-lg focus:outline-none transition-all duration-300">
                    <p class="mt-2 text-sm text-gray-400">Leave blank to keep the current password. Minimum 8 characters if changing.</p>
                </div>

                <!-- Password Confirmation -->
                <div>
                    <label for="password_confirmation" class="form-label block text-sm mb-3">🔒 Confirm New Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-input w-full px-4 py-4 rounded-2xl text-lg focus:outline-none transition-all duration-300">
                    <p class="mt-2 text-sm text-gray-400">Only required if changing the password above.</p>
                </div>

                <!-- User Info -->
                <div class="bg-blue-900/20 border border-blue-500/30 rounded-2xl p-6">
                    <h3 class="text-lg font-bold text-blue-300 mb-3">ℹ️ User Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-400">Created:</span>
                            <span class="text-white ml-2">{{ $user->created_at->format('M j, Y') }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400">Last Updated:</span>
                            <span class="text-white ml-2">{{ $user->updated_at->format('M j, Y') }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400">Email Verified:</span>
                            <span class="text-white ml-2">{{ $user->email_verified_at ? 'Yes' : 'No' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400">Initials:</span>
                            <span class="text-white ml-2">{{ $user->initials() }}</span>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex gap-4 pt-6">
                    <button type="submit" class="w-full gradient-accent hover:shadow-xl text-white font-bold py-4 px-6 rounded-2xl border border-white/20 transition-all duration-300 hover:scale-105 shadow-lg flex items-center justify-center gap-2">
                        <span class="text-xl">💾</span>
                        Update User
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-4 px-8 rounded-2xl transition-all duration-300 hover:scale-105 shadow-lg">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
</x-layouts.app>
