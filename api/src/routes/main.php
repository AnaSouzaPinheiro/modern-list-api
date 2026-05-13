<?php

use App\Http\Route;

Route::get('/', 'HomeController@index');

// CRUD Users
Route::post('/users/register', 'UserController@store');
Route::post('/users/login', 'UserController@login');
Route::get('/users/fetch', 'UserController@fetch');
Route::put('/users/update', 'UserController@update');
Route::delete('/users/delete', 'UserController@remove');

// CRUD Tasks
Route::get('/tasks', 'TaskController@fetchAll');
Route::get('/task/{id}/fetch', 'TaskController@fetch');
Route::post('/task/create', 'TaskController@create');
Route::put('/task/{id}/update', 'TaskController@update');
Route::delete('/task/{id}/delete', 'TaskController@remove');

// CRUD Lists
Route::get('/lists', 'ListaController@fetchAll');
Route::get('/list/{id}/fetch', 'ListaController@fetch');
Route::post('/list/create', 'ListaController@create');
Route::put('/list/{id}/update', 'ListaController@update');
Route::delete('/list/{id}/delete', 'ListaController@remove');

// CRUD Tags
Route::get('/tags', 'TagController@fetchAll');
Route::get('/tag/{id}/fetch', 'TagController@fetch');
Route::post('/tag/create', 'TagController@create');
Route::put('/tag/{id}/update', 'TagController@update');
Route::delete('/tag/{id}/delete', 'TagController@remove');

// Stats
Route::get('/stats/today', 'StatsController@today');
Route::get('/stats/week', 'StatsController@week');