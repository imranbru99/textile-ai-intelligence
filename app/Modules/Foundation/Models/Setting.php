<?php

namespace App\Modules\Foundation\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    public $timestamps = false;

    protected $guarded = [];

    public static function modules(): array
    {
        return array_replace(config('modules'), static::pluck('enabled', 'key')->all());
    }
}
