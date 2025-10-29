<?php

namespace App\Models;

use App\Jobs\CreateTenantDatabaseJob;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\User as Authenticatable;


class Tenant extends Authenticatable
{
    use HasUuids;

    protected $fillable = ['name','email','password','db_name'];

    protected static function booted()
    {

        static::created(function($tenant){
            dispatch(new CreateTenantDatabaseJob($tenant));
        });

    }
}
