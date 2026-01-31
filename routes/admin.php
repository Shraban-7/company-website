<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\Career\JobApplicationController;
use App\Http\Controllers\Dashboard\Career\JobInformationController;
use App\Http\Controllers\Dashboard\Common\DevCycleController;
use App\Http\Controllers\Dashboard\Service\ServiceIndustryController;
use App\Http\Controllers\Dashboard\Service\ServiceInformationController;
use App\Http\Controllers\Dashboard\Service\ServiceController;
use App\Http\Controllers\Dashboard\BlogController;
//use App\Http\Controllers\Dashboard\Blog\BlogController;
use App\Http\Controllers\Dashboard\Service\ServiceBudgetController;
use App\Http\Controllers\Dashboard\Service\SubServiceController;
use App\Http\Controllers\Dashboard\Course\CourseController;
use App\Http\Controllers\Dashboard\Course\CourseCategoryController;
use App\Http\Controllers\Dashboard\Course\CourseTypeController;
use App\Http\Controllers\Dashboard\Course\CourseVenueController;
use App\Http\Controllers\Dashboard\Course\CourseInstructorController;
use App\Http\Controllers\Dashboard\Course\CourseTransactionController;
use App\Http\Controllers\Dashboard\Common\PartnerController;
use App\Http\Controllers\Dashboard\Common\TechnologyController;
use App\Http\Controllers\Dashboard\Common\FAQController;
use App\Http\Controllers\Dashboard\Common\JourneyController;
use App\Http\Controllers\Dashboard\Common\ReviewController;
use App\Http\Controllers\Dashboard\HomeController;
use App\Http\Controllers\Dashboard\SettingController;
use App\Http\Controllers\Dashboard\ProductInformationController;
use App\Http\Controllers\Dashboard\ProductPackageController;
use App\Http\Controllers\Dashboard\Product\ProductCategoryController;
use App\Http\Controllers\Dashboard\About\AboutOurDevelopmentProcessController;
use App\Http\Controllers\Dashboard\About\AboutOurEventController;
use App\Http\Controllers\Dashboard\About\CreateTeamDescriptionController;
use App\Http\Controllers\Dashboard\RoleController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\AdminDashboardController;
use App\Http\Controllers\Dashboard\BlogCategoryController;
use App\Http\Controllers\Dashboard\ClientController;
use App\Http\Controllers\Dashboard\ProductFeatureController;
use App\Http\Controllers\Dashboard\ProductKeyFeatureController;
use App\Http\Controllers\Dashboard\ProductModuleController;
use App\Http\Controllers\Dashboard\ProductObjectiveController;
use App\Http\Controllers\Dashboard\ProjectRequestController;
use App\Http\Controllers\Dashboard\TeamController;

Route::middleware(['auth', 'role:Admin'])->prefix('admin')->as('admin.')->group(function () {

    Route::prefix('settings')->as('settings.')->group(function () {
        Route::match(['get', 'post'], 'website', [SettingController::class, 'website'])->name('website');
        Route::match(['get', 'post', 'put'], 'address', [SettingController::class, 'address'])->name('address');

        Route::prefix('faq')->as('faq.')->group(function () {
            Route::get('/', [FAQController::class, 'index'])->name('index');
            Route::post('/', [FAQController::class, 'store'])->name('store');
            Route::match(['get', 'post', 'put', 'delete'], '/topic', [FAQController::class, 'topic'])->name('topic');
        });
    });

    Route::prefix('blogs')->as('blogs.')->group(function () {
        
        Route::get('/', [BlogController::class, 'index'])->name('index');
        Route::post('/', [BlogController::class, 'store'])->name('store');
        Route::get('/create', [BlogController::class, 'create'])->name('create');

        Route::prefix('categories')->as('categories.')->group(function(){
            Route::get('/', [BlogCategoryController::class, 'index'])->name('index');
            Route::post('/', [BlogCategoryController::class, 'store'])->name('store');
            Route::put('{category}', [BlogCategoryController::class, 'update'])->name('update');
            Route::delete('{category}', [BlogCategoryController::class, 'delete'])->name('delete');
        });
        
        Route::get('/{blog}/edit', [BlogController::class, 'edit'])->name('edit');
        Route::put('/{blog}/update', [BlogController::class, 'update'])->name('update');
        Route::get('/{blog}/show', [BlogController::class, 'show'])->name('show');
        Route::delete('/{blog}/delete', [BlogController::class, 'delete'])->name('delete');
        Route::get('{blog}/visibility', [BlogController::class, 'updatVisibility'])->name('visibility');
    });
});

