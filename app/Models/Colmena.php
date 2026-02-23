<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Colmena extends Model
{
    use HasFactory; 
    protected $fillable = [ 'zona', 'latitud', 'longitud', ]; 
    
    public function user() { 
        return $this->belongsTo(User::class); 
        }
}
