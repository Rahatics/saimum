<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'mobile_offline',
        // Application information
        'application_date',
        'student_photo',
        'name_bn',
        'father_name_bn',
        'father_name_en',
        'father_occupation',
        'father_mobile',
        'mother_name_bn',
        'mother_name_en',
        'mother_occupation',
        'mother_mobile',

        // Workshop and member information
        'workshop_completion_date',
        'workshop_completion_subject',
        'workshop_registration_no',
        'student_id',
        'interested_subjects',
        'student_subjects',
        'student_department',
        'user_role',

        // Address and identification
        'national_id_birth_reg_no',

        // Current address
        'current_village',
        'current_house_no',
        'current_road_no',
        'current_post_office',
        'current_upazila',
        'current_district',
        'current_division',

        // Permanent address
        'permanent_village',
        'permanent_road',
        'permanent_post_office',
        'permanent_upazila',
        'permanent_district',
        'permanent_division',

        // Personal and cultural information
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
        'facebook_id',

        // Financial information
        'payment_date',
        'payment_method',
        'transaction_id',
        'payment_status',
        'due_payment_date',

        // Additional information
        'transcript_certificate_upload',
        'previous_event_participation',
        'special_skills',
        'certificates_of_appreciation',
        'comments',
        'permanent_house_no',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'application_date' => 'date',
        'workshop_completion_date' => 'date',
        'date_of_birth' => 'date',
        'payment_date' => 'date',
        'due_payment_date' => 'date',
    ];

    /**
     * Check if the user has a specific role.
     *
     * @param  string  $role
     * @return bool
     */
    public function hasRole($role)
    {
        return $this->user_role === $role;
    }

    /**
     * Check if the user is an admin.
     *
     * @return bool
     */
    public function isAdmin()
    {
        // Admin can be 'admin' or 'super admin'
        return in_array($this->user_role, ['admin', 'super admin']);
    }

    /**
     * Check if the user is a moderator.
     *
     * @return bool
     */
    public function isModerator()
    {
        // Moderator can be 'moderator' or levels 1-5
        return $this->user_role === 'moderator' ||
               (strpos($this->user_role, 'moderator') === 0 &&
                preg_match('/^moderator\s*\(\d+\)$/', $this->user_role));
    }

    /**
     * Check if the user is a member.
     *
     * @return bool
     */
    public function isMember()
    {
        return in_array($this->user_role, ['regular student', 'workshop participant']);
    }

    /**
     * Check if the user is a regular student.
     *
     * @return bool
     */
    public function isRegularStudent()
    {
        return $this->user_role === 'regular student';
    }

    /**
     * Check if the user is a workshop participant.
     *
     * @return bool
     */
    public function isWorkshopParticipant()
    {
        return $this->user_role === 'workshop participant';
    }

    /**
     * Check if the user is an admin with a specific level.
     *
     * @param  int|null  $level
     * @return bool
     */
    public function isAdminLevel($level = null)
    {
        if ($this->user_role === 'super admin') {
            return true;
        }

        if ($level === null) {
            return $this->user_role === 'admin' ||
                   (strpos($this->user_role, 'admin') === 0 &&
                    preg_match('/^admin\s*\(\d+\)$/', $this->user_role));
        }

        // Check for specific admin level
        return $this->user_role === "admin ($level)";
    }

    /**
     * Check if the user is a moderator with a specific level.
     *
     * @param  int|null  $level
     * @return bool
     */
    public function isModeratorLevel($level = null)
    {
        if ($level === null) {
            return $this->user_role === 'moderator' ||
                   (strpos($this->user_role, 'moderator') === 0 &&
                    preg_match('/^moderator\s*\(\d+\)$/', $this->user_role));
        }

        // Check for specific moderator level
        return $this->user_role === "moderator ($level)";
    }

    /**
     * Check if the user can log in.
     *
     * @return bool
     */
    public function canLogin()
    {
        // Applicants cannot log in
        return $this->user_role !== 'applicant';
    }
}
