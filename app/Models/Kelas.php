<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'title',
        'description',
        'instruktur_id',
    ];

    /**
     * Get the instructor that owns the course.
     */
    public function instructor()
    {
        return $this->belongsTo(Pengguna::class, 'instruktur_id');
    }

    /**
     * Get the enrollments for the course.
     */
    public function enrollments()
    {
        return $this->hasMany(Pendaftaran::class, 'kelas_id');
    }

    /**
     * Get the modules for the course.
     */
    public function modules()
    {
        return $this->hasMany(Modul::class, 'kelas_id')->orderBy('order');
    }

    /**
     * Get the students enrolled in the course.
     */
    public function students()
    {
        return $this->belongsToMany(Pengguna::class, 'pendaftaran')->withPivot('enrollment_date', 'status')->withTimestamps();
    }

    /**
     * Get the discussions for the course.
     */
    public function discussions()
    {
        return $this->hasMany(Diskusi::class, 'kelas_id');
    }

    /**
     * Get all assignments through modules.
     */
    public function assignments()
    {
        return $this->hasManyThrough(Tugas::class, Modul::class);
    }

    /**
     * Get the schedules for the course.
     */
    public function schedules()
    {
        return $this->hasMany(Jadwal::class)->orderBy('day_of_week')->orderBy('start_time');
    }
}
