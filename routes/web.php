<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController as AdminAuth;
use App\Http\Controllers\Centre\AuthController as CentreAuth;
use App\Http\Controllers\Student\AuthController as StudentAuth;
use App\Http\Controllers\Student\StudentPanelController;
use App\Http\Controllers\Centre\StudentController as CentreStudentController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\AdminCentreController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\TestController as AdminTestController;
use App\Http\Controllers\Admin\ExpanceController;
use App\Http\Controllers\Admin\StudentFeeReportController;
use App\Http\Controllers\Admin\QuesCategoryController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\StaffAttendanceController;
use App\Http\Controllers\Centre\CourseController as CentreCourseController;
use App\Http\Controllers\Admin\TestController as CentreTestController;
use App\Http\Controllers\Centre\ActiveCourseController;
use App\Http\Controllers\Centre\BatchController;
use App\Http\Controllers\Centre\CourseFeeController;
use App\Http\Controllers\Centre\IdCardController;
use App\Http\Controllers\Centre\InstalmentController;
use App\Http\Controllers\Centre\AttendanceController;
use App\Http\Controllers\Admin\WalletController as AdminWalletController;
use App\Http\Controllers\Centre\WalletController as CentreWalletController;
use App\Http\Controllers\Centre\EmployeeController as CentreEmployeeController;
use App\Http\Controllers\Centre\MessageController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Centre\CertificateRequestController;
use App\Http\Controllers\Centre\DashboardController;
use App\Http\Controllers\Centre\NoticeController;
use App\Http\Controllers\Centre\PdfNoteController;
use App\Http\Controllers\Centre\VideoContentController;
use App\Http\Controllers\Centre\SeatingPlanController;
use App\Http\Controllers\Admin\PdfNoteController as AdminPdfNoteController;
use App\Http\Controllers\Admin\VideoContentController as AdminVideoContentController;
use App\Http\Controllers\Admin\CategoryMakerController as AdminCategoryMakerController;



