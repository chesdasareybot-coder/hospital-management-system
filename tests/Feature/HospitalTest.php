<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\{User,Patient,Doctor,Department,Appointment,Invoice};
class HospitalTest extends TestCase{
 use RefreshDatabase;
 protected function setUp():void{parent::setUp();$this->seed();}
 public function test_login_and_all_modules_load():void{
  $this->post('/login',['email'=>'admin@hospital.test','password'=>'password'])->assertRedirect('/dashboard');
  foreach(['/dashboard','/patients','/doctors','/departments','/appointments','/medical-records','/prescriptions','/pharmacy','/billing','/laboratory','/inventory','/reports',
   '/patients/create','/appointments/create','/billing/create'] as $url)$this->get($url)->assertOk();
 }
 public function test_patient_crud_and_search():void{
  $this->actingAs(User::where('email','admin@hospital.test')->first());
  $this->post('/patients',['code'=>'P-9999','name'=>'Test Patient','gender'=>'male'])->assertRedirect('/patients');
  $this->get('/patients?q=Test+Patient')->assertOk()->assertSee('Test Patient');
 }
 public function test_appointment_conflict_rejected():void{
  $this->actingAs(User::where('email','admin@hospital.test')->first());
  $p=Patient::first();$d=Doctor::first();$when=now()->addDays(5)->setTime(10,0)->format('Y-m-d\TH:i');
  $this->post('/appointments',['patient_id'=>$p->id,'doctor_id'=>$d->id,'scheduled_at'=>$when,'duration_minutes'=>30,'status'=>'scheduled'])->assertRedirect('/appointments');
  $this->post('/appointments',['patient_id'=>$p->id,'doctor_id'=>$d->id,'scheduled_at'=>$when,'duration_minutes'=>30,'status'=>'scheduled'])->assertSessionHasErrors('scheduled_at');
 }
 public function test_invoice_total_and_payment():void{
  $this->actingAs(User::where('email','billing@hospital.test')->first());
  $p=Patient::first();
  $this->post('/billing',['patient_id'=>$p->id,'issued_date'=>today()->toDateString(),'description'=>'Consultation','quantity'=>2,'unit_price'=>15.50]);
  $inv=Invoice::orderByDesc('id')->first();$this->assertSame(3100,$inv->total_cents);
  $this->post("/billing/{$inv->id}/pay",['amount'=>31,'method'=>'cash']);
  $this->assertSame('paid',$inv->fresh()->status);
 }
 public function test_role_restriction():void{
  $this->actingAs(User::where('email','patient@hospital.test')->first());
  $this->get('/patients')->assertForbidden();
 }
}
