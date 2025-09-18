<?php

use App\Http\Controllers\Api\DoctorsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::get("/doctors" ,  [DoctorsController::class , "index"] );
Route::post("/doctors/store" , [DoctorsController::class , 'store']);
Route::get("/doctors/{id}" , [DoctorsController::class , "show"]);
Route::put("/doctors/{id}/update" , [DoctorsController::class , "update"]);

Route::delete("/doctors/{id}" , [DoctorsController::class , "destroy"]);


// this is comment after push to github
