<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShiftPetugas extends Model
{
    protected $table = 'shift_petugas';

    protected $fillable = [
        'shift_id',
        'user_id',
        'nama',
        'nis',
        'kelas',
        'peran',
    ];

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getInisialAttribute(): string
    {
        $kata = preg_split('/\s+/', trim($this->nama)) ?: [];

        return strtoupper(collect($kata)->take(2)->map(fn (string $k): string => mb_substr($k, 0, 1))->implode(''));
    }
}
