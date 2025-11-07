<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExercicioController;
use App\Http\Controllers\TreinoController;
use Illuminate\Support\Facades\Auth; //precisa importar o auth pra fazer a condicional abaixo...

Route::get('/', function () {
    //com esse if consigo restringir a pagina que criei home, so pra visitantes
    //quem ja é registrado e esta logado... nao pode, pois nao tem sentido...
    if (Auth::check()) {
        return redirect()->route('exercicios.index');
    }
    return view('home');
});

// 3️⃣ Grupo protegido (só acessa logado)
Route::middleware('auth')->group(function () {
    // Perfil do usuário (editar, atualizar, deletar)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUDs protegidos do sistema...  
    Route::resource('exercicios', ExercicioController::class);
    Route::resource('treinos', TreinoController::class);
});

require __DIR__.'/auth.php';
