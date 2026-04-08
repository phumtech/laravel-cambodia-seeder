<?php

namespace Phumtech\CambodiaSeeder\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $table = 'provinces';
    protected $guarded = [];

    public function districts()
    {
        return $this->hasMany(District::class);
    }
}
