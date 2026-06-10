<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\StaticPageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\IndustryController;
use App\Http\Controllers\NewsLetterController;
use App\Http\Controllers\JourneyController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\JobCategoryController;

Route::get('/mohit-minerals-admin/login', [AdminLoginController::class, 'index']);
Route::post('/mohit-minerals-admin/login', [AdminLoginController::class, 'LoginCheck']);
Route::get('/mohit-minerals-admin/home', [AdminLoginController::class, 'AdminDashboardData']);
Route::get('/mohit-minerals-admin/logout', [AdminLoginController::class, 'Logout']);
Route::get('/mohit-minerals-admin/change-password', [AdminLoginController::class, 'ChangePassword'])->middleware('page.permission:5,DeleteOnly');
Route::post('/mohit-minerals-admin/change-password', [AdminLoginController::class, 'UpdatePassword'])->middleware('page.permission:5,DeleteOnly');

Route::get('/mohit-minerals-admin/manage-user-list', [AdminLoginController::class, 'ManageUserList'])->middleware('page.permission:2,ReadOnly');
Route::get('/mohit-minerals-admin/add-upd-user-list', [AdminLoginController::class, 'FillData'])->middleware('page.permission:2,AddOnly');
Route::post('/mohit-minerals-admin/add-upd-user-list', [AdminLoginController::class, 'SaveNewUser'])->middleware('page.permission:2,AddOnly');
Route::put('/mohit-minerals-admin/add-upd-user-list/{id}', [AdminLoginController::class, 'UpdateNewUser'])->middleware('page.permission:2,ModifiedOnly');


Route::get('/mohit-minerals-admin/manage-service', [ServiceController::class, 'ManageService'])->middleware('page.permission:6,ReadOnly');
Route::get('/mohit-minerals-admin/addupd-service', [ServiceController::class, 'FillData'])->middleware('page.permission:6,AddOnly');
Route::post('/mohit-minerals-admin/addupd-service', [ServiceController::class, 'SaveService'])->middleware('page.permission:6,AddOnly');
Route::post('/mohit-minerals-admin/display-order-service', [ServiceController::class, 'UpdateDisplayOrder'])->middleware('page.permission:6,ModifiedOnly');
Route::put('/mohit-minerals-admin/addupd-service/{id}', [ServiceController::class, 'updateService'])->middleware('page.permission:6,ModifiedOnly');
Route::post('/mohit-minerals-admin/manage-service-delete/{id}', [ServiceController::class, 'DeleteService'])->middleware('page.permission:6,DeleteOnly');


Route::get('/mohit-minerals-admin/manage-news-letter', [NewsLetterController::class, 'ManageNewsLetter'])->middleware('page.permission:30,ReadOnly');
Route::post('/mohit-minerals-admin/display-order-news-letter', [NewsLetterController::class, 'UpdateDisplayOrder'])->middleware('page.permission:30,ReadOnly');
Route::get('/mohit-minerals-admin/addupd-news-letter', [NewsLetterController::class, 'FillData'])->middleware('page.permission:30,ReadOnly');
Route::post('/mohit-minerals-admin/addupd-news-letter', [NewsLetterController::class, 'SaveNewsLetter'])->middleware('page.permission:30,ReadOnly');
Route::put('/mohit-minerals-admin/addupd-news-letter/{id}', [NewsLetterController::class, 'updateNewsLetter'])->middleware('page.permission:30,ModifiedOnly');
Route::post('/mohit-minerals-admin/manage-news-letter-delete/{id}', [NewsLetterController::class, 'DeleteNewsLetter'])->middleware('page.permission:30,DeleteOnly');

Route::get('/mohit-minerals-admin/manage-client', [ClientController::class, 'ManageClient'])->middleware('page.permission:22,ReadOnly');

Route::post('/mohit-minerals-admin/display-order-client', [ClientController::class, 'UpdateDisplayOrder'])->middleware('page.permission:22,ModifiedOnly');

Route::get('/mohit-minerals-admin/addupd-client', [ClientController::class, 'FillData'])->middleware('page.permission:22,AddOnly');

Route::post('/mohit-minerals-admin/addupd-client', [ClientController::class, 'SaveClient'])->middleware('page.permission:22,AddOnly');

Route::put('/mohit-minerals-admin/addupd-client/{id}', [ClientController::class, 'updateClient'])->middleware('page.permission:22,ModifiedOnly');

Route::post('/mohit-minerals-admin/manage-client-delete/{id}', [ClientController::class, 'DeleteClient'])->middleware('page.permission:22,DeleteOnly');

Route::get('/mohit-minerals-admin/manage-journey', [JourneyController::class, 'ManageJourney'])->middleware('page.permission:22,ReadOnly');

Route::post('/mohit-minerals-admin/display-order-journey', [JourneyController::class, 'UpdateDisplayOrder'])->middleware('page.permission:22,ModifiedOnly');

Route::get('/mohit-minerals-admin/addupd-journey', [JourneyController::class, 'FillData'])->middleware('page.permission:22,AddOnly');

Route::post('/mohit-minerals-admin/addupd-journey', [JourneyController::class, 'SaveJourney'])->middleware('page.permission:22,AddOnly');

Route::put('/mohit-minerals-admin/addupd-journey/{id}', [JourneyController::class, 'updateJourney'])->middleware('page.permission:22,ModifiedOnly');

Route::post('/mohit-minerals-admin/manage-journey-delete/{id}', [JourneyController::class, 'DeleteJourney'])->middleware('page.permission:22,DeleteOnly');


Route::get('/mohit-minerals-admin/manage-industry', [IndustryController::class, 'ManageIndustry'])->middleware('page.permission:32,ReadOnly');

