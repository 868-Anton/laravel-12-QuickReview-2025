<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    protected $table = 'jobs_listings';

    protected $guarded = [];

    public function employer()
    {
        // A Job "Belongs To" an Employer
        return $this->belongsTo(Employer::class);
    }
}
