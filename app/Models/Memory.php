<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Memory extends Model
{
    protected $fillable = ['user_id','scope','role','content','meta'];
    protected $casts = ['meta' => 'array'];
}
