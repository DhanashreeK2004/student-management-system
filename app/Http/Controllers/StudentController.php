<?php

namespace App\Http\Controllers;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentController extends Controller
{
    public function index(){
    $search=request()->search;
    $course=request()->course;
    $sort=request()->sort;
    $students=Student::with('user')->whereHas('user',function($query){$query->where('role','student');})->when($search,function($query) use ($search){
        $query->where('course','like',"%{$search}%")->orWhereHas('user',function($query) use ($search){
            $query->where('name','like',"%{$search}%")->orWhere('email','like',"%{$search}%");
        });
    } )->when($course,function($query) use ($course){
        $query->where('course',$course);
    } )->when($sort=='latest',function($query){
        $query->latest();
    })->when($sort=='year',function($query){
        $query->orderBy('year');
    })->when($sort=='name_asc',function($query){
        $query->orderBy(User::select('name')->whereColumn('users.id','students.user_id'),'asc');
    })->when($sort=='name_desc',function($query){
        $query->orderBy(User::select('name')->whereColumn('users.id','students.user_id'),'desc');
    })
    ->paginate(5)->withQueryString();  
    $totalStudents=Student::count();
    $cseCount=Student::where('course','CSE')->count();
    $eceCount=Student::where('course','ECE')->count();
    $itCount=Student::where('course','IT')->count();
    $aeroCount=Student::where('course','AERO')->count();
    $civilCount=Student::where('course','CIVIL')->count();
    $mechCount=Student::where('course','MECH')->count();
    $eeeCount=Student::where('course','EEE')->count();
    return view('admin.dashboard',compact('students','totalStudents','cseCount','eceCount','itCount','eeeCount','mechCount','civilCount','aeroCount'));
    }
    public function create(){
        return view('admin.create');
    }
    public function store(Request $request){
        $request->validate([
            'name'=>'required',
            'email'=>'required|unique:users,email',
            'password'=>'required|min:6',
            'course'=>'required|string',
            'year'=>'required',
            'dob'=>'required|date',
            'phone'=>'required',
            'address'=>'required',
            'photo'=>'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        $photo=null;
        if($request->hasFile('photo')){
            $photo=$request->file('photo')->store('students','public');
        }
        $user=User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'role'=>'student',
            'phone'=>$request->phone,
            'address'=>$request->address,
            'photo'=>$request->photo,
        ]);
        Student::create([
            'user_id'=>$user->id,
            'course'=>$request->course,
            'year'=>$request->year,
            'dob'=>$request->dob,
        ]);
        return redirect()->route('admin.dashboard')->with('success','Student Added Successfully');
        
    }
    public function edit($id){
        $student=Student::with('user')->findOrFail($id);
        return view('admin.edit',compact('student'));
    }
    public function update(Request $request,$id){
        $student=Student::with('user')->findOrFail($id);
        $request->validate(['photo'=>'nullable|image|mimes:jpg,jpeg,png|max:2048',]);
        $student->update([
            'course'=>$request->course,
            'dob'=>$request->dob,
            'year'=>$request->year,
        ]);
        $student->user->update([
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'address'=>$request->address,
        ]);
        if($request->hasFile('photo')){
            if($student->user->photo){
                Storage::disk('public')->delete($student->user->photo);}
                $photo=$request->file('photo')->store('students','public');
                $student->user->update([
                    'photo'=>$photo,
                ]);
            
        }
        return redirect()->route('admin.dashboard')->with('success','Student Updated Successfully');
    }
    public function destroy($id){
        DB::transaction(function () use($id){
        $student=Student::with('user')->findOrFail($id);
        $user=$student->user;
        if($user && $user->photo){
            Storage::disk('public')->delete($user->photo);
        }
        $student->delete();
        if($user){
            $user->delete();
        }
        });
        return redirect()->route('admin.dashboard')->with('success','Student deleted successfully');
    }
    public function downloadPDF(){
        $students=Student::with('user')->whereHas('user',function($query){
            $query->where('role','student');})->get();
        $pdf=Pdf::loadView('admin.report',compact('students'));
        return $pdf->download('Student_Report.pdf');
    }
}
