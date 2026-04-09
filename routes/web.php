<?php
// Importa a Facade Route para definir as rotas da aplicação
use Illuminate\Support\Facades\Route;
/**
 * Rota Raiz ('/')
 * Quando o usuário acessa o endereço principal do site, 
 * o sistema retorna a view 'welcome' (geralmente a página inicial padrão do Laravel).
 */

Route::get('/', function () {
    return view('welcome');
});
// Importa o controlador UsuarioController para vincular as rotas a métodos específicos

use App\Http\Controllers\UsuarioController;
/**
 * Rota para Listagem de Usuários ('/usuario')
 * Quando acessada via GET, chama o método 'index' dentro do UsuarioController.
 * Geralmente usado para exibir uma lista de usuários.
 */

Route::get('/usuario',[UsuarioController::class,'index']);
/**
 * Rota para Salvar Usuários ('/usuario/salvar')
 * Quando acessada via GET, chama o método 'salvar' dentro do UsuarioController.
 * Nota: Para formulários reais de criação, recomenda-se o uso do método POST.
 */
Route::post('/usuario/salvar',[UsuarioController::class,'salvar']);

