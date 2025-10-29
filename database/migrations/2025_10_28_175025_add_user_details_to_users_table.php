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
            // Application information
            $table->date('application_date')->nullable();
            $table->string('student_photo')->nullable();
            $table->string('name_bn')->nullable();
            // 'name' column already exists, so we don't need to add it

            $table->string('father_name_bn')->nullable();
            $table->string('father_name_en')->nullable();
            $table->string('father_occupation')->nullable();
            $table->string('father_mobile')->nullable();
            $table->string('mother_name_bn')->nullable();
            $table->string('mother_name_en')->nullable();
            $table->string('mother_occupation')->nullable();
            $table->string('mother_mobile')->nullable();

            // Workshop and student information
            $table->date('workshop_completion_date')->nullable();
            $table->string('workshop_completion_subject')->nullable();
            $table->string('workshop_registration_no')->nullable();
            $table->string('student_id')->nullable();
            $table->text('interested_subjects')->nullable();
            $table->text('student_subjects')->nullable();
            $table->string('student_department')->nullable();
            $table->string('student_role')->nullable(); // workshop student/regular student

            // Address and identification
            $table->string('national_id_birth_reg_no')->nullable();

            // Current address
            $table->string('current_village')->nullable();
            $table->string('current_house_no')->nullable();
            $table->string('current_road_no')->nullable();
            $table->string('current_post_office')->nullable();
            $table->string('current_upazila')->nullable();
            $table->string('current_district')->nullable();

            // Permanent address
            $table->string('permanent_village')->nullable();
            $table->string('permanent_road')->nullable();
            $table->string('permanent_post_office')->nullable();
            $table->string('permanent_upazila')->nullable();
            $table->string('permanent_district')->nullable();

            // Personal and educational information
            $table->date('date_of_birth')->nullable();
            $table->string('religion')->nullable();
            $table->string('gender')->nullable();
            $table->string('nationality')->nullable();
            $table->string('blood_group')->nullable();
            $table->string('educational_institution')->nullable();
            $table->string('class_year')->nullable();
            $table->string('roll')->nullable();
            $table->string('department_subject')->nullable();

            // Contact information (excluding email since it already exists)
            $table->string('mobile_offline')->nullable();
            $table->string('mobile_online')->nullable();
            $table->string('facebook_id')->nullable();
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
            // Application information
            $table->dropColumn([
                'application_date',
                'student_photo',
                'name_bn',
                // 'name' column already exists, so we don't drop it

                'father_name_bn',
                'father_name_en',
                'father_occupation',
                'father_mobile',
                'mother_name_bn',
                'mother_name_en',
                'mother_occupation',
                'mother_mobile',

                // Workshop and student information
                'workshop_completion_date',
                'workshop_completion_subject',
                'workshop_registration_no',
                'student_id',
                'interested_subjects',
                'student_subjects',
                'student_department',
                'student_role',

                // Address and identification
                'national_id_birth_reg_no',

                // Current address
                'current_village',
                'current_house_no',
                'current_road_no',
                'current_post_office',
                'current_upazila',
                'current_district',

                // Permanent address
                'permanent_village',
                'permanent_road',
                'permanent_post_office',
                'permanent_upazila',
                'permanent_district',

                // Personal and educational information
                'date_of_birth',
                'religion',
                'gender',
                'nationality',
                'blood_group',
                'educational_institution',
                'class_year',
                'roll',
                'department_subject',

                // Contact information
                'mobile_offline',
                'mobile_online',
                'facebook_id'
            ]);
        });
    }
};
