<?php
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/* Route::get('/', function () {
    return view('welcome');
}); */


Route::get('/', function () {
    return view('home');
});


Route::get('/login', function () {
    return view('auth.login');
});



Route::post('/login', [AuthController::class, 'login']);





Route::get('/dashboard', function () {
    return view('dashboard');
});


Route::post('/logout', [AuthController::class, 'logout']);
 /*  Route::get('/post/{id?}/comment/{commentid?}', function ( string $id=null, string $comment=null) {
    if($id){
      return "<h1> Post ID : ". $id ."</h1><h2> " .$comment ."</h2>";
    }else{
      return "<h1> No ID Found </h1>";
    }
  
  }); */


  /* Route::get('/post/{id?}',function(string $id=null){
    if($id){
      return "<h1> Post ID : ". $id ."</h1>";
    }else{
      return "<h1> No ID Found </h1>";
    }
  
  })->whereIn('id', ['movie','song', 'paint']); */
  //Route::view('/post', 'post');

//Route::get('hello', function () {
   // return view('post');
//}); 



/* Route::get('/post/firstpost', function () {
  return view('firstpost');
  }); */ 