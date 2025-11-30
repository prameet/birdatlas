

<x-layouts.app :title="'Edit Page: ' . $page->title">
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
                ✏️ Edit Page
            </h1>
            <p class="text-white/90 text-xl max-w-4xl mx-auto font-light leading-relaxed">
                Fine-tune your content and publish with confidence
            </p>
        </div>

        <!-- Navigation -->
        <div class="max-w-7xl mx-auto mb-8">
            <a href="{{ route('admin.pages.index') }}" class="text-blue-400 hover:text-blue-300 transition-colors font-semibold text-lg flex items-center gap-2 mb-8">
                ← Back to Page Manager
            </a>
        </div>

        <!-- Form Panel -->
        <div class="glass-effect rounded-3xl p-10 animate-fade-in-up shadow-2xl border backdrop-blur-xl transition-all duration-500 hover:shadow-3xl max-w-7xl mx-auto">
            <div class="mb-8">
                <h2 class="text-3xl font-black text-white mb-2">📝 Editing: {{ $page->title }}</h2>
                <p class="text-white/90">Modify page content and settings</p>
            </div>

            <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')

                <!-- Basic Information -->
                <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">📋 Basic Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Title *</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $page->title) }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-600 bg-gray-800 text-white placeholder-gray-400 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 transition-all duration-300"
                                   placeholder="Enter a compelling page title"
                                   required>
                            @error('title')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="slug" class="block text-sm font-medium text-gray-300 mb-2">Slug *</label>
                            <input type="text" name="slug" id="slug" value="{{ old('slug', $page->slug) }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-600 bg-gray-700 text-gray-400 rounded-md shadow-sm cursor-not-allowed"
                                   readonly>
                            <p class="mt-1 text-sm text-gray-400">🔒 Slug cannot be modified</p>
                        </div>
                    </div>
                </div>

                <!-- SEO Section -->
                <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">🔍 SEO Settings</h3>
                    <div class="space-y-6">
                        <div>
                            <label for="meta_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Meta Title (optional)</label>
                            <input type="text" name="meta_title" id="meta_title" value="{{ old('meta_title', $page->meta_title) }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-600 bg-gray-700 text-gray-400 rounded-md shadow-sm cursor-not-allowed">
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Leave blank to use the page title</p>
                            @error('meta_title')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="meta_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Meta Description (optional)</label>
                            <textarea name="meta_description" id="meta_description" rows="3"
                                              class="mt-1 block w-full px-3 py-2 border border-gray-600 bg-gray-700 text-gray-400 rounded-md shadow-sm cursor-not-allowed rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('meta_description', $page->meta_description) }}</textarea>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">SEO description (max 500 characters)</p>
                            @error('meta_description')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Branding Section -->
                <div class="bg-blue-50 dark:bg-blue-950 p-6 rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">🏷️ Branding & Navigation</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="site_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Site Title</label>
                            <input type="text" name="site_title" id="site_title" value="{{ old('site_title', $page->site_title) }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-600 bg-gray-700 text-gray-400 rounded-md shadow-sm cursor-not-allowed focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="🐦 Bird Atlas">
                        </div>

                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label for="nav_about" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">About Nav Label</label>
                                <input type="text" name="nav_about" id="nav_about" value="{{ old('nav_about', $page->nav_about) }}"
                                       class="mt-1 block w-full px-3 py-2 border border-gray-600 bg-gray-700 text-gray-400 rounded-md shadow-sm cursor-not-allowed focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label for="nav_features" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Features Nav Label</label>
                                <input type="text" name="nav_features" id="nav_features" value="{{ old('nav_features', $page->nav_features) }}"
                                       class="mt-1 block w-full px-3 py-2 border border-gray-600 bg-gray-700 text-gray-400 rounded-md shadow-sm cursor-not-allowed focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label for="nav_contact" class="block text-sm font-medium text-gray-7 dark:text-gray-300 mb-2">Contact Nav Label</label>
                                <input type="text" name="nav_contact" id="nav_contact" value="{{ old('nav_contact', $page->nav_contact) }}"
                                       class="mt-1 block w-full px-3 py-2 border border-gray-600 bg-gray-700 text-gray-400 rounded-md shadow-sm cursor-not-allowed focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hero Section -->
                <div class="bg-gradient-to-r from-blue-50 to-purple-50 dark:from-blue-950 dark:to-purple-950 p-6 rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">🎯 Hero Section</h3>
                    <div class="space-y-6">
                        <div>
                            <label for="hero_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Hero Title</label>
                            <input type="text" name="hero_title" id="hero_title" value="{{ old('hero_title', $page->hero_title) }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-600 bg-gray-700 text-gray-400 rounded-md shadow-sm cursor-not-allowed focus:ring-purple-500 focus:border-purple-500">
                        </div>

                        <div>
                            <label for="hero_subtitle" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Hero Subtitle</label>
                            <textarea name="hero_subtitle" id="hero_subtitle" rows="2"
                                              class="mt-1 block w-full px-3 py-2 border border-gray-600 bg-gray-700 text-gray-400 rounded-md shadow-sm cursor-not-allowed focus:ring-purple-500 focus:border-purple-500">{{ old('hero_subtitle', $page->hero_subtitle) }}</textarea>
                        </div>

                        <div>
                            <label for="hero_button_text" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Hero Button Text</label>
                            <input type="text" name="hero_button_text" id="hero_button_text" value="{{ old('hero_button_text', $page->hero_button_text) }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-600 bg-gray-700 text-gray-400 rounded-md shadow-sm cursor-not-allowed focus:ring-purple-500 focus:border-purple-500">
                        </div>
                    </div>
                </div>

                <!-- Content Sections -->
                <div class="bg-green-50 dark:bg-green-950 p-6 rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">📄 Content Sections</h3>
                    <div class="space-y-6">
                        <div>
                            <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Main Content *</label>
                            <textarea name="content" id="content" rows="8"
                                              class="mt-1 block w-full px-3 py-2 border border-gray-600 bg-gray-700 text-gray-400 rounded-md shadow-sm cursor-not-allowed focus:ring-green-500 focus:border-green-500"
                                              required>{{ old('content', $page->content) }}</textarea>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">HTML formatting supported</p>
                            @error('content')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="features_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Features Section Title</label>
                            <input type="text" name="features_title" id="features_title" value="{{ old('features_title', $page->features_title) }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-600 bg-gray-700 text-gray-400 rounded-md shadow-sm cursor-not-allowed focus:ring-green-500 focus:border-green-500">
                        </div>

                        <div>
                            <label for="features_content" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Features Content</label>
                            <textarea name="features_content" id="features_content" rows="12"
                                              class="mt-1 block w-full px-3 py-2 border border-gray-600 bg-gray-700 text-gray-400 rounded-md shadow-sm cursor-not-allowed focus:ring-green-500 focus:border-green-500"
                                              placeholder="HTML content for features section">{{ old('features_content', $page->features_content) }}</textarea>
                        </div>

                        <div>
                            <label for="about_content" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">About Section</label>
                            <textarea name="about_content" id="about_content" rows="8"
                                              class="mt-1 block w-full px-3 py-2 border border-gray-600 bg-gray-700 text-gray-400 rounded-md shadow-sm cursor-not-allowed focus:ring-green-500 focus:border-green-500"
                                              placeholder="HTML content for about section">{{ old('about_content', $page->about_content) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Contact & Footer -->
                <div class="bg-purple-50 dark:bg-purple-950 p-6 rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">📞 Contact & Footer</h3>
                    <div class="space-y-6">
                        <div>
                            <label for="contact_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Contact Section Title</label>
                            <input type="text" name="contact_title" id="contact_title" value="{{ old('contact_title', $page->contact_title) }}"
                                   class="mt-1 block w-full px-3 py-2 border border-gray-600 bg-gray-700 text-gray-400 rounded-md shadow-sm cursor-not-allowed focus:ring-purple-500 focus:border-purple-500">
                        </div>

                        <div>
                            <label for="contact_content" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Contact Content</label>
                            <textarea name="contact_content" id="contact_content" rows="12"
                                              class="mt-1 block w-full px-3 py-2 border border-gray-600 bg-gray-700 text-gray-400 rounded-md shadow-sm cursor-not-allowed focus:ring-purple-500 focus:border-purple-500"
                                              placeholder="HTML content for contact section">{{ old('contact_content', $page->contact_content) }}</textarea>
                        </div>

                        <!-- Footer Section -->
                        <div class="border-t border-gray-600 pt-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="footer_brand" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Footer Brand</label>
                                    <input type="text" name="footer_brand" id="footer_brand" value="{{ old('footer_brand', $page->footer_brand) }}"
                                                   class="mt-1 block w-full px-3 py-2 border border-gray-600 bg-gray-700 text-gray-400 rounded-md shadow-sm cursor-not-allowed focus:ring-purple-500 focus:border-purple-500">
                                </div>

                                <div>
                                    <label for="footer_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Footer Description</label>
                                    <textarea name="footer_description" id="footer_description" rows="3"
                                                      class="mt-1 block w-full px-3 py-2 border border-gray-600 bg-gray-700 text-gray-400 rounded-md shadow-sm cursor-not-allowed focus:ring-purple-500 focus:border-purple-500"
                                                      placeholder=">{{ old('footer_description', $page->footer_description) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Links -->
                <div class="bg-indigo-50 dark:bg-indigo-950 p-6 rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">🔗 Footer Navigation Links</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Column 1 -->
                        <div>
                            <label for="footer_nav_title_1" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Column 1 Title</label>
                            <input type="text" name="footer_nav_title_1" id="footer_nav_title_1" value="{{ old('footer_nav_title_1', $page->footer_nav_title_1) }}"
                                           class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <div class="mt-3 space-y-2">
                                <input type="text" name="footer_link_1_1" value="{{ old('footer_link_1_1', $page->footer_link_1_1) }}"
                                               placeholder="Link 1" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <input type="text" name="footer_link_1_2" value="{{ old('footer_link_1_2', $page->footer_link_1_2) }}"
                                               placeholder="Link 2" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <input type="text" name="footer_link_1_3" value="{{ old('footer_link_1_3', $page->footer_link_1_3) }}"
                                               placeholder="Link 3" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <input type="text" name="footer_link_1_4" value="{{ old('footer_link_1_4', $page->footer_link_1_4) }}"
                                               placeholder="Link 4" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>

                        <!-- Column 2 -->
                        <div>
                            <label for="footer_nav_title_2" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Column 2 Title</label>
                            <input type="text" name="footer_nav_title_2" id="footer_nav_title_2" value="{{ old('footer_nav_title_2', $page->footer_nav_title_2) }}"
                                           class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <div class="mt-3 space-y-2">
                                <input type="text" name="footer_link_2_1" value="{{ old('footer_link_2_1', $page->footer_link_2_1) }}"
                                               placeholder="Link 1" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <input type="text" name="footer_link_2_2" value="{{ old('footer_link_2_2', $page->footer_link_2_2) }}"
                                               placeholder="Link 2" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <input type="text" name="footer_link_2_3" value="{{ old('footer_link_2_3', $page->footer_link_2_3) }}"
                                               placeholder="Link 3" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <input type="text" name="footer_link_2_4" value="{{ old('footer_link_2_4', $page->footer_link_2_4) }}"
                                               placeholder="Link 4" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>

                        <!-- Column 3 -->
                        <div>
                            <label for="footer_nav_title_3" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Column 3 Title</label>
                            <input type="text" name="footer_nav_title_3" id="footer_nav_title_3" value="{{ old('footer_nav_title_3', $page->footer_nav_title_3) }}"
                                           class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            <div class="mt-3 space-y-2">
                                <input type="text" name="footer_link_3_1" value="{{ old('footer_link_3_1', $page->footer_link_3_1) }}"
                                               placeholder="Link 1" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <input type="text" name="footer_link_3_2" value="{{ old('footer_link_3_2', $page->footer_link_3_2) }}"
                                               placeholder="Link 2" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <input type="text" name="footer_link_3_3" value="{{ old('footer_link_3_3', $page->footer_link_3_3) }}"
                                               placeholder="Link 3" class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Copyright -->
                <div class="bg-gray-50 dark:bg-gray-800 p-6 rounded-lg">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="footer_copyright" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Copyright Holder</label>
                            <input type="text" name="footer_copyright" id="footer_copyright" value="{{ old('footer_copyright', $page->footer_copyright) }}"
                                           class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md shadow-sm focus:ring-gray-500 focus:border-gray-500">
                        </div>

                        <div>
                            <label for="footer_tagline" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Copyright Tagline</label>
                            <input type="text" name="footer_tagline" id="footer_tagline" value="{{ old('footer_tagline', $page->footer_tagline) }}"
                                           class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md shadow-sm focus:ring-gray-500 focus:border-gray-500">
                        </div>
                    </div>
                </div>

                <!-- Additional Sections -->
                <div class="bg-yellow-50 dark:bg-yellow-950 p-6 rounded-lg">
                    <label for="additional_sections" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Additional Sections (Optional)</label>
                    <textarea name="additional_sections" id="additional_sections" rows="8"
                                      class="mt-1 block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500"
                                      placeholder="Any additional HTML sections you want to add">{{ old('additional_sections', $page->additional_sections) }}</textarea>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Raw HTML - will be inserted before the footer</p>
                </div>

                <!-- Status -->
                <div class="bg-red-50 dark:bg-red-950 p-6 rounded-lg">
                    <label class="flex items-center">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $page->is_active) ? 'checked' : '' }}
                                       class="rounded border-gray-300 dark:border-gray-600 text-red-600 shadow-sm focus:ring-red-500">
                                <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Publish this page (visible to users)</span>
                            </label>
                </div>

                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('admin.pages.index') }}" class="bg-gray-300 dark:bg-gray-700 hover:bg-gray-400 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 font-bold py-2 px-4 rounded">
                                Cancel
                            </a>
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                                Update Page
                            </button>
                        </div>
                    </form>
        </div>
    </div>
</div>
</x-layouts.app>
