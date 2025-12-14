<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::group(['namespace' => 'App\Http\Controllers'], function () {

    Route::get('/', function () {
        return view('welcome');
    });

    Auth::routes();

    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    Route::get('/students', 'StudentController@index')->name('students.index'); 
    Route::get('/students/create', 'StudentController@create')->name('students.create');
    Route::post('/students', 'StudentController@store')->name('students.store');
    Route::get('/students/{student}', 'StudentController@show')->name('students.show');
    Route::get('/students/{student}/edit', 'StudentController@edit')->name('students.edit');
    Route::put('/students/{student}', 'StudentController@update')->name('students.update');
    Route::delete('/students/{student}', 'StudentController@destroy')->name('students.destroy');
    Route::resource('students', 'StudentController');
    Route::resource('/subjects', 'SubjectController'); 
    Route::resource('/halls', 'HallController');
    Route::resource('/timetables', 'StudentTimetableController');
    Route::resource('/groups', 'LecturerGroupController');
    
});