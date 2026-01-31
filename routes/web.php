<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\ServiceController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\ProjectController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Dashboard\PdfController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\Frontend\Career\CareerController;
use App\Http\Controllers\Frontend\Course\CourseViewsController;

include_once("admin.php");

Route::match(['get', 'post'], 'login', [AuthController::class, 'login']);
Route::match(['get', 'post'], 'logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('careers')->as('careers.')->group(function(){
    Route::get('/', [CareerController::class, 'index'])->name('index');
    Route::get('/{slug}', [CareerController::class, 'show'])->name('show');
    Route::post('/{id}/apply', [CareerController::class, 'apply'])->name('apply');
});

Route::group(['prefix' => 'courses'], function () {
    Route::get('/type/{id}', [CourseViewsController::class, 'showCourses'])->name('coursesShow');
    Route::get('/category/{id}', [CourseViewsController::class, 'showCoursebyCategory'])->name('coursesShowByCategory');
    Route::get('/{id}', [CourseViewsController::class, 'showCourse'])->name('courseShow');
    Route::get('/course-enroll', [CourseViewsController::class, 'enrollCourse'])->name('courseEnroll');
});



Route::controller(ProjectController::class)->prefix('projects')->group(function () {
    Route::get('request', 'projectRequestForm')->name('projectRequest');
    Route::post('request', 'saveProjectRequest')->name('saveProjectRequest');
});
Route::controller(BlogController::class)->prefix('blogs')->group(function () {
    Route::get('/', 'index')->name('blogs');
    Route::get('/{slug}', 'show')->name('blogs.show');
    Route::get('/category/{id?}', 'showBlogbyCategory')->name('showBlogByCategory');
    Route::get('/tag/{tag}', 'showBlogbyTag')->name('showBlogByTag');
});
//Common Route for all type of dashboard users





//Route for Course regestration frontend
Route::group(['prefix' => 'course', 'as' => 'course.'], function () {
    Route::get('/registration/{id}', [CourseViewsController::class, 'courseRegistrationForm'])->name('registration-form');
    Route::post('/registration', [CourseViewsController::class, 'courseRegistration'])->name('registration');
});

//Route for generate and download dashboard course registration pdf
Route::group(['prefix' => 'admin/dashboard/course/course-registration', 'as' => 'course-registration.'], function () {
    Route::get('/generate-pdf/{id}', [PdfController::class, 'courseRegistrationPdfGen'])->name('generate-pdf');
});
//Route for generate and download frontend course registration pdf

Route::group(['prefix' => 'course/registration', 'as' => 'frontend-course-registration.'], function () {
    Route::get('/generate-pdf/{id}', [CourseViewsController::class, 'courseRegistrationPdfGen'])->name('generate-pdf');
});


Route::get('all-clients', [HomeController::class, 'allClients'])->name('allClients');
Route::get('all-partners', [HomeController::class, 'allPartners'])->name('allPartners');

Route::prefix('products')->as('products.')->group(function(){
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/category/{id}', [ProductController::class, 'productByCategory'])->name('productByCategory');
    Route::get('{product}', [ProductController::class, 'show'])->name('show');
});

Route::match(['get', 'post'], 'contact', [ContactController::class, 'index'])->name('contact');

Route::get('about-us', [AboutController::class, 'aboutus'])->name('aboutUs');
Route::get('about-team', [AboutController::class, 'aboutteam'])->name('aboutTeam');
Route::get('designphase', [AboutController::class, 'designphase'])->name('designPhase');

Route::prefix('services')->as('services.')->group(function(){
    Route::get('/', [ServiceController::class, 'index'])->name('index');
    Route::get('/{service}', [ServiceController::class, 'show'])->name('show');
    Route::get('/load-more-service', [ServiceController::class, 'loadMoreData'])->name('load-more');
});

// Route::group(['prefix' => 'services'], function () {    
//     Route::get('/service-details', function(){
//         $services= Service::first();
//         $lyfcycle = DevCycle::all();
//         $faqTopic= FAQTopic::findOrFail($services->faq_id);
//         return view('frontend.service.service-details',compact('services','lyfcycle','faqTopic'));
//     });
// });

Route::get('/about-team', function () {
    return view('frontend.about.about-team');
})->name('aboutTeam');
Route::get('/ourEvent', function () {
    return view('frontend.about.ourevent');
})->name('ourEvent');
Route::get('/ourDevelopment', function () {
    return view('frontend.about.designphase');
})->name('ourDevelopment');
Route::get('/ourPaymentProcess', function () {
    return view('frontend.about.payment');
})->name('ourPaymentProcess');
Route::get('/terms&conditions', function () {
    return view('frontend.about.terms&conditions');
})->name('terms&conditions');
Route::get('/privacy&policy', function () {
    return view('frontend.about.privacy&policy');
})->name('privacy&policy');
Route::get('/ventureTechPartner', function () {
    return view('frontend.about.ventureTechPartner');
})->name('ventureTechPartner');
Route::get('/dedicatedTeam', function () {
    return view('frontend.about.dedicatedTeam');
})->name('dedicatedTeam');


Route::fallback(function () {
    return redirect()->route('home');
});

//All testing route here
// Route::get('/success', function () {
//     return view('frontend.course.registration-success');
// });


//Role permission resource route

// Route::get('/course-registration-mail', [CourseRegistrationMailController::class, 'index']);



// Route::get('/get-faqs/{topicId}', [FAQController::class, 'getFaqs']);
