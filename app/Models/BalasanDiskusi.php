<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BalasanDiskusi extends Model
{
    use HasFactory;

    protected $table = 'balasan_diskusi';

    protected $fillable = [
        'diskusi_id',
        'pengguna_id',
        'content',
    ];

    /**
     * Get the discussion that owns the reply.
     */
    public function discussion()
    {
        return $this->belongsTo(Diskusi::class, 'diskusi_id');
    }

    /**
     * Get the user that owns the reply.
     */
    public function user()
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }
}
