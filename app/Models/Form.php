<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'guide',
        'is_active',
        'registration_prefix',
        'registration_start',
        'registration_end',
        'form_fee',
        'section_names',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'is_active' => 'boolean',
        'registration_start' => 'integer',
        'registration_end' => 'integer',
        'form_fee' => 'decimal:2',
        'section_names' => 'array',
    ];

    /**
     * Get the fields for the form.
     */
    public function fields()
    {
        return $this->hasMany(FormField::class)->orderBy('sort_order');
    }

    /**
     * Generate a new registration number.
     *
     * @return string
     */
    public function generateRegistrationNumber()
    {
        if (!$this->registration_prefix || !$this->registration_start || !$this->registration_end) {
            return null;
        }

        // Get the next available number
        $nextNumber = $this->registration_start;

        // You can implement logic here to find the next available number
        // For now, we'll just return the prefix with the start number
        return $this->registration_prefix . str_pad($nextNumber, strlen($this->registration_end), '0', STR_PAD_LEFT);
    }
}
