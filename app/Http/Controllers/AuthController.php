<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Services\AuditoriaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    private AuditoriaService $auditoria;

    public function __construct(
        AuditoriaService $auditoria
    ) {
        $this->auditoria = $auditoria;
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {

        $request->validate([

            'email' => 'required|email',

            'password' => 'required',

        ]);

        $usuario = Usuario::where(

            'Email',

            $request->email

        )

        ->where(

            'Ativo',

            true

        )

        ->first();

        if (!$usuario) {

            return back()->with(

                'error',

                'Usuário não encontrado.'

            );

        }

        if (!password_verify(

            $request->password,

            $usuario->SenhaHash

        )) {

            return back()->with(

                'error',

                'Senha inválida.'

            );

        }

        Auth::login($usuario);

        $usuario->update([

            'UltimoLogin' => now(),

        ]);

        $this->auditoria->registrar(

            modulo: 'Sistema',

            acao: 'Login',

            evento: 'Login no Sistema',

            registro: "Usuário #{$usuario->Id}",

            observacao: "Usuário {$usuario->Nome} realizou login."

        );

        return redirect()->route('dashboard');
    }

    public function logout()
    {
        $usuario = auth()->user();

        if ($usuario) {

            $this->auditoria->registrar(

                modulo: 'Sistema',

                acao: 'Logout',

                evento: 'Logout do Sistema',

                registro: "Usuário #{$usuario->Id}",

                observacao: "Usuário {$usuario->Nome} realizou logout."

            );

        }

        Auth::logout();

        request()->session()->invalidate();

        request()->session()->regenerateToken();

        return redirect()->route('login');
    }
}
