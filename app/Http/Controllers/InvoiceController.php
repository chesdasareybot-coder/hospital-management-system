<?php namespace App\Http\Controllers; use App\Models\Invoice; use Illuminate\Http\Request; use Illuminate\Support\Facades\DB;
class InvoiceController extends CrudController{
 protected string $model=Invoice::class;protected string $title='Billing';protected string $routeName='billing';
 protected array $columns=[['number','Invoice'],['patient.name','Patient'],['total_cents','Total','money'],['paid_cents','Paid','money'],['status','Status'],['issued_date','Issued']];
 protected array $fields=[['name'=>'patient_id','label'=>'Patient','type'=>'relation','model'=>\App\Models\Patient::class,'required'=>true],['name'=>'issued_date','label'=>'Issued date','type'=>'date','required'=>true],['name'=>'due_date','label'=>'Due date','type'=>'date']];
 protected array $with=['patient','items','payments']; protected array $search=['number'];
 public function store(Request $r){$v=$r->validate(['patient_id'=>'required|exists:patients,id','issued_date'=>'required|date','due_date'=>'nullable|date','description'=>'required|string','quantity'=>'required|integer|min:1','unit_price'=>'required|numeric|min:0']);
  $inv=DB::transaction(function()use($v){$unit=(int)round($v['unit_price']*100);$total=$unit*$v['quantity'];
   $inv=Invoice::create(['number'=>'INV-'.now()->format('Ymd').'-'.str_pad((string)(Invoice::count()+1),4,'0',STR_PAD_LEFT),'patient_id'=>$v['patient_id'],'issued_date'=>$v['issued_date'],'due_date'=>$v['due_date']??null,'total_cents'=>$total,'status'=>'unpaid']);
   $inv->items()->create(['description'=>$v['description'],'quantity'=>$v['quantity'],'unit_price_cents'=>$unit,'amount_cents'=>$total]);return $inv;});
  $this->audit('created',$inv);return redirect()->route('billing.show',$inv)->with('success','Invoice created.');}
 public function pay(Request $r,$id){$v=$r->validate(['amount'=>'required|numeric|min:0.01','method'=>'required|string']);$inv=Invoice::findOrFail($id);
  $cents=(int)round($v['amount']*100);$inv->payments()->create(['amount_cents'=>$cents,'method'=>$v['method'],'paid_at'=>now()]);
  $paid=$inv->paid_cents+$cents;$inv->update(['paid_cents'=>$paid,'status'=>$paid>=$inv->total_cents?'paid':'partial']);
  $this->audit('payment',$inv);return back()->with('success','Payment recorded.');}
}
