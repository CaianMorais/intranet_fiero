<?php

namespace App\Http\Controllers;

use Adldap\Laravel\Facades\Adldap;
use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function Login(){
        if (auth()->check()) {
            return redirect("/")->with("toast_error", "Você já está logado");
        }
        $notificacoes_ativas = verificarNotificacoes();
        return view("intranet.login")
            ->with('notificacoes_ativas', $notificacoes_ativas);
    }

    public function Autenticar(Request $request){
        $request->validate([
            'user' => 'required|string',
            'passwd' => 'required|string',
        ]);

        $username = $request->input('user');
        $password = $request->input('passwd');

        try {
            $groupDN = 'CN=Coordenação Tecnologia da Informação,OU=Informatica,OU=CasaDaIndustria,DC=fiero,DC=org';

            if (Adldap::auth()->attempt($username, $password)) {
                $user = Adldap::search()->users()
                    ->where('sAMAccountName', '=', $username)
                    ->where('memberOf', '=', $groupDN)
                    ->first();

                if ($user) {
                    $appUser = User::firstOrCreate(
                        ['username' => $username],
                        [
                            'name' => $user->getCommonName(),
                            'email' => $user->getEmail() ?: $username . '@fiero.org.br',
                            'username' => $username,
                            'password' => bcrypt('password'),
                        ]
                    );
    
                    // Autenticar no Laravel
                    auth()->login($appUser);
                    return redirect()->intended(route('intranet.home'))->with('toast_success', 'Autenticação bem-sucedida!');
                } else {
                    return back()->with('toast_error', 'Usuário não encontrado ou fora do grupo no AD.');
                }
            } else {
                return back()->with('toast_error', 'Usuário ou senha incorretos.');
            }

        } catch (\Exception $e){
            return back()->with('toast_error', 'Houve um erro ao conectar ao AD: ' . $e->getMessage());
        }
    }
    public function Logout(){
        session()->forget('user');
        auth()->logout();
        return redirect('/')->with('toast_success', 'Logout realizado');
    }
}
