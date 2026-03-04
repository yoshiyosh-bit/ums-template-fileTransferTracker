<?php

namespace App\Models\System;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class srm_requests_list extends Authenticatable
{
    use HasFactory;

    protected $table = 'srm_requests_list';
    protected $primaryKey = 'request_ID';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = [
        'file_Origin',
        'file_Destination',
        'file_Count',
        'file_Description',
    ];
    

}
