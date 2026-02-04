<?php
namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicCalendar extends Model
{
    use HasFactory;

    protected $table = 'academic_calendar';

    protected $fillable = [
        'academic_year',
        'start_date',
        'end_date',
        'event_name',
        'description',
        'category',
        'color',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'is_active'  => 'boolean',
    ];

    // Relationships
    public function creator()
    {
        return $this->belongsTo(Pengguna::class, 'created_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForAcademicYear($query, $year)
    {
        return $query->where('academic_year', $year);
    }

    public function scopeDateRange($query, $start, $end)
    {
        return $query->where(function ($q) use ($start, $end) {
            $q->whereBetween('start_date', [$start, $end])
                ->orWhereBetween('end_date', [$start, $end])
                ->orWhere(function ($subQuery) use ($start, $end) {
                    $subQuery->where('start_date', '<=', $start)
                        ->where('end_date', '>=', $end);
                });
        });
    }

    public function scopeOfCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    // Accessors
    public function getFormattedDateRangeAttribute()
    {
        $locale         = 'id_ID';
        $startFormatted = Carbon::parse($this->start_date)->locale($locale)->isoFormat('D MMMM YYYY');
        $endFormatted   = Carbon::parse($this->end_date)->locale($locale)->isoFormat('D MMMM YYYY');

        if ($this->start_date->eq($this->end_date)) {
            return $startFormatted;
        }

        return "{$startFormatted} - {$endFormatted}";
    }

    public function getDurationDaysAttribute()
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    public function getCategoryNameAttribute()
    {
        $categories = [
            'semester'     => 'Semester',
            'exam'         => 'Ujian',
            'holiday'      => 'Libur',
            'registration' => 'Pendaftaran',
            'other'        => 'Lainnya',
        ];

        return $categories[$this->category] ?? $this->category;
    }

    public function getCategoryEmojiAttribute()
    {
        $emojis = [
            'semester'     => '📚',
            'exam'         => '📝',
            'holiday'      => '🏖️',
            'registration' => '📋',
            'other'        => '📌',
        ];

        return $emojis[$this->category] ?? '📌';
    }

    // Methods
    public function isOngoing()
    {
        $now = Carbon::now();
        return $now->between($this->start_date, $this->end_date);
    }

    public function hasStarted()
    {
        return Carbon::now()->gte($this->start_date);
    }

    public function hasEnded()
    {
        return Carbon::now()->gt($this->end_date);
    }
}
