<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brands', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('image')->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::table('products', function (Blueprint $t) {
            $t->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
        });
        Schema::create('reviews', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->string('name', 80);
            $t->unsignedTinyInteger('rating');
            $t->text('comment')->nullable();
            $t->boolean('is_approved')->default(false);
            $t->timestamp('seen_at')->nullable();
            $t->timestamps();
        });
        Schema::create('slides', function (Blueprint $t) {
            $t->id();
            foreach (['title_ar', 'title_fr', 'title_en', 'subtitle_ar', 'subtitle_fr', 'subtitle_en', 'link', 'image'] as $c) {
                $t->string($c)->nullable();
            }
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('pages', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            foreach (['ar', 'fr', 'en'] as $l) {
                $t->string("title_$l");
                $t->text("body_$l")->nullable();
            }
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::table('orders', function (Blueprint $t) {
            $t->string('first_name', 60)->nullable();
            $t->string('last_name', 60)->nullable();
            $t->string('phone2', 30)->nullable();
            $t->string('postal_code', 10)->nullable();
            $t->timestamp('seen_at')->nullable();
        });

        // Existing installations: split names, do not notify about old orders.
        foreach (DB::table('orders')->get(['id', 'customer_name']) as $o) {
            [$first, $last] = array_pad(explode(' ', trim($o->customer_name), 2), 2, '');
            DB::table('orders')->where('id', $o->id)->update([
                'first_name' => mb_substr($first, 0, 60), 'last_name' => mb_substr($last, 0, 60), 'seen_at' => now(),
            ]);
        }
        // Rename the store only where the old default was never changed.
        DB::table('settings')->whereIn('value', ['Soukna Store', 'سوقنا'])
            ->where('key', 'like', 'store_name_%')->update(['value' => 'Shopit']);
    }

    public function down(): void
    {
        Schema::table('orders', fn (Blueprint $t) => $t->dropColumn(['first_name', 'last_name', 'phone2', 'postal_code', 'seen_at']));
        Schema::dropIfExists('pages');
        Schema::dropIfExists('slides');
        Schema::dropIfExists('reviews');
        Schema::table('products', fn (Blueprint $t) => $t->dropConstrainedForeignId('brand_id'));
        Schema::dropIfExists('brands');
    }
};
