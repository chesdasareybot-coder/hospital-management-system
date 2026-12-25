<?php namespace App\Http\Controllers; use App\Models\Prescription; use App\Models\Medication; use Illuminate\Http\Request;
class PrescriptionController extends CrudController{
 protected string $model=Prescription::class;protected string $title='Prescriptions';protected string $routeName='prescriptions';
 protected array $columns=[['patient.name','Patient'],['doctor.name','Doctor'],['status','Status'],['prescribed_date','Date']];
 protected array $fields=[['name'=>'patient_id','label'=>'Patient','type'=>'relation','model'=>\App\Models\Patient::class,'required'=>true],['name'=>'doctor_id','label'=>'Doctor','type'=>'relation','model'=>\App\Models\Doctor::class],['name'=>'status','label'=>'Status','type'=>'select','options'=>['active'=>'Active','dispensed'=>'Dispensed','cancelled'=>'Cancelled']],['name'=>'instructions','label'=>'Instructions','type'=>'textarea'],['name'=>'prescribed_date','label'=>'Date','type'=>'date','required'=>true]];
 protected array $with=['patient','doctor','items'];
 protected function afterSave($item,Request $r,bool $created){
  if($r->filled('medication_name')){$med=Medication::where('name',$r->medication_name)->first();
   $item->items()->create(['medication_id'=>$med?->id,'medication_name'=>$r->medication_name,'dosage'=>$r->dosage??'1 tablet','frequency'=>$r->frequency??'daily','duration_days'=>$r->duration_days??7,'quantity'=>$r->quantity??1]);}}
}
