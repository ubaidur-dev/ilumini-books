<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AssignPermissionController;
use App\Http\Controllers\Admin\DashboardInsightController;
use App\Http\Controllers\Admin\CmsPageController;
use App\Http\Controllers\Admin\DataManagementController;
use App\Http\Controllers\Admin\ListableSectionController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Front\AccountController;
use App\Http\Controllers\ExportLogController;
use App\Http\Controllers\Front\FrontController;
use App\Http\Controllers\Front\ServicesDemoController;
use Illuminate\Support\Facades\Route;


Route::prefix('/')->name('front.')->group(function () {
    Route::get('/', [FrontController::class, 'index'])->name('index');
    Route::get('/how-it-works', [FrontController::class, 'howItWorks'])->name('how-it-works');
    Route::get('/detail', [FrontController::class, 'detail'])->name('detail');
    Route::get('/contact', [FrontController::class, 'contact'])->name('contact');
    Route::get('/about', [FrontController::class, 'about'])->name('about');
    Route::get('/pricing', [FrontController::class, 'pricing'])->name('pricing');
    Route::get('/vendors', [FrontController::class, 'vendors'])->name('vendors');

    
    Route::get('/our-books', [FrontController::class, 'ourBooks'])->name('our-books');
    Route::get('/personalize', [FrontController::class, 'personalize'])->name('personalize');
    Route::get('/my-characters', [FrontController::class, 'myCharacters'])->name('my-characters');
    Route::get('/shipping', [FrontController::class, 'shipping'])->name('shipping');
    Route::get('/returns', [FrontController::class, 'returns'])->name('returns');
    Route::get('/privacy', [FrontController::class, 'privacy'])->name('privacy');
    Route::get('/terms', [FrontController::class, 'terms'])->name('terms');
    Route::get('/my-orders', [FrontController::class, 'myOrders'])->middleware('throttle:20,1')->name('my-orders');
    
    
    
    
    
    
});











Route::prefix('services')->group(function () {
    Route::get('/', [ServicesDemoController::class, 'index'])->name('services-demo.index');
    Route::get('/subscribe/success', [ServicesDemoController::class, 'success'])->name('services-demo.success');
    Route::get('/{service}', [ServicesDemoController::class, 'show'])->name('services.show');
    Route::get('/{service}/packages/{package}/checkout', [ServicesDemoController::class, 'checkout'])->name('services.checkout');
});

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']);



Route::prefix('account')->name('account.')->group(function () {
    Route::get('/me', [AccountController::class, 'me'])->name('me');
    Route::middleware('auth:web')->group(function () {
        Route::post('/profile', [AccountController::class, 'updateProfile'])->name('profile');
        Route::post('/password', [AccountController::class, 'updatePassword'])->name('password');
        Route::delete('/', [AccountController::class, 'destroy'])->name('destroy');
    });
});

