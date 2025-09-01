<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
       public function index()
    {
        return User::all();
    }

  
    public function store(Request $request)
    {
        $request->validate([
        'name' => 'required | string | max:255',
        'email' => 'required | email | unique:users,email', 
        'password' => 'required |string | min:6',

        ]);

        $user = User::create([
        'name' => $request->name, 
        'email' => $request->email,
        'password' => $request->password,

        ]);
    return response()->json($user, 201);

    }

   
    public function show($id)
    {
        $user  = User::findOrFail($id);
        return response()->json($user);
    }


    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
        'name' => 'required | string | max:255',
        'email' => 'required | email | unique:users,email', $id,
        'password' => 'required |string | min:6',
        ]);
    $user->name = $request->name ?? $user->name;
    $user->email = $request->email ?? $user->email;

    if($request->filled('password')) {
        $user->password = $request->password;
    }
    $user->save();
    return response()->json($user);

    }

        public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return response()->json(['message'=> 'Usuario Deletado com Sucesso']);

        
    }
    
   public function profile (Request $request) {
    $token = $request->attributes->get('access_token');
    $user = User::find($token->tokenable_id);
    return response()->json(['message'=>'Acesso liberado', 'user'=>$user]);
    }
}
