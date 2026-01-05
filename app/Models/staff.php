<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\factories\HasFactory;
class staff extends Model
{
    use HasFactory;
    
    protected $table = "staff";
    protected $fillable = ['nama', 'alamat', 'kota', 'noTelphone'];
    // protected $guarded = ['id', 'crated_at', 'updated_at'];
}