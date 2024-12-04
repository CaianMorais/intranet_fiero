<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ServicoController;
use App\Http\Controllers\GlpiController;
use Adldap\Laravel\Facades\Adldap;
use App\Http\Controllers\NotificacoesController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/', [IndexController::class, 'index'])->name('intranet.home');
Route::get('/encontrar', [IndexController::class, 'Encontrar'])->name('intranet.encontrar');
Route::get('/unidades/{idUnidade}', [IndexController::class,'getUnidades']);
// Route::get('/computadores', [GlpiController::class, 'Localizador'])->name('glpi.computadores');
// Route::get('/computadores/{idComputador}', [GlpiController::class, 'getComputer']);

Route::get('/admin', [AuthController::class, 'Login'])->name('intranet.admin');
Route::post('/auth', [AuthController::class,'Autenticar'])->name('intranet.auth');
Route::get('/logout', [AuthController::class,'Logout'])->name('intranet.logout');

Route::prefix('servicos')->group(function () {
    Route::post('/store', [ServicoController::class, 'store'])->name('servicos.store');
    Route::get('/{id}', [ServicoController::class, 'show'])->name('servicos.show');
    Route::put('/{id}', [ServicoController::class, 'update'])->name('servicos.update');
    Route::delete('/{id}', [ServicoController::class, 'destroy'])->name('servicos.destroy');
});

Route::prefix('notificacoes')->group(function () {
    Route::get('/', [NotificacoesController::class, 'criar'])->name('notificacao.home');
    Route::post('/store', [NotificacoesController::class, 'store'])->name('notificacao.store');
    Route::get('/alterar/{id}', [NotificacoesController::class,'atualizarPublicado'])->name('notificacao.atualizar');
    Route::get('/lista', [NotificacoesController::class,'lista'])->name('notificacoes.lista');
    Route::get('/view/{id}', [NotificacoesController::class,'view'])->name('notificacoes.view');
});


// Route::get('/test-ldap', function () {
//     try {
//         $groupDN = 'CN=Coordenação Tecnologia da Informação,OU=Informatica,OU=CasaDaIndustria,DC=fiero,DC=org';  // DN do grupo que você deseja filtrar

//         $user = Adldap::search()->users()
//             ->where('sAMAccountName', '=', 'sandro.nascimento')
//             ->where('memberOf', '=', $groupDN)
//             ->first();

//         if ($user) {
//             return response()->json($user->getAttributes(), 200, [], JSON_INVALID_UTF8_IGNORE);
//         } else {
//             return 'Usuário não encontrado ou fora do grupo.';
//         }
//     } catch (\Exception $e) {
//         return 'Erro ao conectar ao AD: ' . $e->getMessage();
//     }
// });


// Route::get('/test-ad', function () {
//     try {
//         $ldap = Adldap::getProvider('default');
//         $ldap->connect();

//         return 'Conexão ao AD foi bem-sucedida!';
//     } catch (\Exception $e) {
//         return 'Erro ao conectar ao AD: ' . $e->getMessage();
//     }
// });
