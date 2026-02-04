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

    protected $table = 'pengguna';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'email',
        'password',
        'role_id',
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
        'password'          => 'hashed',
    ];

    /**
     * Get the courses taught by the instructor.
     */
    public function coursesAsInstructor()
    {
        return $this->hasMany(Kelas::class, 'instruktur_id');
    }

    /**
     * Get the enrollments for the user.
     */
    public function enrollments()
    {
        return $this->hasMany(Pendaftaran::class, 'pengguna_id');
    }

    /**
     * Get the courses the user is enrolled in.
     */
    public function enrolledCourses()
    {
        return $this->belongsToMany(Kelas::class, 'pendaftaran', 'pengguna_id', 'kelas_id')->withPivot('enrollment_date', 'status')->withTimestamps();
    }

    /**
     * Check if the user is a student.
     */
    public function isStudent()
    {
        return $this->role_id === 'student';
    }

    /**
     * Check if the user is an instructor.
     */
    public function isInstructor()
    {
        return $this->role_id === 'instructor';
    }

    /**
     * Check if the user is an admin.
     */
    public function isAdmin()
    {
        return $this->role_id === 'admin';
    }

    /**
     * Get the submissions for the user.
     */
    public function submissions()
    {
        return $this->hasMany(Pengumpulan::class, 'pengguna_id');
    }

    /**
     * Get the discussions created by the user.
     */
    public function discussions()
    {
        return $this->hasMany(Diskusi::class, 'pengguna_id');
    }

    /**
     * Get the discussion replies created by the user.
     */
    public function discussionReplies()
    {
        return $this->hasMany(BalasanDiskusi::class, 'pengguna_id');
    }

    /**
     * Get user initials from username for avatar display.
     * Examples: "andi_salahudin" -> "AS", "john_doe" -> "JD"
     */
    public function getInitials()
    {
        // Replace underscores and other separators with spaces
        $name = str_replace(['_', '.', '-'], ' ', $this->username);

        // Split into words
        $words = explode(' ', $name);

        // Get first letter of first two words (or first two letters if single word)
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        } else {
            return strtoupper(substr($name, 0, 2));
        }
    }
}