Route::middleware(['auth', 'role:Admin'])->prefix('dashboard')->group(function () {

    Route::prefix('jobs')->as('jobs.')->group(function () {
        Route::resource('application', JobApplicationController::class);
        Route::resource('information', JobInformationController::class);
        Route::get('information/inactive/{id}', [JobInformationController::class, 'JobInformationInactive'])->name('information.inactive');
        Route::get('information/active/{id}', [JobInformationController::class, 'JobInformationActive'])->name('information.active');
    });

    Route::prefix('services')->as('services.')->group(function () {

        Route::get('/', [ServiceController::class, 'index'])->name('main');
        Route::get('/create', [ServiceController::class, 'create'])->name('create');
        Route::post('/store', [ServiceController::class, 'store'])->name('store');
        Route::get('/{services}/edit', [ServiceController::class, 'edit'])->name('edit');
        Route::post('/{services}/update', [ServiceController::class, 'update'])->name('update');
        Route::get('/{services}/delete', [ServiceController::class, 'delete'])->name('delete');

        Route::prefix('sub-services')->as('sub-services.')->group(function () {
            Route::get('/', [SubServiceController::class, 'index'])->name('index');
            Route::post('/', [SubServiceController::class, 'store'])->name('store');
            Route::put('{service}/update', [SubServiceController::class, 'update'])->name('update');
            Route::delete('{service}/delete', [SubServiceController::class, 'delete'])->name('delete');
        });

        Route::prefix('informations')->as('informations.')->group(function () {

            Route::get('/', [ServiceInformationController::class, 'index'])->name('index');
            Route::get('/create', [ServiceInformationController::class, 'create'])->name('create');
            Route::post('/store', [ServiceInformationController::class, 'store'])->name('store');
            Route::get('/{informations}/edit', [ServiceInformationController::class, 'edit'])->name('edit');
            Route::post('/{informations}/update', [ServiceInformationController::class, 'update'])->name('update');
            Route::get('/{informations}/delete', [ServiceInformationController::class, 'delete'])->name('delete');
        });

        Route::resource('/industry', ServiceIndustryController::class);
        Route::resource('/budget', ServiceBudgetController::class);
    });

    Route::prefix('about')->as('about.')->group(function () {

        Route::prefix('clients')->as('clients.')->group(function () {
            Route::get('/', [ClientController::class, 'index'])->name('index');
            Route::post('/', [ClientController::class, 'store'])->name('store');
            Route::put('{client}', [ClientController::class, 'update'])->name('update');
            Route::delete('{client}', [ClientController::class, 'delete'])->name('delete');
        });
    });   

    // Route::resource('product',  ProductController::class);

    Route::prefix('products')->as('products.')->group(function () {

        Route::prefix('categories')->as('categories.')->group(function () {
            Route::get('/', [ProductCategoryController::class, 'index'])->name('main');
            Route::post('/store', [ProductCategoryController::class, 'store'])->name('store');
            Route::post('{category}/update', [ProductCategoryController::class, 'update'])->name('update');
            Route::get('{category}/delete', [ProductCategoryController::class, 'delete'])->name('delete');
        });

        Route::prefix('objectives')->as('objectives.')->group(function () {
            Route::post('/', [ProductObjectiveController::class, 'store'])->name('store');
            Route::post('{objective}/update', [ProductObjectiveController::class, 'update'])->name('update');
            Route::get('{objective}/delete', [ProductObjectiveController::class, 'delete'])->name('delete');
        });

        Route::prefix('modules')->as('modules.')->group(function(){
            Route::post('/', [ProductModuleController::class, 'store'])->name('store');
            Route::post('{module}/update', [ProductModuleController::class, 'update'])->name('update');
            Route::get('{module}/delete', [ProductModuleController::class, 'delete'])->name('delete');
        });

        Route::prefix('key-features')->as('keyFeatures.')->group(function(){
            Route::post('/', [ProductKeyFeatureController::class, 'store'])->name('store');
            Route::post('{feature}/update', [ProductKeyFeatureController::class, 'update'])->name('update');
            Route::get('{feature}/delete', [ProductKeyFeatureController::class, 'delete'])->name('delete');
        });

        Route::prefix('features')->as('features.')->group(function(){
            Route::post('/', [ProductFeatureController::class, 'store'])->name('store');
            Route::post('{feature}/update', [ProductFeatureController::class, 'update'])->name('update');
            Route::get('{feature}/delete', [ProductFeatureController::class, 'delete'])->name('delete');
        });

        Route::prefix('informations')->as('informations.')->group(function () {
            Route::post('/store', [ProductInformationController::class, 'store'])->name('store');
            Route::post('/update', [ProductInformationController::class, 'update'])->name('update');
        });

        Route::prefix('packages')->as('packages.')->group(function () {
            Route::post('/store', [ProductPackageController::class, 'store'])->name('store');
            Route::post('{package}/update', [ProductPackageController::class, 'update'])->name('update');
            Route::get('{package}/delete/', [ProductPackageController::class, 'delete'])->name('delete');
        });

        Route::get('/', [ProductController::class, 'index'])->name('main');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/store', [ProductController::class, 'store'])->name('store');
        Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::post('/{product}/update', [ProductController::class, 'update'])->name('update');
        Route::get('/{product}/delete', [ProductController::class, 'delete'])->name('delete');
    });

    Route::prefix('project-requests')->as('project-requests.')->group(function () {
        Route::get('/', [ProjectRequestController::class, 'index'])->name('index');
        Route::get('/settings', [ProjectRequestController::class, 'settings'])->name('settings');

        Route::prefix('budget-range')->as('budgetRange.')->group(function () {
            Route::post('/store', [ProjectRequestController::class, 'storeBudgetRange'])->name('store');
            Route::post('/update', [ProjectRequestController::class, 'updateBudgetRange'])->name('update');
            Route::get('/{id}/delete', [ProjectRequestController::class, 'deleteBudgetRange'])->name('delete');
        });

        Route::prefix('project-type')->as('projectType.')->group(function () {
            Route::post('/store', [ProjectRequestController::class, 'storeProjectType'])->name('store');
            Route::post('/update', [ProjectRequestController::class, 'updateProjectType'])->name('update');
            Route::get('/{id}/delete', [ProjectRequestController::class, 'deleteProjectType'])->name('delete');
        });
    });
});

