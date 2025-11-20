<?php

use App\Http\Controllers\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('buildings/{buildingId}/organizations', [Organization::class, 'getByBuilding']); 
Route::get('activities/{activityId}/organizations', [Organization::class, 'getByActivitySubtree']);
Route::get('organizations', [Organization::class, 'searchByName']);
Route::get('organizations/radius', [Organization::class, 'getByRadius']);
Route::get('organizations/{id}', [Organization::class, 'show']);

