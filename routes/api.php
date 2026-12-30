<?php
use App\Http\Controllers\CrudController;
use Illuminate\Support\Facades\Route;

$slugs = array_keys(config('cabinet'));
Route::get('/{r}', [CrudController::class, 'apiIndex'])->whereIn('r', $slugs);
Route::get('/{r}/{id}', [CrudController::class, 'apiShow'])->whereIn('r', $slugs)->whereNumber('id');
