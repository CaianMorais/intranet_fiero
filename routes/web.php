<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use Adldap\Laravel\Facades\Adldap;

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

Route::get('/test-ldap', function () {
    try {
        $user = Adldap::search()->users()->find('caian.morais');  // Substitua 'username' pelo nome do usuário de teste
        return $user;
    } catch (\Adldap\Auth\BindException $e) {
        return 'Erro de conexão com o LDAP: ' . $e->getMessage();
    }
});