Route::get('/', function () {
    return view('frontend.index');
});
// Admin
Route::prefix('admin')->group(function () {
    Route::get('login', [AdminAuth::class, 'showLogin'])->name('admin.login');
    Route::post('login', [AdminAuth::class, 'login'])->name('admin.login.submit');

    Route::middleware('auth:admin')->group(function () {
        Route::get('dashboard', [AdminAuth::class, 'dashboard'])->name('admin.dashboard');
        Route::get('logout', [AdminAuth::class, 'logout'])->name('admin.logout');

        //Students
        Route::get('students-list', [AdminStudentController::class, 'students'])->name('admin.students');
        Route::get('/students-form', [AdminStudentController::class, 'StudentForm'])->name('admin.students.form');
        Route::post('/students-form-submit', [AdminStudentController::class, 'storeStudent'])->name('admin.students.store');
        Route::get('/export-students', [AdminStudentController::class, 'exportStudents'])->name('admin.students.export');
        Route::get('/students/delete/{id}', [AdminStudentController::class, 'deleteStudent'])->name('admin.students.delete');
        Route::get('/inactive-students', [AdminStudentController::class, 'inactiveStudents'])->name('admin.students.inactive');
        Route::get('/students/delete/{id}', [AdminStudentController::class, 'delete'])->name('admin.students.delete');
        Route::post('/students/status', [AdminStudentController::class, 'changeStatus'])->name('admin.students.status');
        Route::get('passed-students', [AdminStudentController::class, 'passedStudent'])->name('admin.passed.students');

        Route::get('/students/details/{id}', [AdminStudentController::class, 'showStudentDetails'])->name('admin.students.details');
        Route::get('/students/{student}/admit-cards', [AdminStudentController::class, 'admitCards'])->name('admin.students.admit-cards');
        Route::post('/students/{student}/admit-cards', [AdminStudentController::class, 'storeAdmitCard'])->name('admin.students.admit-cards.store');
        Route::get('/students/{student}/admit-cards/{admitCard}/print', [AdminStudentController::class, 'printAdmitCard'])->name('admin.students.admit-cards.print');
        Route::post('/students/admit-cards/bulk', [AdminStudentController::class, 'bulkAdmitCards'])->name('admin.students.admit-cards.bulk');

        // Certificate requests and editing
        Route::get('/certificate-requests', [AdminStudentController::class, 'certificateRequests'])->name('admin.certificate.requests');
        Route::get('/marksheet-requests', [AdminStudentController::class, 'marksheetRequests'])->name('admin.marksheet.requests');
        Route::get('/students/edit/{id}', [AdminStudentController::class, 'editStudent'])->name('admin.students.edit');
        Route::post('/students/update/{id}', [AdminStudentController::class, 'updateStudent'])->name('admin.students.update');

        //centres
        Route::get('centres-list', [AdminCentreController::class, 'centres'])->name('admin.centres');
        Route::get('centre/{id}/students', [AdminStudentController::class, 'centreStudents'])->name('admin.centre.students');
        Route::get('/center-certificate/{id}', [AdminCentreController::class, 'index'])->name('admin.center.certificate');

        Route::get('/student-fee-report/{centerId}', [StudentFeeReportController::class, 'index'])->name('admin.student.fee.report');


        Route::get('transaction-list', [TransactionController::class, 'transactions'])->name('admin.transactions');
        Route::get('centre-login/{id}', [AdminCentreController::class, 'loginAsCentre'])->name('admin.centre.login');
        Route::get('job-applications', [AdminCentreController::class, 'jobApplications'])->name('admin.job.applications');
        Route::get('enquiry-data', [AdminCentreController::class, 'enquiryData'])->name('admin.enquiry.data');

        //course
        Route::get('course-list', [AdminCourseController::class, 'courses'])->name('admin.course');
        Route::post('courses/store', [AdminCourseController::class, 'storeCourse'])->name('admin.courses.store');
        Route::post('courses/update/{id}', [AdminCourseController::class, 'updateCourse'])->name('admin.courses.update');
        Route::get('courses/edit/{id}', [AdminCourseController::class, 'editCourse'])->name('admin.courses.edit');
        Route::get('course/{id}/delete', [AdminCourseController::class, 'deleteCourse'])->name('admin.course.delete');

        //test
        Route::get('test-list', [AdminTestController::class, 'index'])->name('admin.tests');
        Route::post('test/store', [AdminTestController::class, 'store'])->name('admin.tests.store');
        Route::get('test/{id}/delete', [AdminTestController::class, 'destroy'])->name('admin.tests.delete');
        Route::get('test/{id}', [AdminTestController::class, 'show'])->name('admin.tests.show');

        Route::get('/question-category', [QuesCategoryController::class, 'index'])->name('admin.question.category');
        Route::post('/question-category/store', [QuesCategoryController::class, 'store'])->name('admin.question.category.store');
        Route::post('/question-category/update/{id}', [QuesCategoryController::class, 'update'])->name('admin.question.category.update');
        Route::get('/question-category/delete/{id}', [QuesCategoryController::class, 'destroy'])->name('admin.question.category.delete');

        Route::get('/questions', [QuestionController::class, 'index'])->name('admin.questions.index');
        Route::post('/questions/store', [QuestionController::class, 'store'])->name('admin.questions.store');
        Route::delete('/questions/{id}', [QuestionController::class, 'destroy'])->name('admin.questions.delete');
        Route::get('/import-question', [QuestionController::class, 'importForm'])->name('admin.questions.import.form');
        Route::post('/import-question', [QuestionController::class, 'import'])->name('admin.questions.import');

        Route::get('/employee', [EmployeeController::class, 'index'])->name('admin.employee.index');
        Route::post('/employee/store', [EmployeeController::class, 'store'])->name('admin.employee.store');
        Route::get('/employee/edit/{id}', [EmployeeController::class, 'edit'])->name('admin.employee.edit');
        Route::delete('/employee/delete/{id}', [EmployeeController::class, 'destroy'])->name('admin.employee.delete');
        Route::get('/employee/idcard/{id}', [EmployeeController::class, 'idCard'])->name('admin.employee.idcard');
        Route::get('/employee/salary/{id}', [EmployeeController::class, 'salary'])->name('admin.employee.salary');
        Route::get('/employee/report/{id}', [EmployeeController::class, 'report'])->name('admin.employee.report');
        Route::get('/employee/report/delete/{id}', [EmployeeController::class, 'destroy'])->name('admin.staff.report.delete');
        Route::get('/staff-attendance', [StaffAttendanceController::class, 'create'])->name('admin.staff.attendance');
        Route::post('/staff-attendance', [StaffAttendanceController::class, 'store'])->name('admin.staff.attendance.store');

        // Messages
        Route::get('/create-message', [AdminMessageController::class, 'create'])->name('admin.message.create');
        Route::post('/create-message', [AdminMessageController::class, 'store'])->name('admin.message.store');
        Route::get('/message-student', [AdminMessageController::class, 'sentMessages'])->name('admin.message.student');
        Route::get('/message-detail/{id}', [AdminMessageController::class, 'show'])->name('admin.message.detail');
        Route::delete('/message-student/{id}', [AdminMessageController::class, 'destroy'])->name('admin.message.delete');

        // PDF Notes
        Route::get('/pdf-notes', [AdminPdfNoteController::class, 'index'])->name('admin.pdf-notes.index');
        Route::post('/pdf-notes', [AdminPdfNoteController::class, 'store'])->name('admin.pdf-notes.store');
        Route::post('/pdf-notes/update/{id}', [AdminPdfNoteController::class, 'update'])->name('admin.pdf-notes.update');
        Route::delete('/pdf-notes/{id}', [AdminPdfNoteController::class, 'destroy'])->name('admin.pdf-notes.delete');

        // Video Content
        Route::get('/video-content', [AdminVideoContentController::class, 'index'])->name('admin.video.index');
        Route::post('/video-content', [AdminVideoContentController::class, 'store'])->name('admin.video.store');
        Route::post('/video-content/update/{id}', [AdminVideoContentController::class, 'update'])->name('admin.video.update');
        Route::delete('/video-content/{id}', [AdminVideoContentController::class, 'destroy'])->name('admin.video.delete');

        // Category Maker
        Route::get('/category-maker', [AdminCategoryMakerController::class, 'index'])->name('admin.category-maker.index');
        Route::post('/category-maker', [AdminCategoryMakerController::class, 'store'])->name('admin.category-maker.store');
        Route::post('/category-maker/update/{id}', [AdminCategoryMakerController::class, 'update'])->name('admin.category-maker.update');
        Route::delete('/category-maker/{id}', [AdminCategoryMakerController::class, 'destroy'])->name('admin.category-maker.delete');

        //wallet
        Route::get('/pending-transactions', [AdminWalletController::class, 'pendingTransactions'])->name('wallet.pending');
        Route::post('/update-transaction-status', [AdminWalletController::class, 'updateStatus'])->name('wallet.updateStatus');
        Route::get('/accepted-transactions', [AdminWalletController::class, 'acceptedTransactions'])->name('wallet.accepted');
        Route::get('/rejected-transactions', [AdminWalletController::class, 'rejectedTransactions'])->name('wallet.rejected');
        Route::get('/history-transactions', [AdminWalletController::class, 'walletHistory'])->name('wallet.history');


        Route::get('expance', [ExpanceController::class, 'index'])->name('admin.expance');
        Route::post('expance/store', [ExpanceController::class, 'store'])->name('admin.expance.store');
        Route::get('expance/{id}/delete', [ExpanceController::class, 'destroy'])->name('admin.expance.delete');
        Route::get('expance/{id}/edit', [ExpanceController::class, 'edit'])->name('admin.expance.edit');
        Route::post('expance/{id}/update', [ExpanceController::class, 'update'])->name('admin.expance.update');


    });
});

