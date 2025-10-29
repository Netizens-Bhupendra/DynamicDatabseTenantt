<?php

namespace Modules\Tenant\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

// use Modules\Tenant\Database\Factories\TenantFactory;

class Tenant extends Model
{
    use HasFactory,HasUuids;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['name','email','password','db_name'];

    // protected static function booted()
    // {
    //     static::creating(function($tenant){
    //         $tenant->db_name = 'tenant_'.$tenant->id;
    //     });

    //     static::created(function($tenant){
    //         DB::statement("CREATE DATABASE {$tenant->db_name}");
    //     });
    // }


}
