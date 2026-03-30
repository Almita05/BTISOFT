<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $user = DB::table('usuarios')
            ->where('usuario', $request->usuario)
            ->first();


           /* DB::table('usuarios')->insert([
    'usuario' => 'admin',
    'password' => Hash::make('123456')
]);*/


        //if ($user && Hash::check($request->password, $user->password)) 
        if ($user && $request->password == $user->password)
{

            // Guardar sesión
            session(['user' => $user]);

            // Redirigir a nueva vista
            return redirect('/dashboard');
        }

        return back()->with('error', 'Usuario o contraseña incorrectos');
    }
}