//Centre
Route::prefix('centre')->group(function () {
    Route::get('login', [CentreAuth::class, 'showLogin'])->name('centre.login');
    Route::post('login', [CentreAuth::class, 'login'])->name('centre.login.submit');

    Route::middleware('auth:centre')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('centre.dashboard');
        Route::get('logout', [CentreAuth::class, 'logout'])->name('centre.logout');


        //Students
        Route::get('students-list', [CentreStudentController::class, 'students'])->name('centre.students');
        Route::get('/students-form', [CentreStudentController::class, 'StudentForm'])->name('centre.students.form');
        Route::get('/students-form/{id}', [CentreStudentController::class, 'StudentFormedit'])->name('centre.students.edit');
        Route::put('/students/{stu_id}', [CentreStudentController::class, 'update'])->name('centre.students.update');
        Route::post('/students-form-submit', [CentreStudentController::class, 'storeStudent'])->name('centre.students.store');
        Route::get('/manual-semester/{stu_id}', [CentreStudentController::class, 'manualSemester'])->name('centre.manual.semester');
        Route::get('/export-students', [CentreStudentController::class, 'exportStudents'])->name('centre.students.export');
        Route::get('/students/delete/{id}', [CentreStudentController::class, 'deleteStudent'])->name('centre.students.delete');
        Route::get('/inactive-students', [CentreStudentController::class, 'inactiveStudents'])->name('centre.students.inactive');
        Route::post('/students/status', [CentreStudentController::class, 'changeStatus'])->name('centre.students.status');
        Route::get('passed-students', [CentreStudentController::class, 'passedStudent'])->name('centre.passed.students');
        Route::get('/view-result/{stu_id}', [CentreStudentController::class, 'viewResult'])->name('centre.view.result');
        Route::get('/students/{student}/admit-cards', [CentreStudentController::class, 'admitCards'])->name('centre.students.admit-cards');
        Route::post('/students/{student}/admit-cards', [CentreStudentController::class, 'storeAdmitCard'])->name('centre.students.admit-cards.store');
        Route::get('/students/{student}/admit-cards/{admitCard}/print', [CentreStudentController::class, 'printAdmitCard'])->name('centre.students.admit-cards.print');
        Route::get('/students/details/{id}', [CentreStudentController::class, 'showStudentDetails'])->name('centre.students.details');
        Route::get('/students/{student}/certificate-request', [CentreStudentController::class, 'certificateRequestForm'])->name('centre.students.certificate-request');
        Route::post('/students/{student}/certificate-request', [CentreStudentController::class, 'storeCertificateRequest'])->name('centre.students.certificate-request.store');
        Route::get('/marksheet/{id}/{sem}/{rid}', [CentreStudentController::class, 'marksheet'])->name('centre.marksheet');
        Route::get('/certificate/approve/{id}', [CentreStudentController::class, 'printCertificate'])->name('centre.certificate.approve');
        //Course
        Route::get('active-course-list', [ActiveCourseController::class, 'index'])->name('centre.active.courses');
        Route::get('course/{id}/delete', [ActiveCourseController::class, 'destroy'])->name('centre.active.course.delete');
        Route::get('/course-fee', [CourseFeeController::class, 'index'])->name('centre.course.fee');
        Route::post('/course-fee/store', [CourseFeeController::class, 'store'])->name('centre.course.fee.store');
        Route::get('/edit-center-course/{id}', [CourseFeeController::class, 'edit'])->name('center.course.edit');
        Route::post('/update-center-course/{id}', [CourseFeeController::class, 'update'])->name('center.course.update');

        //Batches 
        Route::get('Batches-list', [BatchController::class, 'index'])->name('centre.batches');
        Route::post('/batch/store', [BatchController::class, 'store'])->name('centre.batch.store');
        Route::get('/batch/delete/{id}', [BatchController::class, 'destroy'])->name('centre.batch.delete');
        Route::get('/batch/{id}/students', [BatchController::class, 'batchStudents'])->name('centre.batch.students');
        Route::get('/manual-result', [CentreStudentController::class, 'manualResult'])->name('centre.manual.result');
        Route::post('/manual-result-store', [CentreStudentController::class, 'storeManualResult'])->name('centre.manual.result.store');
        Route::get('/manual-result-edit/{id}', [CentreStudentController::class, 'editManualResult'])->name('centre.manual.result.edit');
        Route::get('/manual-result-delete/{id}', [CentreStudentController::class, 'deleteManualResult'])->name('centre.manual.result.delete');

        //test
        Route::get('test-list', [CentreTestController::class, 'index'])->name('centre.tests');
        Route::post('test/store', [CentreTestController::class, 'store'])->name('centre.tests.store');
        Route::get('test/{id}/delete', [CentreTestController::class, 'destroy'])->name('centre.tests.delete');
        Route::get('test/{id}', [CentreTestController::class, 'show'])->name('centre.tests.show');

        //id card
        Route::get('/id-card', [IdCardController::class, 'index'])->name('centre.idcard.index');
        Route::post('/id-card/search', [IdCardController::class, 'index'])->name('centre.idcard.search');
        Route::match(['get', 'post'], '/id-card/generate', [IdCardController::class, 'generate'])->name('centre.idcard.generate');

        //instalments
        Route::get('/instalments', [InstalmentController::class, 'index'])->name('centre.instalments');
        Route::get('/instalments/create/{id}', [InstalmentController::class, 'create'])->name('centre.instalment.add');
        Route::get('/instalment/{id}', [InstalmentController::class, 'show'])->name('centre.instalment.show');
        Route::post('/instalment/store/{id}', [InstalmentController::class, 'store'])->name('centre.instalment.store');
        Route::put('/instalment/update/{id}', [InstalmentController::class, 'update'])->name('centre.instalment.update');
        Route::delete('/instalment/delete/{id}', [InstalmentController::class, 'destroy'])->name('centre.instalment.delete');
        Route::post('/instalment/pay/{id}', [InstalmentController::class, 'pay'])->name('centre.instalment.pay');
        Route::get('/due-list', [InstalmentController::class, 'dueList'])->name('centre.due.list');

        //Attendance
        Route::get('/attendance', [AttendanceController::class, 'create'])->name('centre.attendance.create');
        Route::post('/attendance/store', [AttendanceController::class, 'store'])->name('centre.attendance.store');
        Route::get('/attendance-report', [AttendanceController::class, 'report'])->name('centre.attendance.report');

        //Staff Zone
        Route::get('/employees', [CentreEmployeeController::class, 'index'])->name('centre.employee.index');
        Route::post('/employees/store', [CentreEmployeeController::class, 'store'])->name('centre.employee.store');
        Route::get('/employees/delete/{id}', [CentreEmployeeController::class, 'destroy'])->name('centre.employee.delete');

        //wallet
        Route::get('/wallet', [CentreWalletController::class, 'index'])->name('wallet.index');
        Route::post('/wallet/store', [CentreWalletController::class, 'store'])->name('centre.wallet.store');
        Route::delete('/wallet/delete/{id}', [CentreWalletController::class, 'destroy'])->name('centre.wallet.delete');
        Route::get('wallet-history', [CentreWalletController::class, 'history'])->name('centre.wallet.history');

        //message
        Route::get('/create-message', [MessageController::class, 'create'])->name('centre.message.create');
        Route::post('/create-message', [MessageController::class, 'store'])->name('centre.message.store');
        Route::get('/messages', [MessageController::class, 'index'])->name('centre.messages');
        Route::get('/sent-messages', [MessageController::class, 'sentMessages'])->name('centre.sent.messages');
        Route::get('/message-detail/{id}', [MessageController::class, 'show'])->name('centre.message.detail');
        Route::delete('/sent-messages/{id}', [MessageController::class, 'deleteSentMessage'])->name('centre.sent.messages.delete');

        Route::get('/marksheet-request', [CertificateRequestController::class, 'index'])->name('centre.marksheet.request');
        Route::get('/certificate-request', [CertificateRequestController::class, 'certificateRequest'])->name('centre.certificate.request');

        Route::get('/notices', [NoticeController::class, 'notices'])->name('centre.notices');
        Route::get('/notice/{id}', [NoticeController::class, 'noticeDetail'])->name('centre.notice.show');

        //pdf notes
        Route::get('/pdf-notes/{course_id?}', [PdfNoteController::class, 'index'])->name('centre.pdf-notes.index');
        Route::get('/category2/{course_id?}', [PdfNoteController::class, 'index'])->name('centre.pdf-notes.category2');
        Route::post('/pdf-notes/store', [PdfNoteController::class, 'store'])->name('centre.pdf-notes.store');
        Route::put('/pdf-notes/update/{id}', [PdfNoteController::class, 'update'])->name('centre.pdf-notes.update');
        Route::get('/pdf-notes/delete/{id}', [PdfNoteController::class, 'destroy'])->name('centre.pdf-notes.delete');
        Route::post('/pdf-notes/assign-students', [PdfNoteController::class, 'assignStudents'])->name('centre.pdf-notes.assign-students');

        //video content
        Route::get('/video-content', [VideoContentController::class, 'index'])->name('centre.video.index');
        Route::post('/video-content', [VideoContentController::class, 'store'])->name('centre.video.store');
        Route::put('/video-content/update/{id}', [VideoContentController::class, 'update'])->name('centre.video.update');
        Route::delete('/video-content/{id}', [VideoContentController::class, 'destroy'])->name('centre.video.delete');
        Route::post('/video-content/assign-students', [VideoContentController::class, 'assignStudents'])->name('centre.video.assign-students');

        //seating plan
        Route::get('/seating-plan', [SeatingPlanController::class, 'index'])->name('centre.seating-plan.index');
        Route::post('/seating-plan', [SeatingPlanController::class, 'store'])->name('centre.seating-plan.store');
        Route::put('/seating-plan/update/{id}', [SeatingPlanController::class, 'update'])->name('centre.seating-plan.update');
        Route::delete('/seating-plan/{id}', [SeatingPlanController::class, 'destroy'])->name('centre.seating-plan.delete');
    });
});