Route::prefix('admin')->name('admin.')->group(function () {

    
    Route::get('/login', [AdminController::class, 'loginView'])->name('loginView');
    Route::post('/login', [AdminController::class, 'login'])->name('login');
    Route::get('/logout', [AdminController::class, 'adminLogout'])->name('logout');

    
    Route::middleware(['auth:web', 'IsDeveloper'])->group(function () {
        Route::get('assign-permissions', [AssignPermissionController::class, 'index'])->name('assign-permissions.index');
        Route::get('assign-permissions/{role}/edit', [AssignPermissionController::class, 'edit'])->name('assign-permissions.edit');
        Route::put('assign-permissions/{role}', [AssignPermissionController::class, 'update'])->name('assign-permissions.update');
    });

    
    Route::middleware(['auth:web'])->group(function () {

        
        Route::prefix('permissions')->name('permissions.')->group(function () {
            Route::get('/', [PermissionController::class, 'index'])->name('index')->middleware('can:view_permission');
            Route::get('/create', [PermissionController::class, 'create'])->name('create')->middleware('can:create_permission');
            Route::post('/', [PermissionController::class, 'store'])->name('store')->middleware('can:create_permission');
            Route::get('/{id}/edit', [PermissionController::class, 'edit'])->name('edit')->middleware('can:update_permission');
            Route::put('/{id}', [PermissionController::class, 'update'])->name('update')->middleware('can:update_permission');
            Route::delete('/{id}', [PermissionController::class, 'destroy'])->name('destroy')->middleware('can:delete_permission');
        });

        
        Route::prefix('roles')->name('roles.')->group(function () {
            Route::get('/', [RoleController::class, 'index'])->name('index')->middleware('can:view_role');
            Route::get('/create', [RoleController::class, 'create'])->name('create')->middleware('can:create_role');
            Route::post('/', [RoleController::class, 'store'])->name('store')->middleware('can:create_role');
            Route::get('/{role}/edit', [RoleController::class, 'edit'])->name('edit')->middleware('can:update_role');
            Route::put('/{role}', [RoleController::class, 'update'])->name('update')->middleware('can:update_role');
            Route::delete('/{role}', [RoleController::class, 'destroy'])->name('destroy')->middleware('can:delete_role');
        });

        
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index')->middleware('can:view_user');
            Route::get('/create', [UserController::class, 'create'])->name('create')->middleware('can:create_user');
            Route::post('/', [UserController::class, 'store'])->name('store')->middleware('can:create_user');
            Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit')->middleware('can:update_user');
            Route::put('/{user}', [UserController::class, 'update'])->name('update')->middleware('can:update_user');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy')->middleware('can:delete_user');
        });
    });

    
    Route::middleware(['auth:web', 'IsAdmin'])->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard')->middleware('can:view_dashboard');
        Route::get('/calendar', [AdminController::class, 'calendar'])->name('calendar')->middleware('can:view_calendar');

        
        Route::prefix('dashboard/insights')->name('dashboard.insights.')->middleware('can:view_dashboard')->group(function () {
            Route::get('status',   [DashboardInsightController::class, 'status'])->name('status');
            Route::post('generate',[DashboardInsightController::class, 'generate'])->name('generate');
            Route::post('refresh', [DashboardInsightController::class, 'refresh'])->name('refresh');
        });

        
        Route::prefix('cms-builder')->name('cms-builder.')->group(function () {

            
            Route::get('pages', [PageController::class, 'index'])->name('pages.index')->middleware('can:view_page');
            Route::get('pages/create', [PageController::class, 'create'])->name('pages.create')->middleware('can:create_page');
            Route::post('pages', [PageController::class, 'store'])->name('pages.store')->middleware('can:create_page');
            Route::get('pages/{page}/edit', [PageController::class, 'edit'])->name('pages.edit')->middleware('can:update_page');
            Route::put('pages/{page}', [PageController::class, 'update'])->name('pages.update')->middleware('can:update_page');
            Route::delete('pages/{page}', [PageController::class, 'destroy'])->name('pages.destroy')->middleware('can:delete_page');

            
            Route::get('cms-pages/{page}/view', [CmsPageController::class, 'show'])->name('page.view')->middleware('can:view_cmspage');
            Route::put('cms-pages/{page}/update-data', [CmsPageController::class, 'updatePageData'])->name('pages.update-data')->middleware('can:update_cmspage');

            
            Route::get('/{page}/listable-sections', [ListableSectionController::class, 'index'])->name('pages.listable-sections.index')->middleware('can:view_listablesection');
            Route::get('/{page}/sections/{section}/items/create', [ListableSectionController::class, 'createItem'])->name('pages.sections.items.create')->middleware('can:create_listablesection');
            Route::post('/{page}/sections/{section}/items', [ListableSectionController::class, 'storeItem'])->name('pages.sections.items.store')->middleware('can:create_listablesection');
            Route::get('/{page}/sections/{section}/items/{item}/edit', [ListableSectionController::class, 'editItem'])->name('pages.sections.items.edit')->middleware('can:update_listablesection');
            Route::put('/{page}/sections/{section}/items/{item}', [ListableSectionController::class, 'updateItem'])->name('pages.sections.items.update')->middleware('can:update_listablesection');
            Route::delete('/{page}/sections/{section}/items/{item}', [ListableSectionController::class, 'destroyItem'])->name('pages.sections.items.destroy')->middleware('can:delete_listablesection');

            
            Route::get('/cms-pages/{page}/sections', [PageController::class, 'getPageSections'])->name('pages.sections.fetch');
            Route::get('/cms-sections/{section}/fields', [PageController::class, 'getSectionFields'])->name('sections.fields.fetch');
        });

        
        Route::prefix('modules-data')->name('modules-data.')->group(function () {
            Route::post('modules', [ListableSectionController::class, 'importData'])->name('import.data')->middleware('can:import_data');
            Route::post('modules/{sectionId}/process-import', [ListableSectionController::class, 'processImport'])->name('process-import')->middleware('can:import_data');
            Route::delete('modules/{page}/sections/{section}/items/bulk-delete', [ListableSectionController::class, 'bulkDelete'])->name('bulk-delete')->middleware('can:bulk_delete_data');
        });

        Route::resource('data-management', DataManagementController::class)->except(['show']);

        
        Route::prefix('export/logs')->name('export.logs.')->group(function () {
            Route::get('/', [ExportLogController::class, 'index'])->name('index')->middleware('can:view_exportlog');
            Route::get('selective/create', [ExportLogController::class, 'createSelectiveExport'])->name('selective.create')->middleware('can:create_exportlog');
            Route::post('selective', [ExportLogController::class, 'storeSelectiveExport'])->name('selective.store')->middleware(['can:create_exportlog', 'throttle:10,1']);
            Route::get('{log}', [ExportLogController::class, 'download'])->name('download')->middleware('can:view_exportlog');
            Route::post('{log}/re-export', [ExportLogController::class, 'reExport'])->name('re-export')->middleware(['can:create_exportlog', 'throttle:10,1']);
            Route::get('{log}/status', [ExportLogController::class, 'status'])->name('status')->middleware('can:view_exportlog');
            Route::delete('{log}', [ExportLogController::class, 'destroy'])->name('destroy')->middleware('can:delete_exportlog');

            Route::get('import/create', [ExportLogController::class, 'createImport'])->name('import.create')->middleware('can:create_importlog');
            Route::post('import', [ExportLogController::class, 'storeImport'])->name('import.store')->middleware(['can:create_importlog', 'throttle:10,1']);
            Route::get('import/{importLog}/preview', [ExportLogController::class, 'preview'])->name('import.preview')->middleware('can:create_importlog');
            Route::post('import/{importLog}/confirm', [ExportLogController::class, 'confirmImport'])->name('import.confirm')->middleware(['can:create_importlog', 'throttle:5,1']);
            Route::get('import/{importLog}/status', [ExportLogController::class, 'importStatus'])->name('import.status')->middleware('can:create_importlog');
            Route::get('import/{importLog}/details', [ExportLogController::class, 'detailImport'])->name('import.detail')->middleware('can:view_importlog');
            Route::get('import/logs', [ExportLogController::class, 'importLogsIndex'])->name('import.index')->middleware('can:view_importlog');
            Route::post('import-logs/{importLog}/retry', [ExportLogController::class, 'retryImport'])->name('import.retry')->middleware(['can:create_importlog', 'throttle:5,1']);
        });

        
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index')->middleware('can:view_setting');
        Route::post('settings', [SettingController::class, 'store'])->name('settings.store')->middleware('can:update_setting');
        Route::post('settings/regenerate-recommendations', [SettingController::class, 'regenerateRecommendations'])->name('settings.regenerate-recommendations')->middleware('can:update_featuresetting');
        
        

        
        

        
        
        

        Route::get('profile-settings', [AdminController::class, 'profileSettings'])->name('settings.profile')->middleware('can:view_profilesetting');
        Route::put('profile-settings', [AdminController::class, 'profileSettingsUpdate'])->name('settings.profile.update')->middleware('can:update_profilesetting');
        Route::delete('profile-settings/avatar', [AdminController::class, 'profileAvatarDelete'])->name('settings.profile.avatar.delete')->middleware('can:update_profilesetting');

        
        Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index')->middleware('can:view_activitylog');
    });
});
