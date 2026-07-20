<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showRegister(){
    return view('register');
    }
    public function register(Request $request){
        $data=$request->validate([
            'name'=>'required|string',
            'email'=>'required|unique:users,email',
            'password'=>'required|min:6',
            'phone'=>'required',
            'address'=>'required',
        ]);
        $users=User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'role'=>'student',
            'phone'=>$request->phone,
            'address'=>$request->address
        ]);
        Student::create([
            'user_id'=>$users->id,
            'course'=>$request->course,
            'year'=>$request->year,
            'dob'=>$request->dob
        ]);
        return redirect()->route('login');
    }
    public function showLogin(){
        return view('login');
    }
    public function login(Request $request){
    $request->validate([
        'email'=>'required|email',
        'password'=>'required' 
    ]);
    if(Auth::attempt([
    'email'=>$request->email,
    'password'=>$request->password])){
        $request->session()->regenerate();
        if(Auth::user()->role=='admin'){
            return redirect()->route('admin.dashboard');
        }else{
        return redirect()->route('dashboard');
        }
    } else{
        return back()->with('error','Invalid password or email');
    }
    
    }
    public function logout(Request $request){
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
    }
    public function dashboard(){
        $user=Auth::user();
        $student=Student::where('user_id',Auth::id())->first();
        return view('dashboard',compact('user','student'));
    }
}