Route::group(['middleware' => ['auth', 'role:Admin'], 'prefix' => 'dashboard'], function () {
    Route::resource('/course', CourseController::class);
    Route::get('/course/inactive/{id}', [CourseController::class, 'CourseInactive'])->name('course.inactive');
    Route::get('/course/active/{id}', [CourseController::class, 'CourseActive'])->name('course.active');

    Route::get('/course-category', [CourseCategoryController::class, 'index'])->name('course-category.index');
    Route::post('/course-category/storeOrUpdate', [CourseCategoryController::class, 'storeOrUpdate'])->name('course-category.storeOrUpdate');
    Route::delete('/course-category/delete/{id}', [CourseCategoryController::class, 'delete'])->name('course-category.delete');

    Route::get('/course-type', [CourseTypeController::class, 'index'])->name('course-type.index');
    Route::post('/course-type/storeOrUpdate', [CourseTypeController::class, 'storeOrUpdate'])->name('course-type.storeOrUpdate');
    Route::delete('/delete/{id}', [CourseTypeController::class, 'delete'])->name('course-type.delete');

    Route::resource('/course-venue', CourseVenueController::class);
    Route::resource('/course-instructor', CourseInstructorController::class);

    Route::resource('/course-transaction', CourseTransactionController::class);
    Route::get('/course-transaction-status', [CourseTransactionController::class, 'courseTransactionStatusIndex'])->name('registration-transaction.index');
    Route::patch('/course-transaction-status/{id}', [CourseTransactionController::class, 'courseTransactionStatusUpdate'])->name('registration-transaction.update');
    Route::delete('/course-transaction-status/{$id}', [CourseTransactionController::class, 'courseTransactionStatusDelete'])->name('registration-transaction.delete');
});


