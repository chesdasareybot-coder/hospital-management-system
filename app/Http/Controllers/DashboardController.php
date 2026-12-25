<?php namespace App\Http\Controllers; use App\Models\{Patient,Doctor,Appointment,Invoice,Department,Medication,LabOrder,InventoryItem};
class DashboardController extends Controller{public function index(){
 $stats=['Patients'=>Patient::count(),'Doctors'=>Doctor::count(),'Departments'=>Department::count(),'Appointments today'=>Appointment::whereDate('scheduled_at',today())->count(),'Pending lab'=>LabOrder::where('status','pending')->count(),'Low stock'=>InventoryItem::whereColumn('quantity','<=','reorder_level')->count(),'Revenue'=>Invoice::sum('paid_cents'),'Unpaid invoices'=>Invoice::whereIn('status',['unpaid','partial'])->count()];
 $upcoming=Appointment::with(['patient','doctor'])->where('scheduled_at','>=',now())->orderBy('scheduled_at')->take(8)->get();
 $byStatus=Appointment::selectRaw('status,count(*) c')->groupBy('status')->pluck('c','status');
 return view('dashboard',compact('stats','upcoming','byStatus'));}}
