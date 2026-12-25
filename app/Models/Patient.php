<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Patient extends Model{protected $guarded=[]; use \Illuminate\Database\Eloquent\SoftDeletes; public function appointments(){return $this->hasMany(Appointment::class);} public function invoices(){return $this->hasMany(Invoice::class);} public function medicalRecords(){return $this->hasMany(MedicalRecord::class);}}
