<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubmissionController;
use App\Models\Assignment;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public & Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', function () {
    if (class_exists(AuthController::class) && method_exists(AuthController::class, 'showRegisterForm')) {
        return app(AuthController::class)->showRegisterForm();
    }

    return redirect()->route('login')->with('info', 'Halaman pendaftaran belum tersedia.');
})->name('register');

Route::post('/register', function () {
    if (class_exists(AuthController::class) && method_exists(AuthController::class, 'register')) {
        return app(AuthController::class)->register(request());
    }

    return redirect()->route('login');
})->name('register.post');

Route::get('/courses', [MataKuliahController::class, 'index'])->name('courses.index');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Detail Mata Kuliah (mendukung method controller jika ada, atau fallback model Course)
    Route::get('/courses/{course}', function ($courseId) {
        if (class_exists(MataKuliahController::class)) {
            foreach (['show', 'detail'] as $method) {
                if (method_exists(MataKuliahController::class, $method)) {
                    return app(MataKuliahController::class)->{$method}($courseId);
                }
            }
        }

        $query = Course::query();
        $relations = [];

        if (method_exists(Course::class, 'dosen')) {
            $relations[] = 'dosen';
        }
        if (method_exists(Course::class, 'materials')) {
            $relations[] = 'materials';
        }
        if (method_exists(Course::class, 'assignments')) {
            $relations[] = Auth::check() && method_exists(Auth::user(), 'isMahasiswa') && Auth::user()->isMahasiswa()
                ? ['assignments.submissions' => fn ($q) => $q->where('user_id', Auth::id())]
                : 'assignments.submissions';
        }
        if (method_exists(Course::class, 'approvedStudents')) {
            $relations[] = 'approvedStudents';
        }
        if (method_exists(Course::class, 'pendingStudents')) {
            $relations[] = 'pendingStudents';
        }

        if (!empty($relations)) {
            $query->with($relations);
        }

        $course = $query->findOrFail($courseId);
        $enrollmentStatus = null;

        if (Auth::check() && method_exists(Auth::user(), 'isMahasiswa') && Auth::user()->isMahasiswa()) {
            $pivotRow = null;
            if (method_exists($course, 'students')) {
                $pivotRow = $course->students()->where('users.id', Auth::id())->first()?->pivot;
            }
            $enrollmentStatus = $pivotRow->status ?? 'approved';
        }

        return view('courses.show', compact('course', 'enrollmentStatus'));
    })->name('courses.show');

    // Profile Routes
    Route::get('/profile', function () {
        if (class_exists(ProfileController::class) && method_exists(ProfileController::class, 'edit')) {
            return app(ProfileController::class)->edit(request());
        }

        return redirect()->route('dashboard')->with('info', 'Halaman profil belum tersedia.');
    })->name('profile.edit');

    Route::patch('/profile', function () {
        if (class_exists(ProfileController::class) && method_exists(ProfileController::class, 'update')) {
            return app(ProfileController::class)->update(request());
        }

        return redirect()->route('dashboard');
    })->name('profile.update');

    // Dosen Routes
    Route::middleware(['role:dosen'])->group(function () {
        Route::get('/assignments/{assignment}/submissions', function ($assignmentId) {
            if (class_exists(SubmissionController::class)) {
                foreach (['index', 'show', 'submissions'] as $method) {
                    if (method_exists(SubmissionController::class, $method)) {
                        return app(SubmissionController::class)->{$method}($assignmentId);
                    }
                }
            }

            $assignmentQuery = Assignment::query();
            $relations = [];
            if (method_exists(Assignment::class, 'course')) {
                $relations[] = 'course';
            }
            if (method_exists(Assignment::class, 'submissions')) {
                $relations[] = method_exists(\App\Models\Submission::class, 'user')
                    ? 'submissions.user'
                    : 'submissions';
            }
            if (!empty($relations)) {
                $assignmentQuery->with($relations);
            }

            $assignment = $assignmentQuery->findOrFail($assignmentId);
            $course = $assignment->course ?? null;
            $submissions = $assignment->submissions ?? collect();

            return view('assignments.submissions', compact('assignment', 'course', 'submissions'));
        })->name('assignments.submissions');

        Route::post('/submissions/{submission}/grade', [SubmissionController::class, 'grade'])
            ->name('submissions.grade');

        Route::get('/assignments/{assignment}/submissions/export-csv', [SubmissionController::class, 'exportCsv'])
            ->name('assignments.submissions.exportCsv');
    });

    // Mahasiswa Routes
    Route::middleware(['role:mahasiswa'])->group(function () {
        Route::get('/mahasiswa/courses', [MataKuliahController::class, 'index'])
            ->name('mahasiswa.courses.index');
    });
});