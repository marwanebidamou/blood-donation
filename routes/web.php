<?php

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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return redirect('/');
});


Route::get('/ChangePassword', function () {
    return view('change_password');
});

Auth::routes();


Route::get('/home', 'HomeController@index')->name('home');


Route::get('/admin','AdminController@home');

Route::group(['middleware' => ['admin']], function () {
    Route::resource('/admin/employee', 'EmployeeController');
    Route::post('/admin/employee/{employee}/DroitCentres', 'EmployeeController@SetCentres');
    Route::post('/admin/employee/{employee}/DroitSpeciales', 'EmployeeController@SetDroitSpeciales');

    Route::resource('/admin/donneur', 'DonneurController');


    Route::get('/admin/rdv/get_list_centres', 'RdvController@get_list_centres');
    Route::get('/admin/rdv/get_list_caravanes', 'RdvController@get_list_caravanes');
    Route::get('/admin/rdv/get_list_caravane_itineraire/{caravane}', 'RdvController@get_list_caravane_itineraire');
    Route::get('/admin/rdv/{rdv}/confirmer', 'RdvController@confirmRdv');
    Route::get('/admin/rdv/{rdv}/annuler', 'RdvController@annulerRdv');
    Route::resource('/admin/rdv', 'RdvController');

    Route::resource('/admin/centre', 'CentreFixeController');
    Route::resource('/admin/caravane', 'CaravaneController');
    Route::get('/admin/caravane/{centre}/itineraire', 'CaravaneController@itineraire');
    Route::post('/admin/caravane/{centre}/itineraire', 'CaravaneController@addItineraire');
    Route::post('/admin/caravane/itineraire/{caravane_itineraire}', 'CaravaneController@updateItineraire');

    Route::get('/admin/caravane/{centre}/getListItineraire', 'CaravaneController@getListItineraire');



    Route::resource('/admin/caravane/itineraire', 'CaravaneItineraireController', ['except' => ['create', 'edit']]);



});

Route::get('/test',function (){

    return view('CentreProfil');

});

//region Front office
Route::get('/',function(){
    return view('home1');
});

Route::get('/SearchBlood','HomeController@SearchBlood');

Route::get('/Article',function()
{
    return view('Article');
});

Route::get('/SearchCenter','HomeController@SearchCenter');
Route::post('/SearchCenter','RdvController@store');


//region Articles
Route::get('/CanIGive',function()
{
    return view('article.CanIGive');
});

Route::get('/QuestionCanIGive',function()
{
    return view('article.QuestionCanIGive');
});
Route::get('/Attending',function()
{
    return view('article.Attending');
});
Route::get('/beforeDonation',function()
{
    return view('article.beforeDonation');
});

Route::get('/afterDonation',function()
{
    return view('article.afterDonation');
});

Route::get('/duringDonation',function()
{
    return view('article.duringDonation');
});

Route::get('/sang',function()
{
    return view('article.sang');
});

Route::get('/groupeSang',function()
{
    return view('article.groupeSang');
});

Route::get('/aboutBlood',function()
{
    return view('article.aboutBlood');
});

Route::get('/quiz',function()
{
    return view('article.quiz');
});

Route::get('/contact-us',function()
{
    return view('contact-us');
});

Route::get('/profile','HomeController@profile');
Route::post('/profile','HomeController@update_profile');

Route::get('/mesRdvs','HomeController@mesRdvs');