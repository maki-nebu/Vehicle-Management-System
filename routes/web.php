<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserHomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TestimonyController;
use App\Http\Controllers\BlogCategoryController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ImportExportController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\GalleryCategoryController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DirectorateController;
use App\Http\Controllers\EventCategoryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\PublicationCategoryController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\VacancyController;

Route::get('/localization/{locale}', function ($locale) {
    if (!in_array($locale, ['en', 'am', 'or'])) {
        abort(400);
    }
    App::setLocale($locale);
    session()->put("lang_code", $locale);
    return redirect()->back();
});
Route::post('pay', [UserDashboardController::class, 'initialize'])->name('pay');
Route::get('callback/{reference}', [UserDashboardController::class, 'callback'])->name('callback');
Route::get('/reload-captcha', [UserHomeController::class, 'reloadCaptcha']);
Route::post('api/fetch-states', [UserHomeController::class, 'getCategories']);


Route::group(['middleware' => 'lang'], function () {
    Auth::routes();
    Route::get('/home', function () {
        return redirect('/');
    });
    Route::get('/', [UserHomeController::class, 'index'])->name('index');
    Route::get('/events', [UserHomeController::class, 'events'])->name('front.events');
    Route::get('/events/details/{slug}', [UserHomeController::class, 'eventDetail'])->name('front.event.detail');
    Route::get('/events/category/{name}', [UserHomeController::class, 'eventCategory'])->name('event.category');
    Route::get('/events/filter', [UserHomeController::class, 'filterEvents'])->name('events.filter');
    Route::get('/events/search', [UserHomeController::class, 'searchEvents'])->name('events.search');

    Route::post('/message/contactus', [UserHomeController::class, 'contactusmessage'])->name('user.message.contactus');
    Route::get('/contactus', [UserHomeController::class, 'contact'])->name('front.contactus');
    Route::get('/aboutus', [UserHomeController::class, 'about'])->name('front.aboutus');
    Route::get('/faqs', [UserHomeController::class, 'faqs'])->name('front.faqs');
    Route::get('/disclaimer', [UserHomeController::class, 'disclaimer'])->name('front.disclaimer');
    Route::get('/privacypolicy', [UserHomeController::class, 'privacypolicy'])->name('front.privacypolicy');
    Route::get('/galleries', [UserHomeController::class, 'galleries'])->name('front.gallery');
    Route::get('/galleries/byyear/{year}', [UserHomeController::class, 'getGalleriesByYear'])->name('front.gallery.year');
    Route::get('/blogs', [UserHomeController::class, 'blogs'])->name('front.blogs');
    Route::get('/blogs/category/{name}', [UserHomeController::class, 'blogCategory'])->name('blog.category');
    Route::get('/blogs/detail/{slug}', [UserHomeController::class, 'blogDetail'])->name('single.blog.detail');
    Route::post('/blogs/detail/addcomment/{slug}', [UserHomeController::class, 'addComment'])->name('single.blog.comment');
    Route::post('/blogs/search', [UserHomeController::class, 'blogSearch'])->name('blogs.search');

    Route::get('/publications', [UserHomeController::class, 'publications'])->name('front.publications');
    Route::get('/publications/category/{name}', [UserHomeController::class, 'publicationCategory'])->name('publication.category');
    Route::get('/publications/detail/{slug}', [UserHomeController::class, 'publicationDetail'])->name('single.publication.detail');
    Route::post('/publications/search', [UserHomeController::class, 'publicationSearch'])->name('publications.search');

    Route::get('/directorates', [UserHomeController::class, 'directorates'])->name('front.directorates');
    Route::get('/directorates/{slug}', [UserHomeController::class, 'directorateDetail'])->name('front.directorate.detail');
    Route::get('/directorates/services/detail/{slug}', [UserHomeController::class, 'serviceDetail'])->name('front.service.detail');

    Route::get('/vacancies', [UserHomeController::class, 'vacancies'])->name('front.vacancies');
    Route::get('/vacancies/{slug}', [UserHomeController::class, 'vacancyDetail'])->name('front.vacancy.detail');
    Route::get('/vacancy/application/apply/{slug}', [UserHomeController::class, 'getApply'])->name('front.apply.get');
    Route::post('/vacancy/application/save{slug}', [UserHomeController::class, 'apply'])->name('front.apply');

    Route::get('/services', [UserHomeController::class, 'services'])->name('front.services');

    Route::get('/departments', [UserHomeController::class, 'departments'])->name('front.departments');
    Route::get('/departments/{slug}', [UserHomeController::class, 'departmentDetail'])->name('front.department.detail');
    
    Route::post('/subscribe/new/save', [ContactController::class, 'subscribe'])->name('contact.subscribe');
    
    Route::get('/privacy-policy', [UserHomeController::class, 'privacy'])->name('front.privacy');

    //user middleware




    Route::group(['prefix' => 'admin', 'middleware' => ['auth']], function () {
        //dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        Route::get('export/{type}', [ImportExportController::class, 'export'])->name('export');
        Route::get('importExportView', [ImportExportController::class, 'importExportView'])->name('admin.importexport');
        Route::post('import', [ImportExportController::class, 'import'])->name('import');

        // Category ALL
        Route::get('/gallerycategory', [GalleryCategoryController::class, 'index'])->name('admin.gallerycategories');
        Route::get('/gallerycategory/new', [GalleryCategoryController::class, 'create'])->name('admin.gallerycategory.create');
        Route::post('/gallerycategory/new/save', [GalleryCategoryController::class, 'store'])->name('admin.createGalleryCategory');
        Route::get('/gallerycategory/edit/{id}', [GalleryCategoryController::class, 'edit'])->name('admin.editGalleryCategory');
        Route::post('/gallerycategory/edit/{id}', [GalleryCategoryController::class, 'update'])->name('admin.updateGalleryCategory');
        Route::delete('/gallerycategory/delete/{id}', [GalleryCategoryController::class, 'delete'])->name('admin.deleteGalleryCategory');
        Route::get('/gallerycategory/trashed', [GalleryCategoryController::class, 'onlyTrashed'])->name('admin.trashedGalleryCategory');
        Route::patch('/gallerycategory/trashed/restore/{id}', [GalleryCategoryController::class, 'restore'])->name('admin.restoreGalleryCategory');
        Route::delete('/gallerycategory/trashed/delete/{id}', [GalleryCategoryController::class, 'permanent'])->name('admin.deleteGalleryCategoryPermanent');


        // blog categories
        Route::get('/blogcategories', [BlogCategoryController::class, 'index'])->name('admin.blogcategories');
        Route::get('/blogcategories/new', [BlogCategoryController::class, 'create'])->name('admin.blogcategory.create');
        Route::post('/blogcategories/new/save', [BlogCategoryController::class, 'store'])->name('admin.createBlogCategory');
        Route::get('/blogcategories/edit/{id}', [BlogCategoryController::class, 'edit'])->name('admin.editBlogCategory');
        Route::post('/blogcategories/edit/{id}', [BlogCategoryController::class, 'update'])->name('admin.updateBlogCategory');
        Route::post('/blogcategories/update/status/{id}', [BlogCategoryController::class, 'status'])->name('admin.statusBlogCategory');
        Route::delete('/blogcategories/delete/{id}', [BlogCategoryController::class, 'delete'])->name('admin.deleteBlogCategory');
        Route::get('/blogcategories/trashed', [BlogCategoryController::class, 'onlyTrashed'])->name('admin.trashedBlogCategory');
        Route::patch('/blogcategories/trashed/restore/{id}', [BlogCategoryController::class, 'restore'])->name('admin.restoreBlogCategory');
        Route::delete('/blogcategories/trashed/delete/{id}', [BlogCategoryController::class, 'permanent'])->name('admin.deleteBlogCategoryPermanent');

        // event categories
        Route::get('/eventcategories', [EventCategoryController::class, 'index'])->name('admin.eventcategories');
        Route::get('/eventcategories/new', [EventCategoryController::class, 'create'])->name('admin.eventcategory.create');
        Route::post('/eventcategories/new/save', [EventCategoryController::class, 'store'])->name('admin.createEventCategory');
        Route::get('/eventcategories/edit/{id}', [EventCategoryController::class, 'edit'])->name('admin.editEventCategory');
        Route::post('/eventcategories/edit/{id}', [EventCategoryController::class, 'update'])->name('admin.updateEventCategory');
        Route::post('/eventcategories/update/status/{id}', [EventCategoryController::class, 'status'])->name('admin.statusEventCategory');
        Route::delete('/eventcategories/delete/{id}', [EventCategoryController::class, 'delete'])->name('admin.deleteEventCategory');
        Route::get('/eventcategories/trashed', [EventCategoryController::class, 'onlyTrashed'])->name('admin.trashedEventCategory');
        Route::patch('/eventcategories/trashed/restore/{id}', [EventCategoryController::class, 'restore'])->name('admin.restoreEventCategory');
        Route::delete('/eventcategories/trashed/delete/{id}', [EventCategoryController::class, 'permanent'])->name('admin.deleteEventCategoryPermanent');

        // event categories
        Route::get('/publicationcategories', [PublicationCategoryController::class, 'index'])->name('admin.publicationcategories');
        Route::get('/publicationcategories/new', [PublicationCategoryController::class, 'create'])->name('admin.publicationcategory.create');
        Route::post('/publicationcategories/new/save', [PublicationCategoryController::class, 'store'])->name('admin.createPublicationCategory');
        Route::get('/publicationcategories/edit/{id}', [PublicationCategoryController::class, 'edit'])->name('admin.editPublicationCategory');
        Route::post('/publicationcategories/edit/{id}', [PublicationCategoryController::class, 'update'])->name('admin.updatePublicationCategory');
        Route::post('/publicationcategories/update/status/{id}', [PublicationCategoryController::class, 'status'])->name('admin.statusPublicationCategory');
        Route::delete('/publicationcategories/delete/{id}', [PublicationCategoryController::class, 'delete'])->name('admin.deletePublicationCategory');
        Route::get('/publicationcategories/trashed', [PublicationCategoryController::class, 'onlyTrashed'])->name('admin.trashedPublicationCategory');
        Route::patch('/publicationcategories/trashed/restore/{id}', [PublicationCategoryController::class, 'restore'])->name('admin.restorePublicationCategory');
        Route::delete('/publicationcategories/trashed/delete/{id}', [PublicationCategoryController::class, 'permanent'])->name('admin.deletePublicationCategoryPermanent');

        // events
        Route::get('/publications', [PublicationController::class, 'index'])->name('admin.publications');
        Route::get('/publications/new', [PublicationController::class, 'create'])->name('admin.publication.create');
        Route::post('/publications/new/save', [PublicationController::class, 'store'])->name('admin.createPublication');
        Route::get('/publications/edit/{id}', [PublicationController::class, 'edit'])->name('admin.editPublication');
        Route::post('/publications/edit/{id}', [PublicationController::class, 'update'])->name('admin.updatePublication');
        Route::delete('/publications/delete/{id}', [PublicationController::class, 'delete'])->name('admin.deletePublication');
        Route::get('/publications/trashed', [PublicationController::class, 'onlyTrashed'])->name('admin.trashedPublication');
        Route::patch('/publications/trashed/restore/{id}', [PublicationController::class, 'restore'])->name('admin.restorePublication');
        Route::delete('/publications/trashed/delete/{id}', [PublicationController::class, 'permanent'])->name('admin.deletePublicationPermanent');

        // events
        Route::get('/events', [EventController::class, 'index'])->name('admin.events');
        Route::get('/events/new', [EventController::class, 'create'])->name('admin.event.create');
        Route::post('/events/new/save', [EventController::class, 'store'])->name('admin.createEvent');
        Route::get('/events/edit/{id}', [EventController::class, 'edit'])->name('admin.editEvent');
        Route::post('/events/edit/{id}', [EventController::class, 'update'])->name('admin.updateEvent');
        Route::delete('/events/delete/{id}', [EventController::class, 'delete'])->name('admin.deleteEvent');
        Route::get('/events/trashed', [EventController::class, 'onlyTrashed'])->name('admin.trashedEvent');
        Route::patch('/events/trashed/restore/{id}', [EventController::class, 'restore'])->name('admin.restoreEvent');
        Route::delete('/events/trashed/delete/{id}', [EventController::class, 'permanent'])->name('admin.deleteEventPermanent');

        // brands
        Route::get('/sectors', [DepartmentController::class, 'index'])->name('admin.departments');
        Route::get('/sectors/new', [DepartmentController::class, 'create'])->name('admin.department.create');
        Route::post('/sectors/new/save', [DepartmentController::class, 'store'])->name('admin.createDepartment');
        Route::get('/sectors/edit/{id}', [DepartmentController::class, 'edit'])->name('admin.editDepartment');
        Route::post('/sectors/edit/{id}', [DepartmentController::class, 'update'])->name('admin.updateDepartment');
        Route::delete('/sectors/delete/{id}', [DepartmentController::class, 'delete'])->name('admin.deleteDepartment');
        Route::post('/sectors/update/status/{id}', [DepartmentController::class, 'status'])->name('admin.statusDepartmentCategory');
        Route::get('/sectors/trashed', [DepartmentController::class, 'onlyTrashed'])->name('admin.trashedDepartment');
        Route::any('/sectors/trashed/restore/{id}', [DepartmentController::class, 'restore'])->name('admin.restoreDepartment');
        Route::delete('/sectors/trashed/delete/{id}', [DepartmentController::class, 'permanent'])->name('admin.deleteDepartmentPermanent');

        // brands
        Route::get('/directorates', [DirectorateController::class, 'index'])->name('admin.directorates');
        Route::get('/directorates/new', [DirectorateController::class, 'create'])->name('admin.directorate.create');
        Route::post('/directorates/new/save', [DirectorateController::class, 'store'])->name('admin.createDirectorate');
        Route::get('/directorates/edit/{id}', [DirectorateController::class, 'edit'])->name('admin.editDirectorate');
        Route::post('/directorates/edit/{id}', [DirectorateController::class, 'update'])->name('admin.updateDirectorate');
        Route::post('/directorates/update/status/{id}', [DirectorateController::class, 'status'])->name('admin.statusDirectorateCategory');
        Route::delete('/directorates/delete/{id}', [DirectorateController::class, 'delete'])->name('admin.deleteDirectorate');
        Route::get('/directorates/trashed', [DirectorateController::class, 'onlyTrashed'])->name('admin.trashedDirectorate');
        Route::any('/directorates/trashed/restore/{id}', [DirectorateController::class, 'restore'])->name('admin.restoreDirectorate');
        Route::delete('/directorates/trashed/delete/{id}', [DirectorateController::class, 'permanent'])->name('admin.deleteDirectoratePermanent');

        // services
        Route::get('/services', [ServiceController::class, 'index'])->name('admin.services');
        Route::get('/services/new', [ServiceController::class, 'create'])->name('admin.service.create');
        Route::post('/services/new/save', [ServiceController::class, 'store'])->name('admin.createService');
        Route::get('/services/edit/{id}', [ServiceController::class, 'edit'])->name('admin.edieService');
        Route::post('/services/edit/{id}', [ServiceController::class, 'update'])->name('admin.updateService');
        Route::post('/services/update/status/{id}', [ServiceController::class, 'status'])->name('admin.statusServiceCategory');
        Route::delete('/services/delete/{id}', [ServiceController::class, 'delete'])->name('admin.deleteService');
        Route::get('/services/trashed', [ServiceController::class, 'onlyTrashed'])->name('admin.trasheeService');
        Route::any('/services/trashed/restore/{id}', [ServiceController::class, 'restore'])->name('admin.restoreService');
        Route::delete('/services/trashed/delete/{id}', [ServiceController::class, 'permanent'])->name('admin.deleteServicePermanent');


        // Services
        Route::get('/services', [ServiceController::class, 'index'])->name('admin.services');
        Route::get('/services/new', [ServiceController::class, 'create'])->name('admin.service.create');
        Route::post('/services/new/save', [ServiceController::class, 'store'])->name('admin.createService');
        Route::get('/services/edit/{id}', [ServiceController::class, 'edit'])->name('admin.editService');
        Route::post('/services/update/{id}', [ServiceController::class, 'update'])->name('admin.updateService');
        Route::delete('/services/delete/{id}', [ServiceController::class, 'delete'])->name('admin.deleteService');
        Route::get('/services/trashed', [ServiceController::class, 'onlyTrashed'])->name('admin.trashedService');
        Route::patch('/services/trashed/restore/{id}', [ServiceController::class, 'restore'])->name('admin.restoreService');
        Route::delete('/services/trashed/delete/{id}', [ServiceController::class, 'permanent'])->name('admin.deleteServicePermanent');

        // Histories
        Route::get('/histories', [HistoryController::class, 'index'])->name('admin.histories');
        Route::get('/histories/new', [HistoryController::class, 'create'])->name('admin.history.create');
        Route::post('/histories/new/save', [HistoryController::class, 'store'])->name('admin.createHistory');
        Route::get('/histories/edit/{id}', [HistoryController::class, 'edit'])->name('admin.editHistory');
        Route::post('/histories/update/{id}', [HistoryController::class, 'update'])->name('admin.updateHistory');
        Route::delete('/histories/delete/{id}', [HistoryController::class, 'delete'])->name('admin.deleteHistory');
        Route::get('/histories/trashed', [HistoryController::class, 'onlyTrashed'])->name('admin.trashedHistory');
        Route::patch('/histories/trashed/restore/{id}', [HistoryController::class, 'restore'])->name('admin.restoreHistory');
        Route::delete('/histories/trashed/delete/{id}', [HistoryController::class, 'permanent'])->name('admin.deleteHistoryPermanent');
        // roles
        Route::resource('roles', RoleController::class);


        // Galleries
        Route::get('/galleries', [GalleryController::class, 'index'])->name('admin.galleries');
        Route::get('/galleries/new', [GalleryController::class, 'create'])->name('admin.gallery.create');
        Route::post('/galleries/new/save', [GalleryController::class, 'store'])->name('admin.createGallery');
        Route::get('/galleries/edit/{id}', [GalleryController::class, 'edit'])->name('admin.editGallery');
        Route::post('/galleries/update/{id}', [GalleryController::class, 'update'])->name('admin.updateGallery');
        Route::delete('/galleries/delete/{id}', [GalleryController::class, 'delete'])->name('admin.deleteGallery');
        Route::get('/galleries/category/{id}', [GalleryController::class, 'catGallery'])->name('admin.catGallery');
        Route::get('/galleries/service/{id}', [GalleryController::class, 'serGallery'])->name('admin.serGallery');
        Route::get('/galleries/trashed', [GalleryController::class, 'onlyTrashed'])->name('admin.trashedGallery');
        Route::patch('/galleries/trashed/restore/{id}', [GalleryController::class, 'restore'])->name('admin.restoreGallery');
        Route::delete('/galleries/trashed/delete/{id}', [GalleryController::class, 'permanent'])->name('admin.deleteGalleryPermanent');

        // Testimony
        Route::get('/testimonies', [TestimonyController::class, 'index'])->name('admin.testimonies');
        Route::get('/testimonies/new', [TestimonyController::class, 'create'])->name('admin.testimony.create');
        Route::post('/testimonies/new/save', [TestimonyController::class, 'store'])->name('admin.createTestimony');
        Route::get('/testimonies/edit/{id}', [TestimonyController::class, 'edit'])->name('admin.editTestimony');
        Route::post('/testimonies/update/{id}', [TestimonyController::class, 'update'])->name('admin.updateTestimony');
        Route::delete('/testimonies/delete/{id}', [TestimonyController::class, 'delete'])->name('admin.deleteTestimony');
        Route::post('/testimonies/enable/{id}', [TestimonyController::class, 'enable'])->name('testimony.enable');
        Route::get('/testimonies/trashed', [TestimonyController::class, 'onlyTrashed'])->name('admin.trashedTestimony');
        Route::patch('/testimonies/trashed/restore/{id}', [TestimonyController::class, 'restore'])->name('admin.restoreTestimony');
        Route::delete('/testimonies/trashed/delete/{id}', [TestimonyController::class, 'permanent'])->name('admin.deleteTestimonyPermanent');


        // Slider
        Route::get('/banners', [BannerController::class, 'index'])->name('admin.banners');
        Route::get('/banner/new', [BannerController::class, 'create'])->name('admin.banner.create');
        Route::post('/banner/new/save', [BannerController::class, 'store'])->name('admin.createBanner');
        Route::get('/banner/edit/{id}', [BannerController::class, 'edit'])->name('admin.editBanner');
        Route::post('/banner/update/{id}', [BannerController::class, 'bannerupdate'])->name('admin.updateBanner');
        Route::post('/banner/update/status/{id}', [BannerController::class, 'status'])->name('admin.statusBanner');
        Route::delete('/banner/delete/{id}', [BannerController::class, 'delete'])->name('admin.deleteBanner');
        Route::get('/banner/trashed', [BannerController::class, 'onlyTrashed'])->name('admin.trashedBanner');
        Route::patch('/banner/trashed/restore/{id}', [BannerController::class, 'restore'])->name('admin.restoreBanner');
        Route::delete('/banners/trashed/delete/{id}', [BannerController::class, 'permanent'])->name('admin.deleteBannerPermanent');

        // faqs
        Route::get('/faqs', [FaqController::class, 'index'])->name('admin.faqs');
        Route::get('/faqs/new', [FaqController::class, 'create'])->name('admin.faq.create');
        Route::post('/faqs/new/save', [FaqController::class, 'store'])->name('admin.createFaq');
        Route::get('/faqs/edit/{id}', [FaqController::class, 'edit'])->name('admin.editFaq');
        Route::post('/faqs/update/{id}', [FaqController::class, 'update'])->name('admin.updateFaq');
        Route::delete('/faqs/delete/{id}', [FaqController::class, 'delete'])->name('admin.deleteFaq');
        Route::get('/faqs/trashed', [FaqController::class, 'onlyTrashed'])->name('admin.trashedFaq');
        Route::patch('/faqs/trashed/restore/{id}', [FaqController::class, 'restore'])->name('admin.restoreFaq');
        Route::delete('/faqs/trashed/delete/{id}', [FaqController::class, 'permanent'])->name('admin.deleteFaqPermanent');

        // partners
        Route::get('/partners', [PartnerController::class, 'index'])->name('admin.partners');
        Route::get('/partners/new', [PartnerController::class, 'create'])->name('admin.partner.create');
        Route::post('/partners/new/save', [PartnerController::class, 'store'])->name('admin.createPartner');
        Route::get('/partners/edit/{id}', [PartnerController::class, 'edit'])->name('admin.editPartner');
        Route::post('/partners/update/{id}', [PartnerController::class, 'update'])->name('admin.updatePartner');
        Route::delete('/partners/delete/{id}', [PartnerController::class, 'delete'])->name('admin.deletePartner');
        Route::get('/partners/trashed', [PartnerController::class, 'onlyTrashed'])->name('admin.trashedPartner');
        Route::patch('/partners/trashed/restore/{id}', [PartnerController::class, 'restore'])->name('admin.restorePartner');
        Route::delete('/partners/trashed/delete/{id}', [PartnerController::class, 'permanent'])->name('admin.deletePartnerPermanent');
        //teams
        Route::get('/teams', [TeamController::class, 'index'])->name('admin.teams');
        Route::get('/team/new', [TeamController::class, 'create'])->name('admin.team.create');
        Route::post('/team/new/save', [TeamController::class, 'store'])->name('admin.createTeam');
        Route::get('/team/edit/{id}', [TeamController::class, 'edit'])->name('admin.editTeam');
        Route::post('/team/edit/{id}', [TeamController::class, 'update'])->name('admin.updateTeam');
        Route::delete('/team/delete/{id}', [TeamController::class, 'delete'])->name('admin.deleteTeam');
        Route::get('/team/trashed', [TeamController::class, 'onlyTrashed'])->name('admin.trashedTeam');
        Route::patch('/team/trashed/restore/{id}', [TeamController::class, 'restore'])->name('admin.restoreTeam');
        Route::delete('/team/trashed/delete/{id}', [TeamController::class, 'permanent'])->name('admin.deleteTeamPermanent');

        // post
        Route::get('/blog', [BlogController::class, 'index'])->name('admin.blogs');
        Route::get('/blog/comments/{id}', [BlogController::class, 'comments'])->name('admin.blog.comments');
        Route::post('/blog/comments/{id}', [BlogController::class, 'statusComment'])->name('admin.statusComment');
        Route::get('/blog/new', [BlogController::class, 'create'])->name('admin.blog.create');
        Route::post('/blog/new/save', [BlogController::class, 'store'])->name('admin.createBlog');
        Route::get('/blog/edit/{id}', [BlogController::class, 'edit'])->name('admin.editBlog');
        Route::post('/blog/update/{id}', [BlogController::class, 'update'])->name('admin.updateBlog');
        Route::delete('/blog/delete/{id}', [BlogController::class, 'delete'])->name('admin.deleteBlog');
        Route::get('/blog/trashed', [BlogController::class, 'onlyTrashed'])->name('admin.trashedBlogs');
        Route::patch('/blog/trashed/restore/{id}', [BlogController::class, 'restore'])->name('admin.restoreBlog');
        Route::delete('/blog/trashed/delete/{id}', [BlogController::class, 'permanent'])->name('admin.deleteBlogPermanent');

        // // users
        Route::get('/clients', [UserController::class, 'clientIndex'])->name('admin.clients');
        Route::get('/clients/edit/{id}', [UserController::class, 'edit'])->name('admin.watchapp');
        Route::delete('/clients/delete/{id}', [UserController::class, 'destroy'])->name('admin.deleteClient');

        // //contacts
        Route::get('/contacts', [ContactController::class, 'index'])->name('admin.contacts');
        Route::get('/contact/show/{id}', [ContactController::class, 'show'])->name('admin.showContact');
        Route::delete('/contact/delete/{id}', [ContactController::class, 'destroy'])->name('admin.deleteContact');

        //logs
        Route::get('/logs', [LogController::class, 'index'])->name('admin.logs');
        Route::get('/logs/user/{id}', [LogController::class, 'userLog'])->name('admin.userLog');
        //reports
        Route::get('/reports', [ReportController::class, 'index'])->name('admin.reports');
        Route::get('/reports/daily', [ReportController::class, 'daily'])->name('admin.daily');
        Route::post('/reports/daily/go', [ReportController::class, 'daily'])->name('admin.daily.go');
        Route::get('/reports/weekly', [ReportController::class, 'weekly'])->name('admin.weekly');
        Route::post('/reports/weekly/go', [ReportController::class, 'weekly'])->name('admin.weekly.go');
        Route::get('/reports/monthly', [ReportController::class, 'monthly'])->name('admin.monthly');
        Route::post('/reports/monthly/go', [ReportController::class, 'monthly'])->name('admin.monthly.go');
        Route::get('/reports/between', [ReportController::class, 'betweenform'])->name('admin.between');
        Route::post('/reports/between/go', [ReportController::class, 'between'])->name('admin.between.go');

        // site settings

        Route::get('/settings', [SettingController::class, 'site'])->name('admin.settings');
        Route::get('/settings/site', [SettingController::class, 'site'])->name('admin.site.settings');
        Route::post('/settings/general/save', [SettingController::class, 'general'])->name('admin.set.settings');
        Route::post('/settings/contact/save', [SettingController::class, 'contact'])->name('admin.set.contactsettings');
        Route::post('/settings/am/save', [SettingController::class, 'setAm'])->name('admin.setam.settings');
        Route::post('/settings/en/save', [SettingController::class, 'setEn'])->name('admin.seten.settings');
        Route::post('/settings/or/save', [SettingController::class, 'setOr'])->name('admin.setor.settings');
        Route::post('/settings/visibility/save', [SettingController::class, 'homesetting'])->name('admin.visibility.settings');
        Route::post('/settings/head/save', [SettingController::class, 'setHeadMessage'])->name('admin.setmessage.settings');
        Route::get('/settings/profile', [SettingController::class, 'show'])->name('admin.profile');
        Route::post('/settings/profile', [SettingController::class, 'update'])->name('change.profile');
        Route::get('/settings/changepassword', [SettingController::class, 'password'])->name('password');
        Route::post('/settings/changepassword', [SettingController::class, 'changepassword'])->name('change.password');

        //users
        Route::get('/users', [UserController::class, 'index'])->name('admin.users');
        Route::get('/users/trashed', [UserController::class, 'index'])->name('admin.trashed');
        Route::get('/users/new', [UserController::class, 'create'])->name('admin.user.create');
        Route::post('/users/new/save', [UserController::class, 'store'])->name('admin.createUser');
        Route::get('/users/edit/{id}', [UserController::class, 'edit'])->name('admin.editUser');
        Route::post('/users/edit/{id}', [UserController::class, 'update'])->name('admin.updateUser');
        Route::post('/users/makeadmin/{id}', [UserController::class, 'admin'])->name('user.adminate');
        Route::delete('/users/delete/{id}', [UserController::class, 'destroy'])->name('admin.deleteUser');
        Route::get('/users/trashed', [UserController::class, 'onlyTrashed'])->name('admin.trashedUsers');

        //applications
        Route::get('/applications', [ApplicationController::class, 'index'])->name('admin.applications');
        Route::get('/applications/new', [ApplicationController::class, 'create'])->name('admin.application.create');
        Route::post('/applications/new/save', [ApplicationController::class, 'store'])->name('admin.createApplication');
        Route::get('/applications/edit/{id}', [ApplicationController::class, 'edit'])->name('admin.editApplication');
        Route::get('/applications/show/{id}', [ApplicationController::class, 'show'])->name('admin.showApplication');
        Route::post('/applications/edit/{id}', [ApplicationController::class, 'update'])->name('admin.updateApplication');
        Route::delete('/applications/delete/{id}', [ApplicationController::class, 'delete'])->name('admin.deleteApplication');
        Route::get('/applications/trashed', [ApplicationController::class, 'onlyTrashed'])->name('admin.trashedApplication');
        Route::patch('/applications/trashed/restore/{id}', [ApplicationController::class, 'restore'])->name('admin.restoreApplication');
        Route::delete('/applications/trashed/delete/{id}', [ApplicationController::class, 'permanent'])->name('admin.deleteApplicationPermanent');

        //vacancy
        Route::get('/vacancies', [VacancyController::class, 'index'])->name('admin.vacancies');
        Route::get('/vacancies/new', [VacancyController::class, 'create'])->name('admin.vacancy.create');
        Route::get('/vacancies/applications/{id}', [VacancyController::class, 'applications'])->name('admin.applications');
        Route::post('/vacancies/new/save', [VacancyController::class, 'store'])->name('admin.createVacancy');
        Route::get('/vacancies/edit/{id}', [VacancyController::class, 'edit'])->name('admin.editVacancy');
        Route::post('/vacancies/edit/{id}', [VacancyController::class, 'update'])->name('admin.updateVacancy');
        Route::post('/vacancies/status/{id}', [VacancyController::class, 'status'])->name('admin.statusVacancy');
        Route::delete('/vacancies/delete/{id}', [VacancyController::class, 'delete'])->name('admin.deleteVacancy');
        Route::get('/vacancies/trashed', [VacancyController::class, 'onlyTrashed'])->name('admin.trashedVacancy');
        Route::patch('/vacancies/trashed/restore/{id}', [VacancyController::class, 'restore'])->name('admin.restoreVacancy');
        Route::delete('/vacancies/trashed/delete/{id}', [VacancyController::class, 'permanent'])->name('admin.deleteVacancyPermanent');
    });
});
