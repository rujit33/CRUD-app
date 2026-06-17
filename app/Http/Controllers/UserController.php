<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function register(Request $request){
    $incomingFields=$request->validate([
        'name'=>['required','min:3',Rule::unique('users','name')],
        'email'=>'required|email',
        'password'=>'required'
    ]);   
    $incomingFields['password']=bcrypt($incomingFields['password']);
    $user=User::create($incomingFields);
    auth()->login($user);           
    return  redirect('/')->with('success','Thanks for registering');
    }

    public function logout(){
        auth()->logout();
        return redirect('/')->with('success','You have been logged out.');
    }

    public function login(Request $request){
        $incomingFields=$request->validate([
            'lemail'=>'required|email',
            'lpassword'=>'required'
        ]);
       
        if(auth()->attempt(['email'=>$incomingFields['lemail'],'password'=>$incomingFields['lpassword']])){
            $request->session()->regenerate();
        

        }
        return redirect('/');
    }
}
