<?php namespace App\Http\Controllers; use App\Models\{Appointment,Invoice,Patient,Doctor,LabOrder,InventoryItem,AuditLog};
class ReportController extends Controller{public function index(){
 return view('reports',['patients'=>Patient::count(),'doctors'=>Doctor::count(),'appointments'=>Appointment::count(),
 'byStatus'=>Appointment::selectRaw('status,count(*) c')->groupBy('status')->pluck('c','status'),
 'revenue'=>Invoice::sum('paid_cents'),'outstanding'=>Invoice::sum('total_cents')-Invoice::sum('paid_cents'),
 'labPending'=>LabOrder::where('status','pending')->count(),'lowStock'=>InventoryItem::whereColumn('quantity','<=','reorder_level')->get(),
 'audit'=>AuditLog::latest()->take(10)->get()]);}}
