<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('valuation_imports', function (Blueprint $table) {
            $table->id();
            $table->string('source_name');
            $table->string('filename');
            $table->string('kind', 20);
            $table->string('fingerprint', 64)->unique();
            $table->string('status', 20)->default('staged');
            $table->jsonb('staged_data')->nullable();
            $table->jsonb('summary');
            $table->jsonb('metadata')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamp('committed_at')->nullable();
            $table->timestamps();
        });

        foreach (['valuation_records', 'valuation_boundaries'] as $name) {
            Schema::create($name, function (Blueprint $table) {
                $table->id();
                $table->foreignId('import_id')->nullable()->constrained('valuation_imports');
                $table->jsonb('data');
                // Published snapshots remain visible while an amendment is reviewed.
                $table->jsonb('published_data')->nullable();
                $table->string('fingerprint', 64)->index();
                $table->string('status', 24)->default('draft')->index();
                $table->unsignedInteger('version')->default(1);
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->unsignedBigInteger('reviewed_by')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->text('review_note')->nullable();
                $table->unsignedBigInteger('published_by')->nullable();
                $table->timestamp('published_at')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        Schema::create('valuation_state', function (Blueprint $table) {
            $table->unsignedInteger('id')->primary();
            $table->unsignedBigInteger('revision')->default(1);
            $table->timestamps();
        });
        DB::table('valuation_state')->insert(['id' => 1, 'revision' => 1, 'created_at' => now(), 'updated_at' => now()]);

        Schema::create('valuation_events', function (Blueprint $table) {
            $table->id();
            $table->string('kind', 20);
            $table->unsignedBigInteger('item_id')->nullable()->index();
            $table->string('action', 40);
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->jsonb('details')->nullable();
            $table->timestamp('created_at');
        });
    }

    public function down(): void
    {
        foreach (['valuation_events', 'valuation_state', 'valuation_boundaries', 'valuation_records', 'valuation_imports'] as $name) {
            Schema::dropIfExists($name);
        }
    }
};
