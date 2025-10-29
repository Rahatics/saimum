<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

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
            // Financial information
            $table->date('payment_date')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('transaction_id')->nullable();
            $table->string('payment_status')->nullable();
            $table->date('due_payment_date')->nullable();

            // Additional information
            $table->string('transcript_certificate_upload')->nullable();
            $table->text('previous_event_participation')->nullable();
            $table->text('special_skills')->nullable();
            $table->text('certificates_of_appreciation')->nullable();
            $table->text('comments')->nullable();

            // Fix missing permanent house number
            $table->string('permanent_house_no')->nullable();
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
            // Financial information
            $table->dropColumn([
                'payment_date',
                'payment_method',
                'transaction_id',
                'payment_status',
                'due_payment_date'
            ]);

            // Additional information
            $table->dropColumn([
                'transcript_certificate_upload',
                'previous_event_participation',
                'special_skills',
                'certificates_of_appreciation',
                'comments',
                'permanent_house_no'
            ]);
        });
    }
};
