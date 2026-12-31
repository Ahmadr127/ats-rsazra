<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\ApplicationPipelineController;
use App\Http\Controllers\ApplicationResumeController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Auth\PasswordChangeController;
use App\Http\Controllers\CallbackController;
use App\Http\Controllers\CandidateExportController;
use App\Http\Controllers\CandidateStatusController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\CvScreeningController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiscTestController;
use App\Http\Controllers\EmailTemplateController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\InterviewController;
use App\Http\Controllers\InterviewScheduleController;
use App\Http\Controllers\InterviewTemplateController;
use App\Http\Controllers\JobTemplateController;
use App\Http\Controllers\JobTemplateInterviewTemplateController;
use App\Http\Controllers\JobTemplateTestController;
use App\Http\Controllers\MbtiTestController;
use App\Http\Controllers\McuController;
use App\Http\Controllers\McuScheduleController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\OfferingLetterController;
use App\Http\Controllers\OfferingResponseController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuestionBankTemplateController;
use App\Http\Controllers\QuestionBankTemplateImportController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\SikoTestController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SiteSettingController;
use App\Http\Controllers\LandingHighlightController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\FaqCategoryController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\TestReviewController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\VacancyController;
use App\Http\Controllers\VacancyInterviewTemplateController;
use App\Http\Controllers\VacancyPipelineController;
use App\Http\Controllers\VacancyTestController;
use App\Http\Controllers\ValidateApplicationStepController;
use App\Http\Controllers\WorkflowTemplateController;
use App\Models\Vacancy;
use App\Support\Permissions;
use Illuminate\Support\Facades\Route;

Route::get('/', [CareerController::class, 'landing'])->name('home');

// Halaman publik statis (mengikuti tata letak career.astra.co.id).
Route::middleware('throttle:public-browse')->group(function () {
    Route::get('/lowongan-kerja', [CareerController::class, 'lowongan'])->name('lowongan-kerja.index');
    Route::get('/lowongan-kerja/{slug}', [CareerController::class, 'lowonganDetail'])->name('lowongan-kerja.show');
    Route::get('/program-kami', [CareerController::class, 'programKami'])->name('program.index');
    Route::get('/pusat-bantuan', [CareerController::class, 'pusatBantuan'])->name('bantuan.index');
});
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');
Route::get('/tes/{token}', [TestController::class, 'show'])->name('tes.show')->middleware('throttle:token-access');
Route::post('/tes/{token}', [TestController::class, 'submit'])->name('tes.submit')->middleware('throttle:public-submit');

Route::get('/tes-disc/{token}', [DiscTestController::class, 'show'])->name('tes-disc.show')->middleware('throttle:token-access');
Route::post('/tes-disc/{token}', [DiscTestController::class, 'submit'])->name('tes-disc.submit')->middleware('throttle:public-submit');

Route::get('/tes-mbti/{token}', [MbtiTestController::class, 'show'])->name('tes-mbti.show')->middleware('throttle:token-access');
Route::post('/tes-mbti/{token}', [MbtiTestController::class, 'submit'])->name('tes-mbti.submit')->middleware('throttle:public-submit');

Route::get('/tes-siko/{token}', [SikoTestController::class, 'show'])->name('tes-siko.show')->middleware('throttle:token-access');
Route::post('/tes-siko/{token}', [SikoTestController::class, 'submit'])->name('tes-siko.submit')->middleware('throttle:public-submit');

Route::middleware('throttle:public-browse')->group(function () {
    Route::get('/karier', [CareerController::class, 'index'])->name('karier.index');
    // URL ID lama (/karier/1) dialihkan permanen ke URL slug demi SEO.
    Route::get('/karier/{id}', function (int $id) {
        $vacancy = Vacancy::findOrFail($id);
        abort_unless($vacancy->slug, 404, 'Slug lowongan belum dibuat. Jalankan migrasi database.');

        return redirect()->route('karier.show', $vacancy, 301);
    })->whereNumber('id');
    Route::get('/karier/{vacancy}', [CareerController::class, 'show'])->name('karier.show');
    Route::get('/karier/{vacancy}/lamar', [ApplicationController::class, 'create'])->name('karier.lamar');
    Route::post('/karier/{vacancy}/lamar/validate', ValidateApplicationStepController::class)->name('karier.lamar.validate');
});
Route::post('/karier/{vacancy}/lamar', [ApplicationController::class, 'store'])->name('karier.lamar.store')->middleware('throttle:public-submit');
Route::get('/karier/lamaran/{token}', [ApplicationController::class, 'confirmation'])->name('karier.lamaran.konfirmasi')->middleware('throttle:token-access');
Route::get('/lamaran/{token}', [CandidateStatusController::class, 'show'])->name('karier.lamaran.status')->middleware('throttle:token-access');

