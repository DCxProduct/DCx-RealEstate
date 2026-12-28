<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('currency_code', 3)->default('USD');
            $table->string('currency_symbol', 10)->default('$');
            $table->string('verified_properties_only', 3)->default('yes');
            $table->unsignedInteger('per_page_results')->default(20);
            $table->decimal('average_price_radius', 12, 2)->default(5000);
            $table->unsignedInteger('trial_period')->default(14);
            $table->string('footer_type')->default('footer1');
            $table->string('default_gateway')->nullable();
            $table->string('stripe_status')->default('inactive');
            $table->unsignedInteger('smtp_port')->nullable();
            foreach (['smtp_host', 'smtp_username', 'smtp_password', 'support_email',
                'stripe_publishable_key', 'stripe_secret_key', 'map_api_key',
                'facebook_link', 'twitter_link', 'whatsapp_link', 'instagram_link',
                'telegram_bot_token', 'telegram_chat_id', 'business_address',
                'header_logo', 'footer_logo', 'header_image', 'footer_image',
                'app_image', 'banner_image', 'ad_image'] as $column) {
                $table->text($column)->nullable();
            }
            $table->json('telegram_bot')->nullable();
            $table->json('facebook_groups')->nullable();
            $table->timestamps();
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('role');
            $table->json('permissions')->nullable();
            $table->timestamps();
        });

        foreach (['users', 'admins'] as $name) {
            Schema::create($name, function (Blueprint $table) use ($name) {
                $table->id();
                $table->string('name');
                $table->string('email')->nullable()->unique();
                $table->string('phone')->nullable()->unique();
                $table->string('password');
                $table->string('profile_picture')->nullable();
                $table->string('status')->nullable();
                if ($name === 'users') {
                    $table->string('role')->nullable();
                    $table->string('linked_with')->nullable();
                    $table->timestamp('email_verified_at')->nullable();
                    $table->unsignedBigInteger('current_plan')->nullable();
                    $table->timestamp('plan_expire_date')->nullable();
                } else {
                    $table->unsignedBigInteger('role')->nullable();
                }
                $table->rememberToken();
                $table->timestamps();
            });
        }

        foreach (['provinces' => null, 'districts' => 'province_code',
            'communes' => 'district_code', 'villages' => 'commune_code'] as $name => $parent) {
            Schema::create($name, function (Blueprint $table) use ($parent) {
                $table->id();
                $table->string('code', 32)->unique();
                $table->string('name_en');
                $table->string('name_km')->nullable();
                $table->string('image')->nullable();
                if ($parent !== null) {
                    $table->string($parent, 32)->index();
                }
                $table->timestamps();
            });
        }

        foreach (['property_types', 'other_rental_types', 'contract_types'] as $name) {
            Schema::create($name, function (Blueprint $table) {
                $table->id();
                $table->string('title_en');
                $table->string('title_km')->nullable();
                $table->string('icon')->nullable();
                $table->string('image')->nullable();
                $table->string('status')->default('active');
                $table->string('in_menu', 3)->default('no');
                $table->string('allow_amenities', 3)->default('no');
                foreach (['info', 'utilities', 'other_terms', 'variations'] as $column) {
                    $table->json($column)->nullable();
                }
                $table->timestamps();
            });
        }

        Schema::create('aminities', function (Blueprint $table) {
            $table->id();
            $table->string('title_en');
            $table->string('title_km')->nullable();
            $table->string('icon')->nullable();
            $table->json('property_type')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        foreach (['properties' => 'property_type', 'other_rentals' => 'type'] as $name => $type) {
            Schema::create($name, function (Blueprint $table) use ($type) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('user_type')->default('user')->index();
                $table->unsignedBigInteger($type)->nullable()->index();
                $table->string('slug')->unique();
                $table->string('title_en');
                $table->string('title_km')->nullable();
                $table->longText('description_en')->nullable();
                $table->longText('description_km')->nullable();
                $table->decimal('price', 16, 2)->default(0);
                $table->string('status')->default('pending')->index();
                $table->string('is_featured', 3)->default('no');
                $table->text('contact')->nullable();
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 11, 7)->nullable();
                foreach (['province', 'district', 'commune', 'village'] as $column) {
                    $table->string($column, 32)->nullable()->index();
                }
                foreach (['street', 'home', 'thumbnail'] as $column) {
                    $table->string($column)->nullable();
                }
                $table->text('address')->nullable();
                foreach (['info', 'utilities', 'others', 'amenities', 'variations', 'gallery'] as $column) {
                    $table->json($column)->nullable();
                }
                $table->unsignedBigInteger('views')->default(0);
                $table->unsignedBigInteger('impressions')->default(0);
                $table->timestamps();
            });
        }

        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('title_en');
            $table->string('title_km')->nullable();
            $table->decimal('monthly_price', 12, 2)->default(0);
            $table->decimal('yearly_price', 12, 2)->default(0);
            $table->integer('allowed_properties')->default(0);
            foreach (['get_market_price', 'social_media_boost', 'access_downloads',
                'access_affiliates', 'enable_trial'] as $column) {
                $table->string($column, 3)->default('no');
            }
            $table->string('status')->default('inactive');
            $table->timestamps();
        });

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('hash')->unique();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('plan_id')->index();
            $table->timestamp('subscribe_date')->nullable();
            $table->timestamp('expiry_date')->nullable()->index();
            $table->string('type')->default('subscription');
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('status')->default('inactive');
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('plan_id')->index();
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('payment_proof')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title_en');
            $table->string('title_km')->nullable();
            $table->longText('description_en')->nullable();
            $table->longText('description_km')->nullable();
            $table->string('status')->default('active');
            $table->string('in_header', 3)->default('no');
            $table->string('in_footer', 3)->default('no');
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        Schema::create('affiliate_services', function (Blueprint $table) {
            $table->id();
            $table->string('title_en');
            $table->string('title_km')->nullable();
            $table->string('logo')->nullable();
            $table->text('contact')->nullable();
            $table->text('link')->nullable();
            $table->timestamps();
        });

        Schema::create('downloads', function (Blueprint $table) {
            $table->id();
            $table->string('title_en');
            $table->string('title_km')->nullable();
            $table->string('file');
            $table->timestamps();
        });

        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('property_id')->index();
            $table->string('type')->default('property');
            $table->decimal('score', 3, 1)->default(0);
            $table->text('comments')->nullable();
            $table->json('gallery')->nullable();
            $table->timestamps();
        });

        Schema::create('wishlist', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->ipAddress('ip_address')->nullable();
            $table->unsignedBigInteger('property_id')->index();
            $table->string('type')->default('property');
            $table->timestamps();
        });

        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->unsignedBigInteger('property_id')->index();
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('email')->nullable();
            $table->string('contact')->nullable();
            $table->date('date');
            $table->time('time');
            $table->text('message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['appointments', 'wishlist', 'ratings', 'downloads', 'affiliate_services',
            'testimonials', 'pages', 'payments', 'subscriptions', 'plans', 'other_rentals',
            'properties', 'aminities', 'contract_types', 'other_rental_types', 'property_types',
            'villages', 'communes', 'districts', 'provinces', 'admins', 'users', 'roles', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
