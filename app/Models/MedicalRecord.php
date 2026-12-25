<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MedicalRecord extends Model{protected $guarded=[]; use \Illuminate\Database\Eloquent\SoftDeletes; public function patient(){return $this->belongsTo(Patient::class);} public function doctor(){return $this->belongsTo(Doctor::class);}}
