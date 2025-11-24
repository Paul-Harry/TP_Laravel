<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function save_traitement(Request $request){


        $request->validate([
            'name'=>'required',
            'email'=>'required',
            'password'=>'required',
            'role' => 'required|in:caissier,client',
        ]);

        $utilisateur = new User();
        $utilisateur->name = $request->name;
        $utilisateur->email = $request->email;
        $utilisateur->password = Hash::make($request->password);
        $utilisateur->role = $request->role;

        $utilisateur->save();

        return redirect('/register')->with('status', 'Vous avez été bien ajouté.');
   }

}
