<?php namespace App\Http\Controllers;
use Illuminate\Http\Request; use App\Models\AuditLog;
abstract class CrudController extends Controller{
 protected string $model; protected string $title; protected string $routeName; protected array $columns=[]; protected array $fields=[]; protected array $search=[]; protected array $with=[];
 protected function audit($a,$m){AuditLog::create(['user_id'=>auth()->id(),'action'=>$a,'model_type'=>class_basename($m),'model_id'=>$m->id]);}
 public function index(Request $r){$q=$this->model::query()->with($this->with)->latest();
  if($r->filled('q')&&$this->search){$q->where(function($x)use($r){foreach($this->search as $f)$x->orWhere($f,'like','%'.$r->q.'%');});}
  if($r->filled('status'))$q->where('status',$r->status);
  return view('crud.index',['title'=>$this->title,'routeName'=>$this->routeName,'columns'=>$this->columns,'items'=>$q->paginate(15)->withQueryString(),'q'=>$r->q]);}
 public function create(){return view('crud.form',['title'=>$this->title,'routeName'=>$this->routeName,'fields'=>$this->resolveFields(),'item'=>null]);}
 public function store(Request $r){$data=$this->validated($r);$item=$this->model::create($data);$this->afterSave($item,$r,true);$this->audit('created',$item);return redirect()->route($this->routeName.'.index')->with('success',$this->title.' created.');}
 public function show($id){$item=$this->model::with($this->with)->findOrFail($id);return view('crud.show',['title'=>$this->title,'routeName'=>$this->routeName,'columns'=>$this->columns,'item'=>$item]);}
 public function edit($id){$item=$this->model::findOrFail($id);return view('crud.form',['title'=>$this->title,'routeName'=>$this->routeName,'fields'=>$this->resolveFields(),'item'=>$item]);}
 public function update(Request $r,$id){$item=$this->model::findOrFail($id);$item->update($this->validated($r,$item));$this->afterSave($item,$r,false);$this->audit('updated',$item);return redirect()->route($this->routeName.'.index')->with('success',$this->title.' updated.');}
 public function destroy($id){$item=$this->model::findOrFail($id);$this->audit('deleted',$item);$item->delete();return back()->with('success',$this->title.' deleted.');}
 protected function afterSave($item,Request $r,bool $created){}
 protected function resolveFields(){return collect($this->fields)->map(function($f){
   if(($f['type']??'')==='relation'){$f['options']=$f['model']::orderBy('name')->pluck('name','id')->all();$f['type']='select';}
   return $f;})->all();}
 protected function validated(Request $r,$item=null){$rules=[];$data=[];
  foreach($this->fields as $f){$name=$f['name'];$req=($f['required']??false)?'required':'nullable';
   $type=match($f['type']){'number','money','relation'=>'numeric','date'=>'date','datetime-local'=>'date','email'=>'email',default=>'string'};
   if($name==='code'&&$item)$req='required';
   $rules[$name]="$req|$type".(($f['max']??false)?'|max:'.$f['max']:'');
   if($name==='email')$rules[$name].='|max:255';
  }
  $v=$r->validate($rules);
  foreach($this->fields as $f){$name=$f['name'];if(!array_key_exists($name,$v))continue;$val=$v[$name];
   if($f['type']==='money'){$data[$name]=(int)round(((float)$val)*100);}
   else $data[$name]=$val==='' ? null : $val;}
  return $data;}
}
