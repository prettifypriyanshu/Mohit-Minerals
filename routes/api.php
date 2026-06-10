<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\JobCategoryController;
use App\Http\Controllers\NewsLetterController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StaticPageController;
use App\Http\Controllers\ContactController;

//API For BlogPage
Route::middleware('api.auth')->group(function () {
    //API For Harder Footer, and Home
    Route::get('meta_data/{id}', [StaticPageController::class, 'SelectMetaDataFromFrontEnd']);
    Route::get('hearder_service', [StaticPageController::class, 'SelectHeaderFooterServiceFromFrontEnd']);
    Route::get('home_all_data', [ServiceController::class, 'SelectAllActiveHomeDataFromFrontEnd']);

    //API For Journey About Us
    Route::get('journey_data', [ServiceController::class, 'SelectAllJourneyDataFromFrontEnd']);

    //API For Services
    Route::get('service_detail/{ServiceNameURL}', [ServiceController::class, 'BindServiceDataForFrontEnd']);

    //API For Media
    Route::get('media', [NewsLetterController::class, 'SelectAllActiveMediaForListingPage']);

    //API For BlogPage
    Route::get('blogs', [BlogController::class, 'SelectAllActiveBlogForListingPage']);
    Route::get('blog_detail/{BlogNameURL}', [BlogController::class, 'BindBlogDataForFrontEnd']);

    //API For Careers
    Route::get('career_all_data', [JobCategoryController::class, 'SelectAllJobCategoryForCareer']);
    Route::post('save_new_career_enquiry', [CareerController::class, 'SaveCareerEnquiry']);
    
    //Contact API
    Route::post('save_new_enquiry', [ContactController::class, 'SaveEnquiry']);
});