<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'assignment_id',
        'user_id',
        'jawaban',
        'nilai',
        'catatan_dosen',
    ];

    protected $casts = [
        'nilai' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function assignment()
    {
        return $this->belongsTo(Assignment::class, 'assignment_id');
    }

    public function getStatusKelulusanAttribute(): string
    {
        if (is_null($this->nilai)) {
            return 'Belum Dinilai';
        }

        return $this->nilai >= 60 ? 'Lulus' : 'Tidak Lulus';
    }
}