<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'result_date' => 'date',
    ];

    public function job(){
        return $this->belongsTo(LatestJob::class, 'latest_job_id');
    }


}
