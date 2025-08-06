<?php

namespace App\Http\Controllers;

use App\Mail\sendPassowrdMailer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
class DashboardController extends Controller
{
    public function adminDash(){
        $users = User::whereDoesntHave('roles', function($fun){
            $fun->where('name', 'admin');
        })->get();

        return view('admin-dashboard', compact('users'));
    }


    public function verifyUser(Request $request, User $user){
        if($request->verified){
            $userPassword = Str::password(16);

            $user->update([
                "verified" => true,
                "password" => Hash::make($userPassword)
            ]);


            Mail::to("chafikidrissisara@gmail.com")->send(new sendPassowrdMailer($user->email, $userPassword, $user->name));

            return back();

        }
    }
}
