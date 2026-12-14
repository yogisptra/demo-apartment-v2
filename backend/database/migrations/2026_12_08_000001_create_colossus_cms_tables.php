<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Hero 3-Slide Building Showcase
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('index_label', 10)->default('01');
            $table->string('title');
            $table->string('image_path');
            $table->string('object_position')->default('center center');
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Dynamic Content Sections (Hero Text, Portfolio Header, Sanctuary Header, Advisory, Banner Break, Contact)
        Schema::create('content_sections', function (Blueprint $table) {
            $table->id();
            $table->string('section_key')->unique();
            $table->string('eyebrow')->nullable();
            $table->string('title')->nullable();
            $table->string('italic_part')->nullable();
            $table->text('subtitle')->nullable();
            $table->string('cta_text')->nullable();
            $table->string('image_path')->nullable();
            $table->json('payload')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. Curated Residence Units / Listings (Colossus Portfolio)
        Schema::create('unit_types', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('code')->nullable();          // 'UNIT 2BR-A'
            $table->string('tag')->default('EXCLUSIVE'); // 'EXCLUSIVE', 'CORNER SUITE', etc.
            $table->string('title');                     // '2 Bedroom Type A Residence'
            $table->string('category');                  // '2 Bedroom', '3 Bedroom', '4 Bedroom', 'Penthouse'
            $table->string('zone_key');                  // 'Mid Zone', 'High Zone', 'Apex Zone'
            $table->string('zone_label');                // 'SUDIRMAN CBD • LEVEL 10 – 28'
            $table->unsignedTinyInteger('beds')->default(2);
            $table->unsignedTinyInteger('baths')->default(2);
            $table->string('size');                      // '175 sqm'
            $table->string('facing')->nullable();        // 'North Facing • Thamrin & Monas'
            $table->decimal('price_num', 8, 2)->default(14.50); // numeric in Billions (M)
            $table->string('starting_price');            // 'Rp 14.500.000.000'
            $table->string('status')->default('Available'); // 'Available', 'Limited', 'Signature'
            $table->string('cover_image');
            $table->string('view_image')->nullable();
            $table->string('view_label')->nullable();
            $table->text('description')->nullable();
            $table->json('specs')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 4. Show Unit Gallery Photos per Unit
        Schema::create('show_unit_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_type_id')->constrained()->cascadeOnDelete();
            $table->string('image_path');
            $table->string('caption');
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // 5. Architectural Floor Plans per Unit
        Schema::create('floor_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_type_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('size')->nullable();
            $table->string('image_path');
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // 6. Sanctuary & Facilities Portrait Cards (with multi-image galleries)
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique()->nullable();
            $table->string('count_label');               // 'LEVEL 42 CLUBHOUSE'
            $table->string('title');                     // 'Sky Lounge & Library'
            $table->text('description');
            $table->string('image_path');
            $table->json('gallery')->nullable();         // [{src, label}, ...]
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 7. Transit Accessibility Strip Milestones
        Schema::create('transit_routes', function (Blueprint $table) {
            $table->id();
            $table->string('mins', 30);                  // '5 Mins'
            $table->string('label');                     // 'Bundaran HI • Plaza Indonesia'
            $table->string('map_url')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 8. Personal Advisory Pillars (4 stacked rows with fine icons)
        Schema::create('advisory_pillars', function (Blueprint $table) {
            $table->id();
            $table->string('icon', 40)->default('key');  // 'key', 'trend', 'landmark', 'chart'
            $table->string('title');
            $table->text('description');
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 9. Joint Venture Developer Partners
        Schema::create('developer_partners', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role')->nullable();
            $table->string('logo_path');
            $table->string('dark_logo_path')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 10. Global Design Consortium (NBBJ, ARUP, Super Potato, TROP...)
        Schema::create('consultants', function (Blueprint $table) {
            $table->id();
            $table->string('name');                      // 'NBBJ, USA'
            $table->string('role');                      // 'Main Architect'
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 11. Private Consultation Inquiries (Leads CRM)
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('interest')->nullable();
            $table->string('preferred_schedule')->nullable();
            $table->enum('status', ['new', 'contacted', 'scheduled', 'closed', 'cancelled'])->default('new');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 12. Market Insights Newsletter Subscribers
        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->timestamps();
        });

        // 13. Site, Contact & SEO Settings
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general'); // 'general', 'seo', 'contact'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('leads');
        Schema::dropIfExists('consultants');
        Schema::dropIfExists('developer_partners');
        Schema::dropIfExists('advisory_pillars');
        Schema::dropIfExists('transit_routes');
        Schema::dropIfExists('facilities');
        Schema::dropIfExists('floor_plans');
        Schema::dropIfExists('show_unit_photos');
        Schema::dropIfExists('unit_types');
        Schema::dropIfExists('content_sections');
        Schema::dropIfExists('hero_slides');
    }
};
