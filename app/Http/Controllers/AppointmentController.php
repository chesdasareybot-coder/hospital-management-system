<?php namespace App\Http\Controllers; use App\Models\Appointment; use Illuminate\Http\Request; use Illuminate\Support\Facades\DB; use Carbon\Carbon;
class AppointmentController extends CrudController{
 protected string $model=Appointment::class;protected string $title='Appointments';protected string $routeName='appointments';
 protected array $columns=[['patient.name','Patient'],['doctor.name','Doctor'],['scheduled_at','When'],['duration_minutes','Minutes'],['status','Status'],['reason','Reason']];
 protected array $fields=[['name'=>'patient_id','label'=>'Patient','type'=>'relation','model'=>\App\Models\Patient::class,'required'=>true],['name'=>'doctor_id','label'=>'Doctor','type'=>'relation','model'=>\App\Models\Doctor::class,'required'=>true],['name'=>'scheduled_at','label'=>'Date & time','type'=>'datetime-local','required'=>true],['name'=>'duration_minutes','label'=>'Duration (minutes)','type'=>'number','required'=>true],['name'=>'status','label'=>'Status','type'=>'select','options'=>['scheduled'=>'Scheduled','confirmed'=>'Confirmed','completed'=>'Completed','cancelled'=>'Cancelled','no_show'=>'No show']],['name'=>'reason','label'=>'Reason','type'=>'text'],['name'=>'notes','label'=>'Notes','type'=>'textarea']];
 protected array $with=['patient','doctor'];
 public function store(Request $r){return $this->save($r);}
 public function update(Request $r,$id){return $this->save($r,Appointment::findOrFail($id));}
 private function save(Request $r,$existing=null){
  $data=$this->validated($r,$existing);$start=Carbon::parse($data['scheduled_at']);$end=$start->copy()->addMinutes((int)$data['duration_minutes']);
  return DB::transaction(function()use($data,$start,$end,$existing){
   $conflict=Appointment::where('doctor_id',$data['doctor_id'])->whereNotIn('status',['cancelled','no_show'])
    ->when($existing,fn($q)=>$q->whereKeyNot($existing->id))->lockForUpdate()->get()
    ->first(fn($a)=>$start->lt($a->scheduled_at->copy()->addMinutes($a->duration_minutes))&&$end->gt($a->scheduled_at));
   if($conflict)return back()->withInput()->withErrors(['scheduled_at'=>'Doctor already has an appointment at that time.']);
   $item=$existing?tap($existing)->update($data):Appointment::create($data);
   $this->audit($existing?'updated':'created',$item);
   return redirect()->route('appointments.index')->with('success','Appointment saved.');});}
}
