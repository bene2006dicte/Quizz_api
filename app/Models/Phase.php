<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Phase extends Model
{
  protected $fillable = ['title','level'];

    public function themes() {
        return $this->hasMany(Theme::class);
    }  
}
