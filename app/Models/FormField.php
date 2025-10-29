<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormField extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'form_id',
        'name',
        'label',
        'type',
        'options',
        'required',
        'visible',
        'editable',
        'is_template',
        'sort_order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'required' => 'boolean',
        'visible' => 'boolean',
        'editable' => 'boolean',
        'is_template' => 'boolean',
        'options' => 'array',
        'sort_order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the form that owns the field.
     */
    public function form()
    {
        return $this->belongsTo(Form::class);
    }

    /**
     * Get the label for a field type.
     *
     * @param string $type
     * @return string
     */
    public static function getTypeLabel($type)
    {
        $labels = [
            'text' => 'টেক্সট',
            'number' => 'সংখ্যা',
            'email' => 'ইমেইল',
            'date' => 'তারিখ',
            'textarea' => 'টেক্সটএরিয়া',
            'select' => 'নির্বাচন',
            'checkbox' => 'চেকবক্স',
            'radio' => 'রেডিও',
            'file' => 'ফাইল',
            'location_division' => 'লোকেশন - বিভাগ',
            'location_district' => 'লোকেশন - জেলা',
            'location_upazila' => 'লোকেশন - উপজেলা',
            'subject' => 'বিষয়',
        ];

        return $labels[$type] ?? 'টেক্সট';
    }

    /**
     * Scope a query to only include templates.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeTemplates($query)
    {
        return $query->where('is_template', true);
    }
}
