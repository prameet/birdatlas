<x-layouts.app :title="'Create Page'">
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
</style>

<div class="min-h-screen  transition-all duration-500">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_50%,rgba(120,119,198,0.1),transparent_50%),radial-gradient(circle_at_80%_20%,rgba(255,119,198,0.08),transparent_50%)] animate-pulse"></div>

    <div class="relative z-10 container-fluid px-4 py-16">
        <!-- Header Section -->
        <div class="text-center mb-16 animate-fade-in-up">
            <h1 class="bg-gradient-to-r from-blue-400 via-purple-400 to-pink-400 bg-clip-text text-transparent text-5xl md:text-6xl lg:text-7xl font-black mb-6 tracking-tight">
                ✍️ Create Page
            </h1>
            <p class="text-white/90 text-xl max-w-4xl mx-auto font-light leading-relaxed">
                Craft compelling content for your next web page
            </p>
        </div>

        <!-- Navigation -->
        <div class="max-w-full mx-auto mb-8">
            <a href="{{ route('admin.pages.index') }}" class="text-blue-400 hover:text-blue-300 transition-colors font-semibold text-lg flex items-center gap-2 mb-8">
                ← Back to Page Manager
            </a>
        </div>

        <!-- Form Panel -->
        <div class="glass-effect rounded-3xl p-10 animate-fade-in-up shadow-2xl border backdrop-blur-xl transition-all duration-500 hover:shadow-3xl max-w-full mx-auto">
            <div class="mb-8">
                <h2 class="text-3xl font-black text-white mb-2">📝 New Page Details</h2>
                <p class="text-white/90">Fill in the details below to create your new page</p>
            </div>

            <form action="{{ route('admin.pages.store') }}" method="POST" class="space-y-8">
                @csrf

                <!-- Basic Information Section -->
                <div class="bg-gray-800/50 backdrop-blur-sm p-8 rounded-2xl border border-gray-700/50">
                    <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                        📋 Basic Information
                        <span class="text-red-400">*</span>
                    </h3>
                    <div class="space-y-6">
                        <div>
                            <label for="title" class="block text-sm font-bold text-white mb-3">Page Title *</label>
                            <input type="text" name="title" id="title" value="{{ old('title') }}"
                                   class="w-full bg-gray-800/90 border-2 border-gray-600/30 rounded-2xl px-6 py-4 text-white placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition-all duration-300"
                                   placeholder="Enter a compelling page title"
                                   required>
                            @error('title')
                                <p class="mt-2 text-sm text-red-400 flex items-center gap-2">
                                    ⚠️ {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="content" class="block text-sm font-bold text-white mb-3">Page Content *</label>
                            <textarea name="content" id="content" rows="12"
                                      class="w-full bg-gray-800/90 border-2 border-gray-600/30 rounded-2xl px-6 py-4 text-white placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 resize-vertical"
                                      placeholder="Write your page content here. HTML is supported."
                                      required>{{ old('content') }}</textarea>
                            <p class="mt-2 text-sm text-gray-400 flex items-center gap-2">
                                📝 HTML formatting is supported for rich content
                            </p>
                            @error('content')
                                <p class="mt-2 text-sm text-red-400 flex items-center gap-2">
                                    ⚠️ {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- SEO Section -->
                <div class="bg-blue-950/50 backdrop-blur-sm p-8 rounded-2xl border border-blue-900/50">
                    <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                        🔍 Search Engine Optimization
                        <span class="text-sm text-gray-400 font-normal">(Optional)</span>
                    </h3>
                    <div class="space-y-6">
                        <div>
                            <label for="meta_title" class="block text-sm font-bold text-white mb-3">Meta Title</label>
                            <input type="text" name="meta_title" id="meta_title" value="{{ old('meta_title') }}"
                                   class="w-full bg-gray-800/90 border-2 border-gray-600/30 rounded-2xl px-6 py-4 text-white placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition-all duration-300"
                                   placeholder="Custom meta title (optional)">
                            <p class="mt-2 text-sm text-gray-400 flex items-center gap-2">
                                📋 Title shown in search results. Blank uses page title.
                            </p>
                            @error('meta_title')
                                <p class="mt-2 text-sm text-red-400 flex items-center gap-2">
                                    ⚠️ {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label for="meta_description" class="block text-sm font-bold text-white mb-3">Meta Description</label>
                            <textarea name="meta_description" id="meta_description" rows="3"
                                      class="w-full bg-gray-800/90 border-2 border-gray-600/30 rounded-2xl px-6 py-4 text-white placeholder-gray-400 focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition-all duration-300 resize-none"
                                      placeholder="Brief description for search engines">{{ old('meta_description') }}</textarea>
                            <p class="mt-2 text-sm text-gray-400 flex items-center gap-2">
                                📝 Description shown in search results (max 500 characters)
                            </p>
                            @error('meta_description')
                                <p class="mt-2 text-sm text-red-400 flex items-center gap-2">
                                    ⚠️ {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Publishing Section -->
                <div class="bg-emerald-950/50 backdrop-blur-sm p-8 rounded-2xl border border-emerald-900/50">
                    <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-3">
                        🚀 Publishing Settings
                    </h3>
                    <div class="space-y-6">
                        <div class="flex items-center">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                                   class="w-5 h-5 bg-gray-800/90 border-2 border-gray-600/30 rounded-lg text-emerald-500 focus:ring-emerald-500 focus:ring-4 focus:ring-emerald-500/20 transition-all duration-300">
                            <label class="ml-3 text-lg font-medium text-white cursor-pointer">
                                🟢 Publish Page Immediately
                            </label>
                        </div>
                        <p class="text-sm text-gray-400 flex items-start gap-2 ml-8">
                            📊 When enabled, this page will be publicly visible to all visitors
                        </p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end gap-4 pt-8 border-t border-gray-700/50">
                    <a href="{{ route('admin.pages.index') }}" class="bg-gray-700/90 hover:bg-gray-600/90 text-white font-bold py-4 px-8 rounded-2xl transition-all duration-300 hover:scale-105 shadow-lg backdrop-blur-sm border border-gray-600/30 flex items-center gap-2">
                        <span>↩️</span>
                        Cancel
                    </a>
                    <button type="submit" class="gradient-accent hover:shadow-xl text-white font-bold py-4 px-8 rounded-2xl transition-all duration-300 hover:scale-105 shadow-lg flex items-center gap-2">
                        <span>✨</span>
                        Create Page
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</x-layouts.app>