Route::middleware(['signed.relative', 'throttle:signed-access'])->group(function () {
    Route::get('/penawaran/{offering}/terima', [OfferingResponseController::class, 'showAcceptForm'])->name('offering.accept');
    Route::post('/penawaran/{offering}/terima', [OfferingResponseController::class, 'accept'])->name('offering.accept.submit');
    Route::get('/penawaran/{offering}/tolak', [OfferingResponseController::class, 'showRejectForm'])->name('offering.reject');
    Route::post('/penawaran/{offering}/tolak', [OfferingResponseController::class, 'reject'])->name('offering.reject.submit');
});

Route::middleware('auth')->group(function () {
    Route::get('/ubah-password', [PasswordChangeController::class, 'show'])->name('password.change');
    Route::post('/ubah-password', [PasswordChangeController::class, 'update'])->name('password.update')->middleware('throttle:5,1');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('karyawan', EmployeeController::class)->parameters(['karyawan' => 'employee']);
    Route::resource('unit', UnitController::class)->except(['show']);

    Route::get('/akun/karyawan-cari', [AccountController::class, 'searchAvailableEmployees'])->name('akun.karyawan-cari');
    Route::get('/unit/cari', [UnitController::class, 'search'])->name('unit.cari');
    Route::get('/template-alur/cari', [WorkflowTemplateController::class, 'search'])->name('template-alur.cari');
    Route::resource('akun', AccountController::class)
        ->parameters(['akun' => 'user'])
        ->only(['index', 'create', 'store', 'edit', 'update']);
    Route::patch('/akun/{user}/toggle-aktif', [AccountController::class, 'toggleAktif'])->name('akun.toggle-aktif');

    Route::resource('template-alur', WorkflowTemplateController::class)
        ->parameters(['template-alur' => 'templateAlur'])
        ->except(['show']);

    Route::resource('template-lowongan', JobTemplateController::class)
        ->parameters(['template-lowongan' => 'templateLowongan'])
        ->except(['show']);
    Route::get('/template-lowongan/{templateLowongan}/terbitkan', [JobTemplateController::class, 'publishForm'])->name('template-lowongan.terbitkan.form');
    Route::post('/template-lowongan/{templateLowongan}/terbitkan', [JobTemplateController::class, 'publish'])->name('template-lowongan.terbitkan');
    Route::get('/template-lowongan/{templateLowongan}/tes', [JobTemplateTestController::class, 'show'])->name('template-lowongan.tes.show');
    Route::post('/template-lowongan/{templateLowongan}/tes', [JobTemplateTestController::class, 'save'])->name('template-lowongan.tes.save');
    Route::get('/template-lowongan/{templateLowongan}/template-wawancara', [JobTemplateInterviewTemplateController::class, 'show'])->name('template-lowongan.template-wawancara.show');
    Route::post('/template-lowongan/{templateLowongan}/template-wawancara', [JobTemplateInterviewTemplateController::class, 'save'])->name('template-lowongan.template-wawancara.save');

    Route::resource('lowongan', VacancyController::class)
        ->parameters(['lowongan' => 'lowongan'])
        ->except(['show', 'create', 'store']);
    Route::get('/lowongan/{lowongan}/pipeline', [VacancyPipelineController::class, 'index'])->name('lowongan.pipeline');
    Route::get('/lowongan/{lowongan}/pipeline/{application}', [VacancyPipelineController::class, 'showApplication'])->scopeBindings()->name('lowongan.pipeline.show');
    Route::get('/lowongan/{lowongan}/pipeline/{application}/export-pdf', [VacancyPipelineController::class, 'exportPdf'])->scopeBindings()->name('lowongan.pipeline.show.export-pdf');
    Route::get('/lowongan/{lowongan}/pipeline/{application}/tahap/{stage}', [VacancyPipelineController::class, 'stageDetail'])->scopeBindings()->name('lowongan.pipeline.tahap');
    Route::post('/lowongan/{lowongan}/lamaran/{application}/lanjutkan', [ApplicationResumeController::class, 'resume'])->scopeBindings()->name('lowongan.lamaran.resume');
    Route::post('/lowongan/{lowongan}/lamaran/{application}/ulang', [ApplicationResumeController::class, 'startOver'])->scopeBindings()->name('lowongan.lamaran.ulang');
    Route::post('/lowongan/{lowongan}/lamaran/{application}/lanjut', [ApplicationPipelineController::class, 'advance'])->scopeBindings()->name('lowongan.lamaran.lanjut');
    Route::post('/lowongan/{lowongan}/lamaran/{application}/gagal', [ApplicationPipelineController::class, 'fail'])->scopeBindings()->name('lowongan.lamaran.gagal');
    Route::post('/lowongan/{lowongan}/lamaran/{application}/tes-disc/kirim', [ApplicationPipelineController::class, 'sendDiscLink'])->scopeBindings()->name('lowongan.lamaran.tes-disc.kirim');
    Route::post('/lowongan/{lowongan}/lamaran/{application}/tes-mbti/kirim', [ApplicationPipelineController::class, 'sendMbtiLink'])->scopeBindings()->name('lowongan.lamaran.tes-mbti.kirim');
    Route::post('/lowongan/{lowongan}/lamaran/{application}/tes-siko/kirim', [ApplicationPipelineController::class, 'sendSikoLink'])->scopeBindings()->name('lowongan.lamaran.siko-test.kirim');

    Route::post('/lowongan/{lowongan}/skrining/{application}/keputusan', [CvScreeningController::class, 'decide'])->scopeBindings()->name('lowongan.skrining.keputusan');

    Route::get('/lowongan/{lowongan}/panggil-kembali', [CallbackController::class, 'index'])->name('callback.index');
    Route::post('/lowongan/{lowongan}/panggil-kembali', [CallbackController::class, 'invite'])->name('callback.invite');

    Route::get('/pengaturan/template-email', [EmailTemplateController::class, 'index'])->name('template-email.index');
    Route::get('/pengaturan/template-email/{templateEmail}/edit', [EmailTemplateController::class, 'edit'])->name('template-email.edit');
    Route::put('/pengaturan/template-email/{templateEmail}', [EmailTemplateController::class, 'update'])->name('template-email.update');

    Route::get('/pengaturan/hak-akses', [RolePermissionController::class, 'index'])
        ->middleware('permission:'.Permissions::RBAC_MANAGE)
        ->name('pengaturan.hak-akses.index');
    Route::put('/pengaturan/hak-akses', [RolePermissionController::class, 'update'])
        ->middleware('permission:'.Permissions::RBAC_MANAGE)
        ->name('pengaturan.hak-akses.update');

    Route::get('/pengaturan/peran', [RoleController::class, 'index'])
        ->middleware('permission:'.Permissions::ROLE_VIEW)
        ->name('pengaturan.peran.index');
    Route::get('/pengaturan/peran/tambah', [RoleController::class, 'create'])
        ->middleware('permission:'.Permissions::ROLE_CREATE)
        ->name('pengaturan.peran.create');
    Route::post('/pengaturan/peran', [RoleController::class, 'store'])
        ->middleware('permission:'.Permissions::ROLE_CREATE)
        ->name('pengaturan.peran.store');
    Route::get('/pengaturan/peran/{peran}/edit', [RoleController::class, 'edit'])
        ->middleware('permission:'.Permissions::ROLE_UPDATE)
        ->name('pengaturan.peran.edit');
    Route::put('/pengaturan/peran/{peran}', [RoleController::class, 'update'])
        ->middleware('permission:'.Permissions::ROLE_UPDATE)
        ->name('pengaturan.peran.update');
    Route::delete('/pengaturan/peran/{peran}', [RoleController::class, 'destroy'])
        ->middleware('permission:'.Permissions::ROLE_DELETE)
        ->name('pengaturan.peran.destroy');
    Route::get('/pengaturan/tampilan', [SiteSettingController::class, 'edit'])
        ->middleware('permission:'.Permissions::MENU_TAMPILAN)
        ->name('pengaturan-tampilan.edit');
    Route::put('/pengaturan/tampilan', [SiteSettingController::class, 'update'])
        ->middleware('permission:'.Permissions::MENU_TAMPILAN)
        ->name('pengaturan-tampilan.update');

    Route::resource('/pengaturan/mengapa-azra', LandingHighlightController::class)
        ->parameters(['mengapa-azra' => 'landingHighlight'])
        ->names('landing-highlight')
        ->except(['show']);

    Route::resource('/pengaturan/program', ProgramController::class)
        ->parameters(['program' => 'programAdmin'])
        ->names('program-admin')
        ->except(['show']);

    Route::resource('/pengaturan/kategori-faq', FaqCategoryController::class)
        ->parameters(['kategori-faq' => 'faqCategory'])
        ->names('faq-category')
        ->except(['show']);

    Route::resource('/pengaturan/faq', FaqController::class)
        ->parameters(['faq' => 'faq'])
        ->names('faq')
        ->except(['show']);

    Route::get('/pengaturan/audit-log', [AuditLogController::class, 'index'])
        ->middleware('permission:'.Permissions::AUDIT_LOG_VIEW)
        ->name('audit-log.index');
    Route::get('/pengaturan/audit-log/{auditLog}', [AuditLogController::class, 'show'])
        ->middleware('permission:'.Permissions::AUDIT_LOG_VIEW)
        ->name('audit-log.show');

    Route::get('/laporan', [ReportController::class, 'index'])
        ->middleware('permission:'.Permissions::REPORT_VIEW)
        ->name('laporan.index');
    Route::post('/laporan/export/excel', [ReportController::class, 'exportExcel'])
        ->middleware('permission:'.Permissions::REPORT_VIEW)
        ->name('laporan.export.excel');
    Route::post('/laporan/export/pdf', [ReportController::class, 'exportPdf'])
        ->middleware('permission:'.Permissions::REPORT_VIEW)
        ->name('laporan.export.pdf');

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');

    Route::get('/template-bank-soal/import/template', [QuestionBankTemplateImportController::class, 'template'])
        ->name('template-bank-soal.import.template');
    Route::post('/template-bank-soal/import/parse', [QuestionBankTemplateImportController::class, 'parse'])
        ->name('template-bank-soal.import.parse');

    Route::resource('template-bank-soal', QuestionBankTemplateController::class)
        ->parameters(['template-bank-soal' => 'templateBankSoal'])
        ->except(['show']);

    Route::resource('template-wawancara', InterviewTemplateController::class)
        ->parameters(['template-wawancara' => 'templateWawancara'])
        ->except(['show']);

    Route::get('/lowongan/{lowongan}/tes', [VacancyTestController::class, 'show'])->name('lowongan.tes.show');
    Route::post('/lowongan/{lowongan}/tes', [VacancyTestController::class, 'save'])->name('lowongan.tes.save');

    Route::post('/lowongan/{lowongan}/tes/ulasan/jawaban/{answer}/skor', [TestReviewController::class, 'scoreManual'])->name('lowongan.tes.ulasan.skor');
    Route::post('/lowongan/{lowongan}/tes/ulasan/{submission}/keputusan', [TestReviewController::class, 'decide'])->name('lowongan.tes.ulasan.keputusan');

    Route::get('/lowongan/{lowongan}/template-wawancara', [VacancyInterviewTemplateController::class, 'show'])->name('lowongan.template-wawancara.show');
    Route::post('/lowongan/{lowongan}/template-wawancara', [VacancyInterviewTemplateController::class, 'save'])->name('lowongan.template-wawancara.save');

    Route::post('/lowongan/{lowongan}/wawancara/{application}/keputusan', [InterviewController::class, 'decide'])->scopeBindings()->name('lowongan.wawancara.keputusan');
    Route::put('/lowongan/{lowongan}/wawancara/{application}/tahap/{stage}/keputusan', [InterviewController::class, 'update'])->scopeBindings()->name('lowongan.wawancara.keputusan.update');
    Route::post('/lowongan/{lowongan}/wawancara/{application}/jadwal', [InterviewScheduleController::class, 'store'])->scopeBindings()->name('lowongan.wawancara.jadwal');
    Route::put('/lowongan/{lowongan}/wawancara/{application}/jadwal', [InterviewScheduleController::class, 'update'])->scopeBindings()->name('lowongan.wawancara.jadwal.update');
    Route::post('/lowongan/{lowongan}/wawancara/{application}/jadwal/kirim-ulang', [InterviewScheduleController::class, 'resendEmail'])->scopeBindings()->name('lowongan.wawancara.jadwal.kirim-ulang');

    Route::post('/lowongan/{lowongan}/surat-penawaran/{application}/kirim', [OfferingLetterController::class, 'send'])->scopeBindings()->name('lowongan.surat-penawaran.kirim');

    Route::post('/lowongan/{lowongan}/mcu/{application}/jadwal', [McuScheduleController::class, 'store'])->scopeBindings()->name('lowongan.mcu.jadwal');
    Route::post('/lowongan/{lowongan}/mcu/{application}/keputusan', [McuController::class, 'store'])->scopeBindings()->name('lowongan.mcu.keputusan');

    Route::post('/lowongan/{lowongan}/onboarding/{application}/undangan', [OnboardingController::class, 'sendInvitation'])->scopeBindings()->name('lowongan.onboarding.undangan');
    Route::post('/lowongan/{lowongan}/onboarding/{application}/selesai', [OnboardingController::class, 'complete'])->scopeBindings()->name('lowongan.onboarding.selesai');

    Route::get('/lowongan/{lowongan}/export', [CandidateExportController::class, 'list'])->name('lowongan.export.list');
    Route::get('/lowongan/{lowongan}/kandidat/{application}/pdf', [CandidateExportController::class, 'profile'])->scopeBindings()->name('lowongan.kandidat.pdf');
});
