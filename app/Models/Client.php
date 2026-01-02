<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'contact',
        'registration_date',
    ];
    protected $casts = [
        'registration_date' => 'date', 
    ];
   
    public function services()
    {
        return $this->belongsToMany(\App\Models\Service::class, 'client_service')
                    ->withPivot('start_date')
                    ->withTimestamps();
    }


    public function trackings()
    {
        return $this->hasMany(\App\Models\ServiceTracking::class);
    }

    
}
