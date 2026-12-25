<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{User,Department,Doctor,Patient,Appointment,MedicalRecord,Medication,Prescription,Invoice,LabOrder,InventoryItem,StockMovement};
class DatabaseSeeder extends Seeder{
 public function run():void{
  $users=[
   ['Admin','admin@hospital.test','admin'],['Dr. Dara Chan','doctor@hospital.test','doctor'],
   ['Srey Reception','receptionist@hospital.test','receptionist'],['Nita Nurse','nurse@hospital.test','nurse'],
   ['Piseth Pharmacy','pharmacist@hospital.test','pharmacist'],['Lina Lab','lab@hospital.test','lab'],
   ['Bora Billing','billing@hospital.test','billing'],['Demo Patient','patient@hospital.test','patient']];
  foreach($users as [$n,$e,$r])User::updateOrCreate(['email'=>$e],['name'=>$n,'role'=>$r,'password'=>Hash::make('password')]);
  $deps=collect(['Cardiology','Pediatrics','Orthopedics','General Medicine','Emergency','Dentistry'])
   ->map(fn($n,$i)=>Department::create(['name'=>$n,'location'=>'Floor '.($i+1),'description'=>$n.' department']));
  $docNames=[['Dara Chan','Cardiologist'],['Malis Keo','Pediatrician'],['Vuthy Sok','Orthopedic Surgeon'],['Chenda Ly','General Physician'],['Ratha Men','Emergency Physician'],['Sophea Touch','Dentist']];
  $doctors=collect($docNames)->map(fn($d,$i)=>Doctor::create(['name'=>$d[0],'specialization'=>$d[1],'department_id'=>$deps[$i]->id,
   'user_id'=>$i===0?User::where('email','doctor@hospital.test')->value('id'):null,
   'phone'=>'012 000 00'.$i,'email'=>strtolower(str_replace(' ','.',$d[0])).'@hospital.test','consultation_fee_cents'=>1500+$i*500,'status'=>'active']));
  $names=['Sokha Im','Bopha Nuon','Kosal Chea','Theary Phon','Narin Ouk','Vanna Kim','Chanthou Ros','Pich Sam','Rina Heng','Davin Mao','Sreypov Lim','Kanha Ven'];
  $patients=collect($names)->map(fn($n,$i)=>Patient::create(['code'=>'P-'.str_pad($i+1,4,'0',STR_PAD_LEFT),'name'=>$n,
   'gender'=>$i%2?'female':'male','date_of_birth'=>now()->subYears(20+$i)->subDays($i*17)->toDateString(),
   'phone'=>'098 100 0'.str_pad($i,2,'0',STR_PAD_LEFT),'blood_group'=>['O+','A+','B+','AB+'][$i%4],'address'=>'Siem Reap, Cambodia']));
  foreach(range(0,9) as $i)Appointment::create(['patient_id'=>$patients[$i]->id,'doctor_id'=>$doctors[$i%6]->id,
   'scheduled_at'=>now()->addDays($i%3)->setTime(9+$i,0),'duration_minutes'=>30,'status'=>['scheduled','confirmed','completed'][$i%3],'reason'=>['Checkup','Follow-up','Chest pain','Fever','Dental pain'][$i%5]]);
  foreach(range(0,5) as $i)MedicalRecord::create(['patient_id'=>$patients[$i]->id,'doctor_id'=>$doctors[$i]->id,
   'diagnosis'=>['Hypertension','Common cold','Back strain','Gastritis','Migraine','Tooth decay'][$i],'symptoms'=>'Reported symptoms recorded at visit.',
   'treatment'=>'Medication and rest advised.','visit_date'=>today()->subDays($i)->toDateString()]);
  $meds=collect([['Paracetamol 500mg','Acetaminophen','Pain relief',500,20],['Amoxicillin 500mg','Amoxicillin','Antibiotic',300,45],
   ['Omeprazole 20mg','Omeprazole','Gastric',200,35],['Cetirizine 10mg','Cetirizine','Allergy',250,25],['Metformin 500mg','Metformin','Diabetes',400,30]])
   ->map(fn($m)=>Medication::create(['name'=>$m[0],'generic_name'=>$m[1],'category'=>$m[2],'stock_quantity'=>$m[3],'price_cents'=>$m[4],'expiry_date'=>now()->addYear()->toDateString()]));
  foreach(range(0,3) as $i){$p=Prescription::create(['patient_id'=>$patients[$i]->id,'doctor_id'=>$doctors[$i]->id,'status'=>'active','instructions'=>'Take after meals.','prescribed_date'=>today()->toDateString()]);
   $p->items()->create(['medication_id'=>$meds[$i]->id,'medication_name'=>$meds[$i]->name,'dosage'=>'1 tablet','frequency'=>'3 times daily','duration_days'=>5,'quantity'=>15]);}
  foreach(range(0,5) as $i){$total=2000+$i*750;$paid=$i%3===0?$total:($i%3===1?1000:0);
   $inv=Invoice::create(['number'=>'INV-'.now()->format('Ymd').'-'.str_pad($i+1,4,'0',STR_PAD_LEFT),'patient_id'=>$patients[$i]->id,
    'total_cents'=>$total,'paid_cents'=>$paid,'status'=>$paid>=$total?'paid':($paid>0?'partial':'unpaid'),'issued_date'=>today()->subDays($i)->toDateString(),'due_date'=>today()->addDays(7)->toDateString()]);
   $inv->items()->create(['description'=>'Consultation','quantity'=>1,'unit_price_cents'=>$total,'amount_cents'=>$total]);
   if($paid>0)$inv->payments()->create(['amount_cents'=>$paid,'method'=>'cash','paid_at'=>now()]);}
  foreach(range(0,5) as $i)LabOrder::create(['patient_id'=>$patients[$i]->id,'doctor_id'=>$doctors[$i]->id,
   'test_name'=>['Complete Blood Count','Blood Sugar','Lipid Profile','Urinalysis','ECG','X-Ray Chest'][$i],
   'status'=>['pending','in_progress','completed'][$i%3],'result'=>$i%3===2?'Within normal range.':null,
   'ordered_date'=>today()->subDays($i)->toDateString(),'price_cents'=>800+$i*200]);
  foreach([['Surgical Gloves','Supplies','INV-001',120,50,'box'],['Face Masks','Supplies','INV-002',30,50,'box'],
   ['Syringes 5ml','Supplies','INV-003',400,100,'pcs'],['Alcohol 70%','Disinfectant','INV-004',25,20,'bottle'],
   ['Bandages','Supplies','INV-005',8,20,'roll']] as $it){
   $item=InventoryItem::create(['name'=>$it[0],'category'=>$it[1],'sku'=>$it[2],'quantity'=>$it[3],'reorder_level'=>$it[4],'unit'=>$it[5],'unit_cost_cents'=>500]);
   StockMovement::create(['inventory_item_id'=>$item->id,'change'=>$it[3],'balance_after'=>$it[3],'reason'=>'initial stock']);}
 }
}
