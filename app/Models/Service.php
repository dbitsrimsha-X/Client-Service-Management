<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'service_type', 
    ];

    public function clients()
    {
        return $this->belongsToMany(\App\Models\Client::class, 'client_service')
                    ->withPivot('start_date')
                    ->withTimestamps();
    }
}
