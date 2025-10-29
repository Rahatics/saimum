<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('user_role')->nullable()->after('student_department');
        });

        // Copy data from student_role to user_role
        DB::statement('UPDATE users SET user_role = student_role');

        // Drop the old column
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('student_role');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('student_role')->nullable()->after('student_department');
        });

        // Copy data from user_role to student_role
        DB::statement('UPDATE users SET student_role = user_role');

        // Drop the old column
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('user_role');
        });
    }
};