Route::post('/mohit-minerals-admin/display-order-industry', [IndustryController::class, 'UpdateDisplayOrder'])->middleware('page.permission:32,ModifiedOnly');

Route::get('/mohit-minerals-admin/addupd-industry', [IndustryController::class, 'FillData'])->middleware('page.permission:32,AddOnly');

Route::post('/mohit-minerals-admin/addupd-industry', [IndustryController::class, 'SaveIndustry'])->middleware('page.permission:32,AddOnly');

Route::put('/mohit-minerals-admin/addupd-industry/{id}', [IndustryController::class, 'updateIndustry'])->middleware('page.permission:32,ModifiedOnly');

Route::post('/mohit-minerals-admin/manage-industry-delete/{id}', [IndustryController::class, 'DeleteIndustry'])->middleware('page.permission:32,DeleteOnly');

Route::get('/mohit-minerals-admin/manage-career', [CareerController::class, 'ManageAllEnquiry'])->middleware('page.permission:34,ReadOnly');

Route::delete('/mohit-minerals-admin/manage-career-delete/{id}', [CareerController::class, 'DeleteEnquiry'])->middleware('page.permission:34,DeleteOnly');

Route::get('/mohit-minerals-admin/manage-job-category', [JobCategoryController::class, 'ManageJobCategory'])->middleware('page.permission:33,ReadOnly');
Route::get('/mohit-minerals-admin/addupd-job-category', [JobCategoryController::class, 'FillData'])->middleware('page.permission:33,AddOnly');
Route::post('/mohit-minerals-admin/display-order-job-category', [JobCategoryController::class, 'UpdateDisplayOrder'])->middleware('page.permission:33,ModifiedOnly');
Route::post('/mohit-minerals-admin/addupd-job-category', [JobCategoryController::class, 'SaveJobCategory'])->middleware('page.permission:33,AddOnly');
Route::put('/mohit-minerals-admin/addupd-job-category/{id}', [JobCategoryController::class, 'updateJobCategory'])->middleware('page.permission:33,ModifiedOnly');
Route::post('/mohit-minerals-admin/manage-job-category-delete/{id}', [JobCategoryController::class, 'DeleteJobCategory'])->middleware('page.permission:33,DeleteOnly');

Route::get('/mohit-minerals-admin/manage-blog', [BlogController::class, 'ManageBlog'])->middleware('page.permission:14,ReadOnly');
Route::get('/mohit-minerals-admin/addupd-blog', [BlogController::class, 'FillData'])->middleware('page.permission:14,AddOnly');
Route::post('/mohit-minerals-admin/addupd-blog', [BlogController::class, 'SaveBlog'])->middleware('page.permission:14,AddOnly');
Route::put('/mohit-minerals-admin/addupd-blog/{id}', [BlogController::class, 'updateBlog'])->middleware('page.permission:14,ModifiedOnly');
Route::post('/mohit-minerals-admin/manage-blog-delete/{id}', [BlogController::class, 'DeleteBlog'])->middleware('page.permission:14,DeleteOnly');

Route::get('/mohit-minerals-admin/manage-static-page', [StaticPageController::class, 'ManageStaticPage'])->middleware('page.permission:15,ReadOnly');
Route::get('/mohit-minerals-admin/addupd-static-page', [StaticPageController::class, 'FillData'])->middleware('page.permission:15,AddOnly');
Route::post('/mohit-minerals-admin/addupd-static-page', [StaticPageController::class, 'SaveStaticPage'])->middleware('page.permission:15,AddOnly');
Route::put('/mohit-minerals-admin/addupd-static-page/{id}', [StaticPageController::class, 'updateStaticPage'])->middleware('page.permission:15,ModifiedOnly');
Route::delete('/mohit-minerals-admin/manage-static-page-delete/{id}', [StaticPageController::class, 'DeleteStaticPage'])->middleware('page.permission:15,DeleteOnly');


Route::get('/mohit-minerals-admin/manage-contact-us', [ContactController::class, 'ManageAllEnquiry'])->middleware('page.permission:4,ReadOnly');
Route::delete('/mohit-minerals-admin/manage-contact-us-delete/{id}', [ContactController::class, 'DeleteEnquiry'])->middleware('page.permission:4,DeleteOnly');

//Forntend to use in future
Route::get('/', fn() => view('FrontEndPanel.index'));

Route::post('/new-enquiry-save', [ContactController::class, 'SaveEnquiry']);
Route::post('/new-enquiry-normal', [ContactController::class, 'SaveEnquiryNormal']);

//Services Forntend
Route::get('/k9-services/about-us', fn() => view('FrontEndPanel.K9Service.AboutUs'));
Route::get('/k9-services/contact-us', fn() => view('FrontEndPanel.K9Service.ContactUs'));
Route::get('/k9-services/locations', fn() => view('FrontEndPanel.K9Service.Locations'));
Route::get('/k9-services/privacy-policy', fn() => view('FrontEndPanel.K9Service.PrivacyPolicy'));
Route::get('/k9-services/terms-and-condition', fn() => view('FrontEndPanel.K9Service.TermsAndCondition'));
Route::get('/k9-services/something-went-wrong', fn() => view('FrontEndPanel.K9Service.SomethingWentWrong'));
Route::get('/k9-services/thank-you', fn() => view('FrontEndPanel.K9Service.ThankYou'));
Route::get('/k9-services/service/{ServiceNameURL}', [ServiceController::class, 'BindServiceDataForFrontEnd']);
Route::get('/k9-services/blogs', [BlogController::class, 'SelectAllActiveBlogForListingPage']);
Route::get('/k9-services/blog/{BlogNameURL}', [BlogController::class, 'BindBlogDataForFrontEnd']);
