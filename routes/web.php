<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,DashboardController,DepartmentController,DoctorController,PatientController,AppointmentController,MedicalRecordController,PrescriptionController,MedicationController,InvoiceController,LabOrderController,InventoryItemController,ReportController};
Route::get('/',fn()=>redirect()->route('dashboard'));
Route::get('/login',[AuthController::class,'showLogin'])->name('login');
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout'])->name('logout');
Route::middleware('auth')->group(function(){
 Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
 Route::resource('departments',DepartmentController::class)->middleware('role:admin,receptionist');
 Route::resource('doctors',DoctorController::class)->middleware('role:admin,receptionist,doctor');
 Route::resource('patients',PatientController::class)->middleware('role:admin,receptionist,doctor,nurse');
 Route::resource('appointments',AppointmentController::class)->middleware('role:admin,receptionist,doctor,nurse');
 Route::resource('medical-records',MedicalRecordController::class)->middleware('role:admin,doctor,nurse');
 Route::resource('prescriptions',PrescriptionController::class)->middleware('role:admin,doctor,pharmacist');
 Route::resource('pharmacy',MedicationController::class)->middleware('role:admin,pharmacist,doctor');
 Route::resource('billing',InvoiceController::class)->middleware('role:admin,billing,receptionist');
 Route::post('/billing/{id}/pay',[InvoiceController::class,'pay'])->name('billing.pay')->middleware('role:admin,billing,receptionist');
 Route::resource('laboratory',LabOrderController::class)->middleware('role:admin,lab,doctor');
 Route::resource('inventory',InventoryItemController::class)->middleware('role:admin,pharmacist,nurse');
 Route::post('/inventory/{id}/adjust',[InventoryItemController::class,'adjust'])->name('inventory.adjust')->middleware('role:admin,pharmacist,nurse');
 Route::get('/reports',[ReportController::class,'index'])->name('reports')->middleware('role:admin,billing');
});
