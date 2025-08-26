<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmitCard extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'release_date' => 'date',
    ];

    public function latestJob(){
        return $this->belongsTo(LatestJob::class, 'latest_job_id');
    }
}
