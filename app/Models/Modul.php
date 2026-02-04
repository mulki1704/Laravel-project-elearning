<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modul extends Model
{
    use HasFactory;

    protected $table = 'modul';

    protected $fillable = [
        'kelas_id',
        'title',
        'content',
        'order',
        'attachment_type',
        'attachment_url',
    ];

    /**
     * Get the course that owns the module.
     */
    public function course()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Get the assignments for the module.
     */
    public function assignments()
    {
        return $this->hasMany(Tugas::class, 'modul_id');
    }
}
