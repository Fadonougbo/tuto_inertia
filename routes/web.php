<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::inertia('/', 'welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::get("demo/users",function(){
   
    return inertia('demo/users',[
        'users'=>User::all()
    ]);

})->name('demo.users');


Route::get("demo/user/{user}",function(User $user){
   
    return inertia('demo/user',[
        'user'=>$user
    ]);
})->name('demo.user');




Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
