<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToOtherRentalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('other_rentals') || Schema::hasColumn('other_rentals', 'status')) {
            return;
        }

        Schema::table('other_rentals', function (Blueprint $table) {
            // Default to verified so existing listings keep showing after migration.
            $table->string('status')->default('verified')->after('user_type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (!Schema::hasTable('other_rentals') || !Schema::hasColumn('other_rentals', 'status')) {
            return;
        }

        Schema::table('other_rentals', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
}
