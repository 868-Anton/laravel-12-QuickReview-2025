<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employer extends Model
{
  protected $guarded = [];
    public function jobs()
{
    // An Employer "Has Many" Jobs
    return $this->hasMany(Job::class);
}
}
