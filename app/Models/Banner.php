<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Banner extends Model
{
    protected $fillable = [
        'title','image','link','position','is_active','start_time','end_time','sort_order'
    ];

    // Scope: banner aktif sekarang (clean & reusable)
    public function scopeActiveNow($query, $time = null)
    {
        $time = $time ?: now();

        return $query->where('is_active', true)
            ->where(function($q) use ($time) {
                // start_time null (langsung aktif) OR start_time <= now
                $q->whereNull('start_time')
                  ->orWhere('start_time', '<=', $time);
            })
            ->where(function($q) use ($time) {
                // end_time null (tidak pernah berakhir) OR end_time >= now
                $q->whereNull('end_time')
                  ->orWhere('end_time', '>=', $time);
            })
            ->orderBy('sort_order', 'asc');
    }
}
    

