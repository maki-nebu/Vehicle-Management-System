<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Vehicle extends Model {
    protected $fillable = ['bureau_id','plate','make','model','status','fuel_level'];
    public function bureau(){ return $this->belongsTo(Bureau::class); }
}
