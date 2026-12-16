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

// page routes
Route::get('welcome','PagesController@welcome');
Route::get('contact','PagesController@contact');
Route::get('help','PagesController@help');
Route::get('unauthorized','PagesController@unauthorized');

// document routes
Route::get('download/{document}', 'DocumentsController@download');
Route::post('download/all', 'DocumentsController@downloadAll')->name('download.all');

// data routes
Route::post('ajax/document/search/{partial}', 'DocumentsController@search');
Route::post('ajax/subcategories/{category}/{section}/{area?}', 'CategoriesController@getSubcategories');
Route::post('ajax/tertiarycategories/{category}/{subcategory}', 'CategoriesController@getTertiaryCategories');

// category routes
Route::get('category/{category}/{subcategory?}', 'CategoriesController@documentCategoryList')->name('category');
Route::get('category/list/{category}/{subcategory}/{tertiary?}', 'CategoriesController@categoryDocuments')->name('category.documents');

// **** USER ROUTES
Route::get('user/profile', 'UsersController@edit')->name('profile');  // show edit page for current or selected user
Route::delete('user/delete/{user}', 'UsersController@delete')->middleware('admin');
Route::patch('user/update', 'UsersController@update');  // update user account
Route::post('user/create', 'UsersController@create');  // create user account
Route::get('user/renew/{token}', 'Auth\RegisterController@renew');  // used for renew link for user accounts
Route::get('user/expire', 'UsersController@expire');  // expire user accounts (cron job)
Route::get('user/validate/{token}', 'Auth\RegisterController@validateUser')->name('user.validate');
Route::post('user/validate/resend', 'Auth\RegisterController@resendValidation');
Route::get('user/validate', 'Auth\RegisterController@needValidation');
Route::get('user/password', 'UsersController@newPassword')->name('user.password');
Route::patch('user/password', 'UsersController@savePassword');

// **** ADMIN ROUTES
Route::post('admin/category/delete/{category}', 'AdminController@deleteCategory')->name('admin.category.delete');  // show categories page
Route::get('admin/categories', 'AdminController@showCategories')->name('admin.categories');
Route::post('admin/categories', 'AdminController@saveCategory')->name('admin.category.save');

// user functions
Route::get('user/add', 'AdminController@addUser');  // show add page for new user
Route::get('user/approve/{user}', 'Auth\RegisterController@approveUser')->middleware('admin');
Route::get('admin/approve', 'AdminController@approve');  // show approval page for new users
Route::patch('admin/approve', 'AdminController@saveApprove');  // save approval for new users
Route::get('user/lookup', 'AdminController@userLookup');  // look up user by type and name
Route::get('user/single/{user}', 'AdminController@specificUserLookup');  // look up user by id
Route::post('user/lookup', 'AdminController@userLookup');  // show either user list or user profile form
Route::get('user/list/{user_type}', 'AdminController@userList');  // show add page for new user

// statistics
Route::get('admin/stats', 'AdminController@statistics');  // show statistics overview
Route::post('admin/stats', 'AdminController@statistics');  // show statistics overview
Route::get('admin/stats/user/{start}/{end}', 'AdminController@statisticsUser');  // show statistics user logins
Route::get('admin/stats/user', 'AdminController@statisticsUser');  // show statistics user logins
Route::get('admin/stats/document/{start}/{end}', 'AdminController@statisticsDocument');  // show statistics document downloads
Route::get('admin/stats/document', 'AdminController@statisticsDocument');  // show statistics document downloads

// download
Route::get('admin/download/{doc}', 'AdminController@download'); // download admin documents

// document functions
Route::get('document/upload/section','PagesController@uploadSection');
Route::get('document/upload', 'DocumentsController@upload')->middleware('admin');
Route::post('document/create', 'DocumentsController@create')->middleware('admin');
Route::get('document/delete/{document}/{cat}/{subcat}', 'DocumentsController@delete')->middleware('admin');
Route::get('document/edit/{document}/{cat}/{subcat}', 'DocumentsController@edit')->middleware('admin');
Route::post('document/edit/{document}', 'DocumentsController@save')->middleware('admin');
Route::post('document/save', 'DocumentsController@create')->name('document.save')->middleware('admin');
Route::get('document/review', 'DocumentsController@review')->name('document.review')->middleware('auth');
Route::post('document/review', 'DocumentsController@reviewSave')->name('document.reviewSave')->middleware('auth');
Route::get('document/renew', 'DocumentsController@renew')->name('document.renew')->middleware('auth');

// event functions
Route::get('event-presentations', 'EventsController@category')->name('events.category')->middleware('auth');
Route::get('event-presentations/{category}/{subcategory}', 'EventsController@list')->name('events.list')->middleware('auth');
/*
Route::get('event/upload', 'EventsController@upload')->middleware('admin');
Route::get('event/edit/{event}', 'EventsController@upload')->name('event.edit')->middleware('admin');
Route::post('event/save/{event?}', 'EventsController@save')->name('event.save')->middleware('admin');
Route::post('event/delete/{event}', 'EventsController@delete')->name('event.delete')->middleware('admin');
*/

// education functions
Route::get('education/category/{category?}', 'EducationController@category')->name('education.category')->middleware('auth');
Route::get('education/list/{category}/{subcategory}', 'EducationController@list')->name('education.list')->middleware('auth');
Route::get('education/view/{education}', 'EducationController@view')->name('education.view')->middleware('auth');
Route::get('education/upload', 'EducationController@upload')->middleware('admin');
Route::get('education/edit/{education}', 'EducationController@upload')->name('education.edit')->middleware('admin');
Route::post('education/save/{education?}', 'EducationController@save')->name('education.save')->middleware('admin');
Route::post('education/delete/{education}', 'EducationController@delete')->name('education.delete')->middleware('admin');

// authentication routes
Auth::routes();

// home/main page route
Route::get('/home', 'PagesController@welcome')->name('home');
Route::get('/welcome', 'PagesController@welcome')->name('welcome');
Route::get('/', 'PagesController@index');


Route::get('import','ImportController@printLinks');
Route::get('import/check-documents','ImportController@checkDocuments');
Route::get('import/documents','ImportController@documents');
Route::get('import/education','ImportController@education');
Route::get('import/events','ImportController@events');
Route::get('import/users','ImportController@users');
Route::get('import/document/categories','ImportController@documentCategories');
Route::get('import/education/categories','ImportController@educationCategories');
Route::get('import/update-documents/{mode?}','ImportController@updateDocuments');
Route::get('import/update-document-author/{mode?}','ImportController@updateDocumentAuthor');
Route::get('import/update-document-upload/{mode?}','ImportController@updateDocumentUpload');

Route::get('missing-files','AdminController@missingFiles')->middleware('admin');

//Route::get('/ping', 'SolariumController@ping');
//Route::get('test-search','SolariumController@testsearch')->name('search');

Route::get('search','SolariumController@search')->name('search');
Route::get('search-preview','SearchPreviewController@search')->middleware('admin'); // TEMPORARY preview, remove after review

Route::get('index-all-files','SolariumController@indexAll');
Route::get('index-file/{document}','SolariumController@indexOne');
Route::get('index-files/{start}','SolariumController@indexMany');
Route::get('index-all-files/{document}','SolariumController@indexNext');

Route::get('test','HomeController@test');