// Route::group(['middleware' => ['auth', 'role:Admin'], 'prefix' => 'dashboard/service'], function () {
//     Route::resource('/service-information', ServiceInformationController::class);
//     Route::resource('/service-industry', ServiceIndustryController::class);
//     Route::resource('/service-main', ServiceController::class);
//     Route::resource('/sub-service', SubServiceController::class);
//     Route::resource('/service-budget', ServiceBudgetController::class);
// });



Route::group(['middleware' => ['auth', 'role:Admin'], 'prefix' => 'dashboard/common'], function () {
    Route::resource('/technology', TechnologyController::class);
    Route::delete('/technology-image/{imageId}', [TechnologyController::class, 'destroyImage'])->name('technology.destroyImage');
    Route::resource('/dev-cycle', DevCycleController::class);
    Route::resource('/journey', JourneyController::class);
    Route::resource('/review', ReviewController::class);
});

Route::group(['middleware' => ['auth', 'role:Admin'], 'prefix' => 'dashboard/home'], function () {
    Route::resource('/information', HomeController::class);
    Route::resource('/partner', PartnerController::class);
});





Route::group(['middleware' => 'auth', 'prefix' => 'dashboard'], function () {
    Route::get('/', [AdminDashboardController::class, 'adminDashboard'])->name('admin.dashboard');

    Route::get('/course/all/course-registration', [AdminDashboardController::class, 'courseRegistrationView'])->name('admin.course-registration');
    Route::get('/course/approaved/course-registration', [AdminDashboardController::class, 'courseRegistrationApproavedView'])->name('admin.course-registration-approaved');
});

Route::group(['middleware' => ['auth', 'role:Admin'], 'prefix' => 'dashboard'], function () {
    // Route::resource('/project-budget', BudgetController::class);
    // Route::resource('/project-type', TypeController::class);


    //product
    // Route::resource('products', ProductController::class);
    //category
    // Route::resource('product-category', ProductCategoryController::class);
    // Route::post('/product-category/storeOrUpdate', [ProductCategoryController::class, 'storeOrUpdate'])->name('product-category.storeOrUpdate');

    //package
    // Route::resource('packages', PackageController::class);
    // Route::resource('package-features', PackageFeatureController::class);
});

//About
Route::group(['middleware' => ['auth', 'role:Admin'], 'prefix' => 'dashboard'], function () {

    Route::prefix('teams')->as('teams.')->group(function () {
        Route::get('/', [TeamController::class, 'index'])->name('index');
        Route::post('/store', [TeamController::class, 'store'])->name('store');
        Route::post('/category/store', [TeamController::class, 'storeCategory'])->name('category.store');
        Route::post('/category/update', [TeamController::class, 'updateCategory'])->name('category.update');
        Route::post('/category/{category}/update', [TeamController::class, 'updateCategory'])->name('category.update');
        Route::delete('/category/{category}/delete', [TeamController::class, 'deleteCategory'])->name('category.delete');
        Route::post('/{team}/update', [TeamController::class, 'update'])->name('update');
        Route::delete('/{team}/delete', [TeamController::class, 'delete'])->name('delete');
    });

    Route::resource('create_team_description', CreateTeamDescriptionController::class);
    Route::get('/createTeamDescription-images/{id}', [CreateTeamDescriptionController::class, 'images'])->name('createTeamDescription.images');
    Route::get('/createTeamDescription-images/remove-image/{id}', [CreateTeamDescriptionController::class, 'removeImage'])->name('createTeamDescription.removeimages');
    Route::post('/createTeamDescription-images/add-image/{id}', [CreateTeamDescriptionController::class, 'addImage'])->name('createTeamDescription.addimages');

    Route::resource('aboutourEvent', AboutOurEventController::class);
    Route::get('/ourEvent-images/remove-image/{id}', [AboutOurEventController::class, 'removeImage'])->name('aboutourEvent.removeimages');
    Route::post('/ourEvent-images/add-image/{id}', [AboutOurEventController::class, 'addImage'])->name('aboutourEvent.addimages');

    Route::resource('ourDevelopmentProcess', AboutOurDevelopmentProcessController::class);
});
//Routes only access by admin
Route::group(['middleware' => ['auth', 'role:Admin'], 'prefix' => 'dashboard'], function () {
    Route::resource('roles', RoleController::class);
    Route::resource('user', UserController::class);
});
