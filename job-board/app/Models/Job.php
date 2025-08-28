<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Job extends Model
{
    use HasFactory;

    protected $table = 'job_listings';

    protected $fillable = [
        'title',
        'description',
        'requirements',
        'responsibilities',
        'location',
        'work_type',
        'salary_min',
        'salary_max',
        'benefits',
        'category',
        'experience_level',
        'application_deadline',
        'status',
        'employer_id',
    ];

    protected function casts(): array
    {
        return [
            'application_deadline' => 'date',
            'salary_min' => 'decimal:2',
            'salary_max' => 'decimal:2',
        ];
    }

    // Relations
    public function employer()
    {
        return $this->belongsTo(User::class, 'employer_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    // Scopes
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeActive($query)
    {
        return $query->where('application_deadline', '>=', now());
    }

    // Helper methods
    public function isActive()
    {
        return $this->application_deadline >= now() && $this->status === 'approved';
    }

    public function getFormattedSalaryAttribute()
    {
        if ($this->salary_min && $this->salary_max) {
            return '$' . number_format($this->salary_min) . ' - $' . number_format($this->salary_max);
        }
        return 'Salary negotiable';
    }
}
