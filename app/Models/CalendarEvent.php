<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CalendarEvent extends Model
{
    use HasFactory;

    protected $table = 'calendar_events';

    protected $fillable = [
        'title',
        'description',
        'event_date',
        'start_time',
        'end_time',
        'event_type',
        'color',
        'created_by',
        'kelas_id',
        'is_public',
    ];

    protected $casts = [
        'event_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time'   => 'datetime:H:i',
        'is_public'  => 'boolean',
    ];

    /**
     * Get the user who created the event.
     */
    public function creator()
    {
        return $this->belongsTo(Pengguna::class, 'created_by');
    }

    /**
     * Get the course associated with the event.
     */
    public function course()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Scope to filter public events.
     */
    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    /**
     * Scope to filter events by date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('event_date', [$startDate, $endDate]);
    }

    /**
     * Scope to filter events by type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('event_type', $type);
    }

    /**
     * Get formatted time range.
     */
    public function getTimeRangeAttribute()
    {
        if (! $this->start_time && ! $this->end_time) {
            return null;
        }

        $start = $this->start_time ? date('H:i', strtotime($this->start_time)) : '';
        $end   = $this->end_time ? date('H:i', strtotime($this->end_time)) : '';

        if ($start && $end) {
            return "{$start} - {$end}";
        }

        return $start ?: $end;
    }

    /**
     * Get event type label in Indonesian.
     */
    public function getTypeNameAttribute()
    {
        $types = [
            'holiday'      => 'Libur',
            'exam'         => 'Ujian',
            'assignment'   => 'Tugas',
            'meeting'      => 'Pertemuan',
            'announcement' => 'Pengumuman',
            'other'        => 'Lainnya',
        ];

        return $types[$this->event_type] ?? $this->event_type;
    }
}
