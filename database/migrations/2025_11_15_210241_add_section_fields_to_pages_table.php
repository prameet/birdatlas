<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            // Branding & Navigation
            $table->string('site_title')->nullable();
            $table->string('nav_about')->nullable();
            $table->string('nav_features')->nullable();
            $table->string('nav_contact')->nullable();

            // Hero Section
            $table->string('hero_title')->nullable();
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_button_text')->nullable();

            // Content Sections
            $table->string('features_title')->nullable();
            $table->longText('features_content')->nullable();
            $table->longText('about_content')->nullable();

            // Contact & Footer
            $table->string('contact_title')->nullable();
            $table->longText('contact_content')->nullable();
            $table->string('footer_brand')->nullable();
            $table->text('footer_description')->nullable();

            // Footer Navigation
            $table->string('footer_nav_title_1')->nullable();
            $table->string('footer_nav_title_2')->nullable();
            $table->string('footer_nav_title_3')->nullable();

            $table->string('footer_link_1_1')->nullable();
            $table->string('footer_link_1_2')->nullable();
            $table->string('footer_link_1_3')->nullable();
            $table->string('footer_link_1_4')->nullable();

            $table->string('footer_link_2_1')->nullable();
            $table->string('footer_link_2_2')->nullable();
            $table->string('footer_link_2_3')->nullable();
            $table->string('footer_link_2_4')->nullable();

            $table->string('footer_link_3_1')->nullable();
            $table->string('footer_link_3_2')->nullable();
            $table->string('footer_link_3_3')->nullable();

            // Copyright
            $table->string('footer_copyright')->nullable();
            $table->text('footer_tagline')->nullable();

            // Additional Sections
            $table->longText('additional_sections')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            // Reverse the column additions in reverse order
            $table->dropColumn([
                'site_title',
                'nav_about',
                'nav_features',
                'nav_contact',
                'hero_title',
                'hero_subtitle',
                'hero_button_text',
                'features_title',
                'features_content',
                'about_content',
                'contact_title',
                'contact_content',
                'footer_brand',
                'footer_description',
                'footer_nav_title_1',
                'footer_nav_title_2',
                'footer_nav_title_3',
                'footer_link_1_1',
                'footer_link_1_2',
                'footer_link_1_3',
                'footer_link_1_4',
                'footer_link_2_1',
                'footer_link_2_2',
                'footer_link_2_3',
                'footer_link_2_4',
                'footer_link_3_1',
                'footer_link_3_2',
                'footer_link_3_3',
                'footer_copyright',
                'footer_tagline',
                'additional_sections'
            ]);
        });
    }
};