// Student
Route::prefix('student')->group(function () {
    Route::get('login', [StudentAuth::class, 'showLogin'])->name('student.login');
    Route::post('login', [StudentAuth::class, 'login'])->name('student.login.submit');

    Route::middleware('auth:student')->group(function () {
        Route::get('dashboard', [StudentAuth::class, 'dashboard'])->name('student.dashboard');
        Route::get('logout', [StudentAuth::class, 'logout'])->name('student.logout');

        Route::get("/student-panel", function () {
            return view('student.master');
        });

        Route::get("/profile", [StudentPanelController::class, 'profile']);
        Route::get("/fees", [StudentPanelController::class, 'fees']);
        Route::get("/answer", [StudentPanelController::class, 'answer']);
        Route::get("/atten-report", [StudentPanelController::class, 'attenReport']);
        Route::get("/admitcard", [StudentPanelController::class, 'admitcard']);
        Route::get("/notice", [StudentPanelController::class, 'notice']);
        Route::get("/notice/{id}", [StudentPanelController::class, 'noticeDetail']);
        Route::get("/onlinepracticetest", [StudentPanelController::class, 'onlinePracticeTest']);
        Route::get("/onlinetest", [StudentPanelController::class, 'onlineTest']);
        Route::get("/student-pdf-notes", [StudentPanelController::class, 'notes']);
        Route::get("/student-video-content", [StudentPanelController::class, 'videoContent']);
    });
});
