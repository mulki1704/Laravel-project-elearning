<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diskusi extends Model
{
    use HasFactory;

    protected $table = 'diskusi';

    protected $fillable = [
        'kelas_id',
        'pengguna_id',
        'title',
        'content',
    ];

    /**
     * Get the course that owns the discussion.
     */
    public function course()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Get the user that owns the discussion.
     */
    public function user()
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    /**
     * Get the replies for the discussion.
     */
    public function replies()
    {
        return $this->hasMany(BalasanDiskusi::class, 'diskusi_id');
    }
}
