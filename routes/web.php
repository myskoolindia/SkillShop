<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Frontend\AboutPageController;
use App\Http\Controllers\Frontend\BecomeInstructorController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckOutController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\CourseEnquiryController;
use App\Http\Controllers\Frontend\PhoneOtpController;
use App\Http\Controllers\Frontend\CourseContentController;
use App\Http\Controllers\Frontend\CoursePageController;
use App\Http\Controllers\Frontend\HomePageController;
use App\Http\Controllers\Frontend\InstructorAnnouncementController;
use App\Http\Controllers\Frontend\InstructorCourseController;
use App\Http\Controllers\Frontend\InstructorDashboardController;
use App\Http\Controllers\Frontend\InstructorLessonQnaController;
use App\Http\Controllers\Frontend\InstructorLiveCredentialController;
use App\Http\Controllers\Frontend\InstructorPayoutController;
use App\Http\Controllers\Frontend\InstructorProfileSettingController;
use App\Http\Controllers\Frontend\LearningController;
use App\Http\Controllers\Frontend\PaymentController;
use App\Http\Controllers\Frontend\QnaController;
use App\Http\Controllers\Frontend\StudentDashboardController;
use App\Http\Controllers\Frontend\StudentOrderController;
use App\Http\Controllers\Frontend\StudentProfileSettingController;
use App\Http\Controllers\Frontend\StudentReviewController;
use App\Http\Controllers\Frontend\TinymceImageUploadController;
use App\Http\Controllers\Global\CloudStorageController;
use App\Http\Controllers\Frontend\SchoolCourseController;
use App\Http\Controllers\Frontend\SchoolDashboardController;
use App\Http\Controllers\Frontend\SchoolOrderController;
use App\Http\Controllers\Frontend\SchoolProfileSettingController;
use App\Http\Controllers\Frontend\SchoolStudentController;
use App\Http\Controllers\Frontend\SchoolTeacherController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'maintenance.mode'], function () {

    /**
     * ============================================================================
     * Global Routes
     * ============================================================================
     */

    Route::get('set-language', [DashboardController::class, 'setLanguage'])->name('set-language');

    Route::get('/no-courses-purchased', function () {
        return view('frontend.pages.no-courses-purchased', [
            'user' => Auth::user(),
        ]);
    })->name('no-courses-purchased');

    Route::get('dashboard', function () {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $user = Auth::user();
        if (in_array($user->role, ['school', 'teacher', 'student'], true) && !$user->hasPurchasedCourses()) {
            return view('frontend.pages.no-courses-purchased', ['user' => $user]);
        }
        return match ($user->role) {
            'vendor'     => redirect(url('/club-shop/dashboard')),
            'school'     => redirect()->route('school.dashboard'),
            'teacher'    => redirect()->route('roboquest.launch'),
            'student'    => redirect()->route('roboquest.launch'),
            'instructor' => redirect()->route('instructor.dashboard'),
            'admin'      => redirect()->route('admin.dashboard'),
            default      => redirect()->route('roboquest.launch'),
        };
    })->middleware('auth')->name('dashboard');
    Route::get('/roboquest/sign-in', [\App\Http\Controllers\Frontend\RoboquestController::class,'signIn'])->name('roboquest.signin');
    Route::post('/roboquest/sign-in', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class,'store'])->middleware('throttle:120,1')->name('roboquest.signin.store');
    Route::get('/roboquest/open', [\App\Http\Controllers\Frontend\RoboquestController::class,'launch'])->name('roboquest.launch');
    Route::get('/roboquest/shop-open', [\App\Http\Controllers\Frontend\RoboquestShopController::class,'open'])->middleware('throttle:60,1')->name('roboquest.shop.open');
    Route::middleware(['auth','verified'])->group(function () {
        Route::get('/school/roboquest', [\App\Http\Controllers\Frontend\RoboquestController::class,'settings'])->name('roboquest.settings');
        Route::post('/school/roboquest', [\App\Http\Controllers\Frontend\RoboquestController::class,'save'])->name('roboquest.settings.save');
    });
    Route::get('set-currency', [HomePageController::class, 'setCurrency'])->name('set-currency');

    Route::get('/', function () {
        return view('frontend.home-four.index');
    })->name('home');

    Route::get('/skill2school', function () {
        return view('frontend.home-four.pages.skill2school');
    })->name('skill2school');

    Route::get('/labs', function () {
        return view('frontend.home-four.pages.labs');
    })->name('labs');

    Route::get('/basic-plan', function () {
        return view('frontend.home-four.pages.basic-plan');
    })->name('basic-plan');

    Route::get('/advance-plan', function () {
        return view('frontend.home-four.pages.advance-plan');
    })->name('advance-plan');

    Route::get('/premium-plan', function () {
        return view('frontend.home-four.pages.premium-plan');
    })->name('premium-plan');

    Route::get('/labs/ai-robotics', function () {
        return view('frontend.home-four.pages.lab-ai-robotics');
    })->name('labs.ai-robotics');

    Route::get('/labs/stem', function () {
        return view('frontend.home-four.pages.lab-stem');
    })->name('labs.stem');

    Route::get('/labs/skillvation', function () {
        return view('frontend.home-four.pages.lab-skillvation');
    })->name('labs.skillvation');

    Route::get('/labs/ecec', function () {
        return view('frontend.home-four.pages.lab-ecec');
    })->name('labs.ecec');

    Route::get('/labs/composite-skill', function () {
        return view('frontend.home-four.pages.lab-composite-skill');
    })->name('labs.composite-skill');

    Route::get('/labs/composite-skill-details', function () {
        return view('frontend.home-four.pages.lab-composite-skill-details');
    })->name('labs.composite-skill-details');

    Route::get('/labs/composite-skill-basic', function () {
        return view('frontend.home-four.pages.lab-composite-skill-basic');
    })->name('labs.composite-skill-basic');

    Route::get('/labs/composite-skill-advance', function () {
        return view('frontend.home-four.pages.lab-composite-skill-advance');
    })->name('labs.composite-skill-advance');

    Route::get('/labs/composite-skill-premium', function () {
        return view('frontend.home-four.pages.lab-composite-skill-premium');
    })->name('labs.composite-skill-premium');

    // Lab Offers & Promotions Landing Page
    Route::get('/lab-offer', [\App\Http\Controllers\Frontend\LabOfferController::class, 'index'])->name('lab.offer');
    Route::get('/lab-offers', fn() => redirect()->route('lab.offer'));
    Route::get('/offers/lab-offer', fn() => redirect()->route('lab.offer'));

    Route::get('/ttt', function () {
        return view('frontend.home-four.pages.ttt');
    })->name('ttt');

    Route::get('/skill-to-preschool', function () {
        return view('frontend.home-four.pages.skill-to-preschool');
    })->name('skill2preschool');

    Route::get('/activitylms/{id}', function ($id) {
        $apiBase    = rtrim(env('APP_API_BASE', 'http://devcollab.local'), '/');
        $coursesApi = env('APP_API') ?: "{$apiBase}/api/collab-courses";
        $imageBase  = "{$apiBase}/assets/images/event/cover/";
        $course     = null;
        $milestones = [];

        try {
            $res = \Illuminate\Support\Facades\Http::withoutVerifying()->timeout(8)->get($coursesApi);
            if ($res->successful()) {
                $list = collect($res->json()['courses']['data'] ?? []);
                $found = $list->first(fn($c) => (string)($c['id'] ?? '') === (string)$id || (string)($c['slug'] ?? '') === (string)$id);
                if ($found) {
                    $cover = (string) ($found['cover_image'] ?? '');
                    $found['image'] = str_starts_with($cover, 'http') ? $cover : ($cover ? $imageBase . ltrim($cover, '/') : asset('designs/img/preskool/activity.jpeg'));
                    $course = $found;
                }
            }
        } catch (\Throwable $e) {}

        $courseId = $course['id'] ?? $id;

        try {
            $mRes = \Illuminate\Support\Facades\Http::withoutVerifying()->timeout(8)->get('https://nodeapi.pedaskills.com/api/v1/sv/courses/milestones', ['eventId' => $courseId]);
            if ($mRes->successful()) {
                $milestones = $mRes->json()['data'] ?? [];
            }
        } catch (\Throwable $e) {}

        $localCourse = class_exists('\App\Models\Course')
            ? \App\Models\Course::with(['reviews.user'])->where('api_course_id', (string)$courseId)->first()
            : null;

        if (!$course && $localCourse) {
            $course = [
                'id'                => $localCourse->api_course_id ?? $localCourse->id,
                'title'             => $localCourse->title,
                'slug'              => $localCourse->slug,
                'short_description' => $localCourse->seo_description ?: strip_tags((string)$localCourse->description),
                'learningoutcome'   => '',
                'price'             => (float) $localCourse->price,
                'tax'               => 0,
                'tax_type'          => 1,
                'shipping_charges'  => 0,
                'lms'               => true,
                'image'             => $localCourse->thumbnail ? (str_starts_with($localCourse->thumbnail, 'http') ? $localCourse->thumbnail : asset($localCourse->thumbnail)) : asset('designs/img/preskool/activity.jpeg'),
            ];
        }

        if (!$course) {
            abort(404);
        }

        return view('frontend.home-four.pages.preskool-detail', compact('course', 'milestones', 'localCourse', 'id'));
    })->name('preskool.detail');

    Route::get('/preskool-course/{id}', function ($id) {
        return redirect()->route('preskool.detail', ['id' => $id], 301);
    });

    Route::post('/api/preskool-cart/add', function (\Illuminate\Http\Request $request) {
        $validated = $request->validate([
            'course_id' => 'required',
            'qty'       => 'nullable|integer|min:1|max:999',
        ]);

        $courseId = (string) $validated['course_id'];
        $qty      = max(1, (int) ($validated['qty'] ?? 1));

        $course = \App\Models\Course::where('api_course_id', $courseId)
            ->where('status', 'active')
            ->first();

        if (!$course) {
            try {
                $apiBase    = rtrim(env('APP_API_BASE', 'http://devcollab.local'), '/');
                $coursesApi = env('APP_API') ?: "{$apiBase}/api/collab-courses";
                $imageBase  = "{$apiBase}/assets/images/event/cover/";
                $res = \Illuminate\Support\Facades\Http::withoutVerifying()->timeout(8)->get($coursesApi);
                if ($res->successful()) {
                    $list = collect($res->json()['courses']['data'] ?? []);
                    $found = $list->first(fn($c) => (string)($c['id'] ?? '') === $courseId || (string)($c['slug'] ?? '') === $courseId);
                    if ($found) {
                        $cover = (string) ($found['cover_image'] ?? '');
                        $thumb = str_starts_with($cover, 'http') ? $cover : ($cover ? $imageBase . ltrim($cover, '/') : 'designs/img/preskool/activity.jpeg');
                        $course = \App\Models\Course::create([
                            'title'           => $found['title'] ?? 'Preschool Course',
                            'slug'            => \Illuminate\Support\Str::slug($found['slug'] ?? $found['title'] ?? ('preskool-' . $courseId)),
                            'api_course_id'   => $courseId,
                            'course_code'     => $found['course_code'] ?? ('pre-' . $courseId),
                            'price'           => (float) ($found['price'] ?? 0),
                            'discount'        => 0,
                            'instructor_id'   => 1,
                            'category_id'     => 1,
                            'type'            => 'course',
                            'thumbnail'       => $thumb,
                            'description'     => $found['description'] ?? ($found['short_description'] ?? ''),
                            'seo_description' => strip_tags((string) ($found['short_description'] ?? ($found['description'] ?? ''))),
                            'status'          => 'active',
                            'is_approved'     => 'approved',
                        ]);
                    }
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Preskool cart sync failed: ' . $e->getMessage());
            }
        }

        if (!$course) {
            return response()->json(['status' => 'error', 'message' => 'Course not found.'], 404);
        }

        $existing = \Gloudemans\Shoppingcart\Facades\Cart::content()->firstWhere('id', $course->id);
        if ($existing) {
            \Gloudemans\Shoppingcart\Facades\Cart::update($existing->rowId, $qty);
        } else {
            $price = $course->discount > 0 ? $course->discount : $course->price;
            \Gloudemans\Shoppingcart\Facades\Cart::add([
                'id'      => $course->id,
                'name'    => $course->title,
                'qty'     => $qty,
                'price'   => $price,
                'weight'  => 0,
                'options' => [
                    'image'          => $course->thumbnail,
                    'slug'           => $course->slug,
                    'real_price'     => $course->price,
                    'discount_price' => $course->discount,
                ],
            ]);
        }

        return response()->json([
            'status'       => 'success',
            'message'      => 'Added to cart!',
            'checkout_url' => route('checkout.index'),
            'cart_url'     => route('cart'),
            'cart_count'   => \Gloudemans\Shoppingcart\Facades\Cart::content()->count(),
        ]);
    })->name('api.preskool-cart.add');

    Route::get('/api/preskool-courses', function (\Illuminate\Http\Request $request) {
        $apiBase   = rtrim(env('APP_API_BASE', 'http://devcollab.local'), '/');
        $apiUrl    = env('APP_API') ?: "{$apiBase}/api/collab-courses";
        $imageBase = "{$apiBase}/assets/images/event/cover/";

        try {
            $response = \Illuminate\Support\Facades\Http::withoutVerifying()->timeout(8)->get($apiUrl);
            if ($response->successful()) {
                $payload = $response->json();
                $courses = collect($payload['courses']['data'] ?? [])
                    ->filter(fn($c) => (string)($c['type'] ?? '') === '12')
                    ->values()
                    ->map(function ($c) use ($imageBase) {
                        $cover = (string) ($c['cover_image'] ?? '');
                        $image = $cover
                            ? (str_starts_with($cover, 'http') ? $cover : $imageBase . ltrim($cover, '/'))
                            : asset('designs/img/preskool/activity.jpeg');
                        $outcomes = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($c['learningoutcome'] ?? '')))));

                        return [
                            'id'                => $c['id'] ?? null,
                            'title'             => $c['title'] ?? ($c['course_name'] ?? 'Preschool Course'),
                            'slug'              => $c['slug'] ?? null,
                            'short_description' => strip_tags((string) ($c['short_description'] ?? ($c['description'] ?? ''))),
                            'learning_outcomes' => $outcomes,
                            'age_min'           => $c['age_min'] ?? null,
                            'age_max'           => $c['age_max'] ?? null,
                            'price'             => (float) ($c['price'] ?? 0),
                            'lms'               => (bool) ($c['lms'] ?? false),
                            'image'             => $image,
                            'course_code'       => $c['course_code'] ?? null,
                        ];
                    });

                return response()->json([
                    'status'  => 'success',
                    'courses' => $courses->all(),
                ]);
            }

            return response()->json([
                'status'  => 'error',
                'message' => 'Upstream API returned status ' . $response->status(),
                'courses' => [],
            ], 502);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Unable to load preschool courses right now.',
                'courses' => [],
            ], 502);
        }
    })->name('api.preskool-courses');

    Route::post('/api/preskool-enquiry', function (\Illuminate\Http\Request $request) {
        $validated = $request->validate([
            'school_name'  => 'required|string|min:2|max:150',
            'contact_name' => 'required|string|min:2|max:120',
            'email'        => 'required|email|max:150',
            'phone'        => 'required|string|min:7|max:20',
            'city'         => 'nullable|string|max:100',
            'course_interest' => 'nullable|string|max:150',
            'message'      => 'nullable|string|max:1000',
        ]);

        try {
            \Illuminate\Support\Facades\Log::info('Skill to Preschool Enquiry Received', $validated);

            return response()->json([
                'status'  => 'success',
                'message' => 'Thank you! Our team will contact you within 24 hours.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Something went wrong while submitting your enquiry. Please try again.',
            ], 500);
        }
    })->name('api.preskool-enquiry');

    Route::get('/course-detail/{id}', function ($id) {
        $cleanId = strtolower(trim((string)$id));

        $gradeMap = [
            'grade-1'  => ['api_id' => 27, 'slug' => 'grade-1', 'title' => 'Grade 1', 'local_id' => 1],
            'grade1'   => ['api_id' => 27, 'slug' => 'grade-1', 'title' => 'Grade 1', 'local_id' => 1],
            'grade-01' => ['api_id' => 27, 'slug' => 'grade-1', 'title' => 'Grade 1', 'local_id' => 1],
            'grade 1'  => ['api_id' => 27, 'slug' => 'grade-1', 'title' => 'Grade 1', 'local_id' => 1],
            'grade-2'  => ['api_id' => 2,  'slug' => 'grade-2', 'title' => 'Grade 2', 'local_id' => 10],
            'grade2'   => ['api_id' => 2,  'slug' => 'grade-2', 'title' => 'Grade 2', 'local_id' => 10],
            'grade-02' => ['api_id' => 2,  'slug' => 'grade-2', 'title' => 'Grade 2', 'local_id' => 10],
            'grade 2'  => ['api_id' => 2,  'slug' => 'grade-2', 'title' => 'Grade 2', 'local_id' => 10],
            'grade-3'  => ['api_id' => 52, 'slug' => 'grade-3', 'title' => 'Grade 3', 'local_id' => 5],
            'grade3'   => ['api_id' => 52, 'slug' => 'grade-3', 'title' => 'Grade 3', 'local_id' => 5],
            'grade-03' => ['api_id' => 52, 'slug' => 'grade-3', 'title' => 'Grade 3', 'local_id' => 5],
            'grade 3'  => ['api_id' => 52, 'slug' => 'grade-3', 'title' => 'Grade 3', 'local_id' => 5],
            'grade-4'  => ['api_id' => 53, 'slug' => 'grade-4', 'title' => 'Grade 4', 'local_id' => 13],
            'grade4'   => ['api_id' => 53, 'slug' => 'grade-4', 'title' => 'Grade 4', 'local_id' => 13],
            'grade-04' => ['api_id' => 53, 'slug' => 'grade-4', 'title' => 'Grade 4', 'local_id' => 13],
            'grade 4'  => ['api_id' => 53, 'slug' => 'grade-4', 'title' => 'Grade 4', 'local_id' => 13],
            'grade-5'  => ['api_id' => 54, 'slug' => 'grade-5', 'title' => 'Grade 5', 'local_id' => 14],
            'grade5'   => ['api_id' => 54, 'slug' => 'grade-5', 'title' => 'Grade 5', 'local_id' => 14],
            'grade-05' => ['api_id' => 54, 'slug' => 'grade-5', 'title' => 'Grade 5', 'local_id' => 14],
            'grade 5'  => ['api_id' => 54, 'slug' => 'grade-5', 'title' => 'Grade 5', 'local_id' => 14],
        ];

        $gradeInfo = $gradeMap[$cleanId] ?? null;
        $course = null;

        if ($gradeInfo) {
            // Priority 1: match by exact api_course_id (27=Grade 1, 2=Grade 2, 52=Grade 3, 53=Grade 4, 54=Grade 5)
            $course = \App\Models\Course::with(['category.translation', 'instructor', 'chapters.chapterItems', 'reviews.user'])
                ->where('api_course_id', $gradeInfo['api_id'])
                ->first();

            // Priority 2: match by slug
            if (!$course) {
                $course = \App\Models\Course::with(['category.translation', 'instructor', 'chapters.chapterItems', 'reviews.user'])
                    ->where('slug', $gradeInfo['slug'])
                    ->first();
            }

            // Priority 3: match by local id
            if (!$course && isset($gradeInfo['local_id'])) {
                $course = \App\Models\Course::with(['category.translation', 'instructor', 'chapters.chapterItems', 'reviews.user'])
                    ->find($gradeInfo['local_id']);
            }

            if ($course) {
                $course->title = $gradeInfo['title'];
                $course->api_course_id = $gradeInfo['api_id'];
            }
        }

        if (!$course) {
            $course = \App\Models\Course::with(['category.translation', 'instructor', 'chapters.chapterItems', 'reviews.user'])->find($id);
        }
        if (!$course) {
            $course = \App\Models\Course::with(['category.translation', 'instructor', 'chapters.chapterItems', 'reviews.user'])->where('slug', $id)->first();
        }
        if (!$course) {
            $course = \App\Models\Course::with(['category.translation', 'instructor', 'chapters.chapterItems', 'reviews.user'])->where('api_course_id', $id)->first();
        }
        if (!$course && ctype_digit((string)$id)) {
            try {
                $apiBase = rtrim(env('APP_API_BASE', 'https://collab.myskool.club'), '/');
                $apiUrl  = env('APP_API') ?: "{$apiBase}/api/collab-courses";
                $apiRes  = \Illuminate\Support\Facades\Http::withoutVerifying()->timeout(8)->get($apiUrl);
                if ($apiRes->successful()) {
                    $apiCourses = $apiRes->json()['courses']['data'] ?? [];
                    $apiCourseData = collect($apiCourses)->firstWhere('id', (int)$id);
                    if ($apiCourseData) {
                        $coverFile = $apiCourseData['cover_image'] ?? null;
                        $localImg = file_exists(public_path("uploads/courses/camps/{$id}.png"))
                            ? "uploads/courses/camps/{$id}.png"
                            : (file_exists(public_path("uploads/courses/ttt/{$id}.png"))
                                ? "uploads/courses/ttt/{$id}.png"
                                : (file_exists(public_path("uploads/courses/u4s/{$id}.png")) ? "uploads/courses/u4s/{$id}.png" : null));
                        $thumb = $localImg ?: ($coverFile ? "{$apiBase}/assets/images/event/cover/{$coverFile}" : 'designs/img/TTT-1.png');
                        $price = (float)($apiCourseData['price'] ?? 0);
                        
                        $course = \App\Models\Course::create([
                            'title' => $apiCourseData['title'] ?? 'Skill Course',
                            'slug' => \Illuminate\Support\Str::slug($apiCourseData['slug'] ?? $apiCourseData['title'] ?? ('course-' . $id)),
                            'api_course_id' => $id,
                            'course_code' => $apiCourseData['course_code'] ?? ('crs-' . $id),
                            'price' => $price,
                            'discount' => 0,
                            'instructor_id' => 1,
                            'category_id' => 1,
                            'type' => 'course',
                            'thumbnail' => $thumb,
                            'description' => $apiCourseData['description'] ?? '',
                            'seo_description' => strip_tags($apiCourseData['short_description'] ?? ($apiCourseData['description'] ?? '')),
                            'status' => 'active',
                            'is_approved' => 'approved',
                        ]);
                        $course->load(['category.translation', 'instructor', 'chapters.chapterItems', 'reviews.user']);
                    }
                }
            } catch (\Throwable $e) {}
        }
        return view('frontend.home-four.pages.course-detail', compact('course', 'id'));
    })->name('courses.detail');

    Route::get('/upskill4school', function () {
        return view('frontend.home-four.pages.upskill-school');
    })->name('upskill4school');

    Route::get('/upskill4teacher', function () {
        return redirect()->route('upskill4school', [], 301);
    })->name('upskill4teacher');

    Route::get('/lataa', function () {
        return view('frontend.home-four.pages.lataa');
    })->name('lataa');
    Route::get('/lataa-os', fn() => redirect()->route('lataa'));

    Route::get('/shop', function () {
        return view('frontend.home-four.pages.shop');
    })->name('shop');

    Route::get('/SkillBox', function () {
        return view('frontend.home-four.pages.shop');
    })->name('skillbox');

    Route::get('/skillbox', function () {
        return view('frontend.home-four.pages.shop');
    });

    Route::get('/ProductDetails/{id}', function ($id) {
        return view('frontend.home-four.pages.product-details', compact('id'));
    })->name('product.details');

    Route::get('/product-details/{id}', function ($id) {
        return view('frontend.home-four.pages.product-details', compact('id'));
    });

    Route::get('/api/product-details/{id}', function ($id) {
        $rawUrl = env('SHOP_API_BASE_URL', env('STUDENT_SHOP_API_BASE_URL', 'https://test.myskill.club/api/'));
        $baseUrl = rtrim($rawUrl, '/') . '/';
        try {
            $productPath = ctype_digit((string)$id) ? "products/" . rawurlencode($id) : "products/slug/" . rawurlencode($id);
            $response = \Illuminate\Support\Facades\Http::withOptions(['verify' => false])->timeout(15)->get($baseUrl . $productPath);
            if ($response->successful()) {
                return response()->json($response->json());
            }
            return response()->json($response->json(), $response->status());
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed connecting to API (' . $baseUrl . '): ' . $e->getMessage(),
            ], 502);
        }
    });

    Route::get('/api/shop-categories', function () {
        $rawUrl = env('SHOP_API_BASE_URL', env('STUDENT_SHOP_API_BASE_URL', 'https://test.myskill.club/api/'));
        $baseUrl = rtrim($rawUrl, '/') . '/';
        try {
            $response = \Illuminate\Support\Facades\Http::withOptions(['verify' => false])->timeout(15)->get("{$baseUrl}categories");
            if ($response->successful()) {
                return response()->json($response->json());
            }
            return response()->json($response->json(), $response->status());
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed connecting to API (' . $baseUrl . '): ' . $e->getMessage(),
            ], 502);
        }
    });

    Route::get('/api/shop-products', function (\Illuminate\Http\Request $request) {
        $rawUrl = env('SHOP_API_BASE_URL', env('STUDENT_SHOP_API_BASE_URL', 'https://test.myskill.club/api/'));
        $baseUrl = rtrim($rawUrl, '/') . '/';
        $categoryId = $request->get('category_id');
        $search = strtolower(trim((string)$request->get('search', '')));
        $page = (int)$request->get('page', 1);
        $perPage = (int)$request->get('per_page', 20);

        try {
            $url = $categoryId ? "{$baseUrl}categories/{$categoryId}/products" : "{$baseUrl}products";
            $response = \Illuminate\Support\Facades\Http::withOptions(['verify' => false])->timeout(15)->get($url, [
                'page' => $page,
                'per_page' => $perPage,
                'skillvation_or_pedaskill' => 'skillvation',
            ]);
            if ($response->successful()) {
                $resData = $response->json();
                $items = collect($resData['data'] ?? []);

                // Only include products belonging to skillvation
                $items = $items->filter(function ($item) {
                    $flag = strtolower(trim((string)($item['skillvation_or_pedaskill'] ?? '')));
                    return $flag === 'skillvation';
                })->values();

                if ($search !== '') {
                    $items = $items->filter(function ($item) use ($search) {
                        $title = strtolower($item['title'] ?? $item['course_name'] ?? '');
                        $tags = strtolower($item['tags'] ?? '');
                        return str_contains($title, $search) || str_contains($tags, $search);
                    })->values();
                }

                $resData['data'] = $items->all();
                return response()->json($resData);
            }
            return response()->json($response->json(), $response->status());
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed connecting to API (' . $baseUrl . '): ' . $e->getMessage(),
            ], 502);
        }
    });

    Route::post('/api/shop-orders/create', [\App\Http\Controllers\Admin\ShopOrderController::class, 'apiStore'])->name('api.shop-orders.store');

    Route::get('/api/collab-courses', function (\Illuminate\Http\Request $request) {
        $type    = $request->get('type');     // e.g. '8' or '10' or '5,10'
        $upskill = $request->get('upskill');  // null = no filter, '0' or '1'
        $lmsOnly = $request->get('lms_only'); // '1' = only courses with LMS created in backend

        // ── Proxy all courses from external devapi ──────────────────────
        $apiBase = rtrim(env('APP_API_BASE', 'https://collab.myskool.club'), '/');
        $apiUrl  = env('APP_API') ?: "{$apiBase}/api/collab-courses";
        try {
            $response = \Illuminate\Support\Facades\Http::withoutVerifying()->timeout(8)->get($apiUrl);
            $apiCourses = $response->successful()
                ? collect($response->json()['courses']['data'] ?? [])
                : collect();
        } catch (\Throwable $e) {
            $apiCourses = collect();
        }

        // ── Filter by type ──────────────────────────────────────────────
        if ($type !== null && $type !== '') {
            $types = array_values(array_filter(array_map('trim', explode(',', (string)$type))));
            $apiCourses = $apiCourses->filter(
                fn($c) => in_array((string)($c['type'] ?? ''), $types, true)
            );
        }

        // ── Filter by upskill ───────────────────────────────────────────
        if ($upskill !== null && $upskill !== '') {
            $apiCourses = $apiCourses->filter(
                fn($c) => (string)($c['upskill'] ?? '0') === (string)$upskill
            );
        }

        // ── Filter by lata_type ─────────────────────────────────────────
        $lataType = $request->get('lata_type');
        if ($lataType !== null && $lataType !== '') {
            $apiCourses = $apiCourses->filter(
                fn($c) => strtolower(trim((string)($c['lata_type'] ?? ''))) === strtolower(trim((string)$lataType))
            );
        }

        $lmsCourses = class_exists('\App\Models\Course')
            ? \App\Models\Course::with(['category.translation'])->get()
            : collect();

        // ── Image base URL (devcollab hosts the cover images) ───────────
        $imgBase = $apiBase;
        $fallback = asset('designs/img/TTT-1.png');

        // ── Map to standardised shape ───────────────────────────────────
        $courses = $apiCourses->values()->map(function ($c) use ($imgBase, $fallback, $lmsCourses) {
            $cId = (string)($c['id'] ?? '');
            $cCode = strtolower(trim($c['course_code'] ?? ''));
            $cTitle = strtolower(trim($c['title'] ?? ''));
            $cSlug = strtolower(trim($c['slug'] ?? ''));

            $matchingLms = $lmsCourses->first(function ($lms) use ($cId, $cCode, $cTitle, $cSlug) {
                $lmsApiId = (string)($lms->api_course_id ?? '');
                $lmsId = (string)($lms->id ?? '');
                $lmsCode = strtolower(trim($lms->course_code ?? ''));
                $lmsTitle = strtolower(trim($lms->title ?? ''));
                $lmsSlug = strtolower(trim($lms->slug ?? ''));

                return ($lmsApiId && $lmsApiId === $cId)
                    || ($lmsId === $cId)
                    || ($lmsCode && $cCode && $lmsCode === $cCode)
                    || ($lmsTitle && $cTitle && $lmsTitle === $cTitle)
                    || ($lmsSlug && $cSlug && $lmsSlug === $cSlug);
            });

            $lmsId = $matchingLms ? $matchingLms->id : $c['id'];
            $coverFile = $c['cover_image'] ?? null;

            $localImg = null;
            if (file_exists(public_path("uploads/courses/camps/{$c['id']}.png"))) {
                $localImg = asset("uploads/courses/camps/{$c['id']}.png");
            } elseif ($cSlug && file_exists(public_path("uploads/courses/camps/{$cSlug}.png"))) {
                $localImg = asset("uploads/courses/camps/{$cSlug}.png");
            } elseif (file_exists(public_path("uploads/courses/ttt/{$c['id']}.png"))) {
                $localImg = asset("uploads/courses/ttt/{$c['id']}.png");
            } elseif ($cSlug && file_exists(public_path("uploads/courses/ttt/{$cSlug}.png"))) {
                $localImg = asset("uploads/courses/ttt/{$cSlug}.png");
            } elseif (file_exists(public_path("uploads/courses/u4s/{$c['id']}.png"))) {
                $localImg = asset("uploads/courses/u4s/{$c['id']}.png");
            } elseif ($cSlug && file_exists(public_path("uploads/courses/u4s/{$cSlug}.png"))) {
                $localImg = asset("uploads/courses/u4s/{$cSlug}.png");
            }

            $thumb = $localImg
                ?: ($matchingLms && $matchingLms->thumbnail ? (str_starts_with($matchingLms->thumbnail, 'http') ? $matchingLms->thumbnail : asset($matchingLms->thumbnail)) : null)
                ?: ($coverFile ? "{$imgBase}/assets/images/event/cover/{$coverFile}" : null)
                ?: $fallback;

            $price = (float)($c['price'] ?? ($matchingLms ? $matchingLms->price : 0));
            $formatted = $price > 0 ? '₹ ' . number_format($price, 0) : 'Free';

            $catName = $c['category_name']
                ?? $c['category']
                ?? $matchingLms?->category?->translation?->name
                ?? $matchingLms?->category?->name
                ?? null;

            return [
                'id'                       => $lmsId,
                'api_course_id'            => $c['id'],
                'lms_id'                   => $matchingLms ? $matchingLms->id : null,
                'has_lms'                  => (bool)$matchingLms,
                'type'                     => $c['type'] ?? null,
                'upskill'                  => $c['upskill'] ?? 0,
                'lata_type'                => $c['lata_type'] ?? null,
                'credits'                  => $c['credits'] ?? null,
                'raw_cover_image'          => $c['cover_image'] ?? null,
                'title'                    => $c['title'] ?? '',
                'slug'                     => $matchingLms?->slug ?? ($c['slug'] ?? ''),
                'description'              => strip_tags($c['description'] ?? ''),
                'short_description'        => $c['short_description'] ?? '',
                'price'                    => $price,
                'formatted_price'          => $formatted,
                'original_price'           => $price,
                'formatted_original_price' => $formatted,
                'discount'                 => 0,
                'has_discount'             => false,
                'thumbnail'                => $thumb,
                'cover_image'              => $thumb,
                'image'                    => $thumb,
                'category_name'            => $catName,
                'category'                 => $catName,
                'instructor_name'          => 'Skillvation',
                'rating'                   => 5,
                'reviews_count'            => 0,
                'start_date'               => $c['start_date'] ?? null,
                'is_event'                 => $c['is_event'] ?? 0,
                'online'                   => $c['online'] ?? 0,
            ];
        });

        // ── Fallback to local DB if API returned no courses ────────────
        if ($courses->isEmpty() && class_exists('\App\Models\Course')) {
            try {
                $dbQuery = \App\Models\Course::active()->with(['category.translation', 'instructor:id,name']);
                if ($type !== null && $type !== '') {
                    $types = array_map('trim', explode(',', (string)$type));
                    $dbQuery->where(function ($q) use ($types, $upskill) {
                        if (in_array('8', $types) && (string)$upskill === '0') {
                            $q->whereIn('api_course_id', [27, 2, 52, 53, 54])
                              ->orWhereIn('id', [10, 1, 5, 13, 14]);
                        } else {
                            $q->whereIn('type', $types);
                            if (in_array('8', $types)) {
                                $q->orWhere('title', 'like', '%Grade%')
                                  ->orWhere('title', 'like', '%Beauty%')
                                  ->orWhere('title', 'like', '%Skill%');
                            }
                            if (in_array('10', $types) || in_array('5', $types)) {
                                $q->orWhere('title', 'like', '%TTT%')
                                  ->orWhere('title', 'like', '%TEACHER%')
                                  ->orWhere('title', 'like', '%TRAINER%')
                                  ->orWhere('title', 'like', '%WORKSHOP%');
                            }
                        }
                    });
                }
                $dbCourses = $dbQuery->get();
                if ($dbCourses->isNotEmpty()) {
                    $courses = $dbCourses->map(function ($course) use ($fallback, $type) {
                        $thumb = $course->thumbnail ? asset($course->thumbnail) : $fallback;
                        $catName = $course->category?->translation?->name ?? 'Skill Course';
                        $effectivePrice = $course->discount > 0 ? (float)$course->discount : (float)$course->price;
                        $originalPrice = (float)$course->price;
                        $hasDiscount = $course->discount > 0 && $course->discount < $course->price;

                        return [
                            'id'                       => $course->id,
                            'api_course_id'            => $course->api_course_id ?? $course->id,
                            'lms_id'                   => $course->id,
                            'has_lms'                  => true,
                            'type'                     => $type ? (int)$type : 8,
                            'upskill'                  => 0,
                            'title'                    => $course->title,
                            'slug'                     => $course->slug,
                            'description'              => strip_tags($course->description ?? ''),
                            'short_description'        => $course->short_description ?? '',
                            'price'                    => $effectivePrice,
                            'formatted_price'          => $effectivePrice > 0 ? '₹ ' . number_format($effectivePrice, 0) : 'Free',
                            'original_price'           => $originalPrice,
                            'formatted_original_price' => '₹ ' . number_format($originalPrice, 0),
                            'discount'                 => (float)$course->discount,
                            'has_discount'             => $hasDiscount,
                            'thumbnail'                => $thumb,
                            'cover_image'              => $thumb,
                            'image'                    => $thumb,
                            'category_name'            => $catName,
                            'category'                 => $catName,
                            'instructor_name'          => $course->instructor?->name ?? 'Skillvation',
                            'rating'                   => 5,
                            'reviews_count'            => 0,
                            'start_date'               => null,
                            'is_event'                 => 0,
                            'online'                   => 0,
                        ];
                    });
                }
            } catch (\Throwable $e) {
                // Ignore DB fallback error
            }
        }

        if ($type === '8' && (string)$upskill === '0' && $courses->isNotEmpty()) {
            $orderMap = [27 => 1, 2 => 2, 52 => 3, 53 => 4, 54 => 5, 1 => 1, 10 => 2, 5 => 3, 13 => 4, 14 => 5];
            $courses = $courses->sortBy(function ($c) use ($orderMap) {
                $apiId = (int)($c['api_course_id'] ?? 0);
                $lmsId = (int)($c['id'] ?? 0);
                if (isset($orderMap[$apiId])) return $orderMap[$apiId];
                if (isset($orderMap[$lmsId])) return $orderMap[$lmsId];
                return (int)filter_var($c['title'] ?? '', FILTER_SANITIZE_NUMBER_INT) ?: 99;
            })->values();
        }

        $categoryFilter = trim((string) $request->get('category', ''));
        if ($categoryFilter !== '' && strtolower($categoryFilter) !== 'all') {
            $courses = $courses->filter(function ($c) use ($categoryFilter) {
                $cat = strtolower(trim((string) ($c['category_name'] ?? ($c['category'] ?? ''))));
                return $cat === strtolower($categoryFilter);
            })->values();
        }

        return response()->json([
            'status'  => 'success',
            'type'    => $type,
            'upskill' => $upskill,
            'total'   => $courses->count(),
            'data'    => $courses,
            'courses' => ['data' => $courses],
        ])->header('Access-Control-Allow-Origin', '*')
          ->header('Access-Control-Allow-Methods', 'GET, OPTIONS');
    })->name('api.collab-courses');

    Route::get('/api/nav-menu', function () {
        $nav_menu = \Illuminate\Support\Facades\Cache::rememberForever('nav_menu', function () {
            return menuGetBySlug('nav-menu');
        });

        return response()->json([
            'status' => 'success',
            'data' => $nav_menu
        ])->header('Access-Control-Allow-Origin', '*')
          ->header('Access-Control-Allow-Methods', 'GET, OPTIONS');
    })->name('api.nav-menu');

    Route::get('/app', [HomePageController::class, 'index'])->name('home.app');

    Route::get('countries', [HomePageController::class, 'countries'])->name('countries');
    Route::get('states/{country_id}', [HomePageController::class, 'states'])->name('states');
    Route::get('cities/{state_id}', [HomePageController::class, 'cities'])->name('cities');

    /** become a instructor */
    Route::get('become-instructor', [BecomeInstructorController::class, 'index'])->name('become-instructor')->middleware('auth');
    Route::post('become-instructor', [BecomeInstructorController::class, 'store'])->name('become-instructor.create')->middleware('auth');

    Route::get('courses', [CoursePageController::class, 'index'])->name('courses');
    Route::get('fetch-courses', [CoursePageController::class, 'fetchCourses'])->name('fetch-courses');
    Route::get('course/{slug}', [CoursePageController::class, 'show'])->name('course.show');

    /** cart routes */
    Route::get('cart', [CartController::class, 'index'])->name('cart');
    Route::post('add-to-cart/{id}', [CartController::class, 'addToCart'])->name('add-to-cart');
    Route::post('add-to-cart-by-api-id/{api_course_id}', [CartController::class, 'addToCartByApiId'])->name('add-to-cart-by-api-id');
    Route::post('add-skill2school-bundle', [CartController::class, 'addSkill2SchoolBundle'])->name('cart.add-skill2school-bundle');
    Route::post('add-credit-product', [CartController::class, 'addCreditProduct'])->name('cart.add-credit-product');
    Route::get('remove-cart-item/{rowId}', [CartController::class, 'removeCartItem'])->name('remove-cart-item');
    Route::post('apply-coupon', [CartController::class, 'applyCoupon'])->name('apply-coupon');
    Route::get('remove-coupon', [CartController::class, 'removeCoupon'])->name('remove-coupon');

    /** Blog Routes */
    Route::get('blog', [BlogController::class, 'index'])->name('blogs');
    Route::get('blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
    Route::post('blog/submit-comment', [BlogController::class, 'submitComment'])->name('blog.submit-comment');
    Route::get('all-instructors', [HomePageController::class, 'allInstructors'])->name('all-instructors');
    Route::get('instructor-details/{id}/{slug?}', [HomePageController::class, 'instructorDetails'])->name('instructor-details');
    Route::post('quick-connect/{id}', [HomePageController::class, 'quickConnect'])->name('quick-connect');

    /** About page routes */
    Route::get('about-us', [AboutPageController::class, 'index'])->name('about-us');
    /** Contact page routes */
    Route::get('contact', [ContactController::class, 'index'])->name('contact.index');
    Route::post('contact/send-mail', [ContactController::class, 'sendMail'])->name('contact.send-mail');
    Route::post('course-enquiry', [CourseEnquiryController::class, 'store'])->name('course.enquiry.store');
    // Send a proposal from a club-shop plan cart (CSRF-exempt; auth via shared SSO session).
    Route::post('cart-proposal', [CourseEnquiryController::class, 'cartProposal'])->middleware('throttle:20,1')->name('cart.proposal');

    /** Phone OTP (WhatsApp) */
    Route::post('phone-otp/send',   [PhoneOtpController::class, 'send'])->name('phone.otp.send');
    Route::post('phone-otp/verify', [PhoneOtpController::class, 'verify'])->name('phone.otp.verify');

    /** Design My Lab (external session API) */
    Route::post('lab-design/start',             [\App\Http\Controllers\Frontend\LabDesignController::class, 'start'])->name('lab-design.start');
    Route::get('lab-design/result/{sessionId}', [\App\Http\Controllers\Frontend\LabDesignController::class, 'result'])->name('lab-design.result');

    /** Custom pages */
    Route::get('page/{slug}', [HomePageController::class, 'customPage'])->name('custom-page');

    /** other routes */
    Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['auth:admin'], 'as' => 'admin.'], function () {
        \UniSharp\LaravelFilemanager\Lfm::routes();
    });
    Route::group(['prefix' => 'frontend-filemanager', 'middleware' => ['web']], function () {
        \UniSharp\LaravelFilemanager\Lfm::routes();
    });

    Route::get('change-theme/{name}', [HomePageController::class, 'changeTheme'])->name('change-theme');

    /**
     * ============================================================================
     * Student Dashboard Routes
     * ============================================================================
     */

    Route::group(['middleware' => ['auth', 'verified'], 'prefix' => 'student', 'as' => 'student.'], function () {
        Route::get('dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
        // Profile setting routes
        Route::get('setting', [StudentProfileSettingController::class, 'index'])->name('setting.index');
        Route::put('setting/profile', [StudentProfileSettingController::class, 'updateProfile'])->name('setting.profile.update');
        Route::put('setting/bio', [StudentProfileSettingController::class, 'updateBio'])->name('setting.bio.update');
        Route::put('setting/password', [StudentProfileSettingController::class, 'updatePassword'])->name('setting.password.update');
        Route::get('setting/experience-modal', [StudentProfileSettingController::class, 'showExperienceModal'])->name('setting.experience-modal');
        Route::get('setting/edit-experience-modal/{id}', [StudentProfileSettingController::class, 'editExperienceModal'])->name('setting.edit-experience-modal');

        Route::post('setting/experience', [StudentProfileSettingController::class, 'storeExperience'])->name('setting.experience.store');
        Route::put('setting/experience/{id}', [StudentProfileSettingController::class, 'updateExperience'])->name('setting.experience.update');
        Route::delete('setting/experience/{id}', [StudentProfileSettingController::class, 'destroyExperience'])->name('setting.experience.destroy');

        Route::get('setting/add-education-modal', [StudentProfileSettingController::class, 'addEducationModal'])->name('setting.add-education-modal');
        Route::post('setting/education', [StudentProfileSettingController::class, 'storeEducation'])->name('setting.education.store');
        Route::get('setting/edit-education-modal/{id}', [StudentProfileSettingController::class, 'editEducationModal'])->name('setting.edit-education-modal');
        Route::put('setting/education/{id}', [StudentProfileSettingController::class, 'updateEducation'])->name('setting.education.update');
        Route::delete('setting/education/{id}', [StudentProfileSettingController::class, 'destroyEducation'])->name('setting.education.destroy');

        Route::put('setting/address', [StudentProfileSettingController::class, 'updateAddress'])->name('setting.address.update');
        Route::put('setting/socials', [StudentProfileSettingController::class, 'updateSocials'])->name('setting.socials.update');

        /** Order Routes */
        Route::get('orders', [StudentOrderController::class, 'index'])->name('orders.index');
        Route::get('order-details/{id}', [StudentOrderController::class, 'show'])->name('order.show');
        Route::get('order/invoice/{id}', [StudentOrderController::class, 'printInvoice'])->name('order.print-invoice');

        Route::get('reviews', [StudentReviewController::class, 'index'])->name('reviews.index');
        Route::get('reviews/{id}', [StudentReviewController::class, 'show'])->name('reviews.show');
        Route::delete('reviews/{id}', [StudentReviewController::class, 'destroy'])->name('reviews.destroy');
        Route::get('enrolled-courses', [StudentDashboardController::class, 'enrolledCourses'])->name('enrolled-courses');
        Route::get('enrolled-courses-grades/{slug}', [StudentDashboardController::class, 'enrolledCoursesGrades'])->name('enrolled-courses-grades');
        Route::get('quiz-attempts', [StudentDashboardController::class, 'quizAttempts'])->name('quiz-attempts');

        /** learning routes */
        Route::get('learning/{slug}', [LearningController::class, 'index'])->name('learning.index');
        Route::get('learning/grade/{slug}', [LearningController::class, 'grade'])->name('learning.grade');
        Route::post('learning/get-file-info', [LearningController::class, 'getFileInfo'])->name('get-file-info');
        Route::post('learning/make-lesson-complete', [LearningController::class, 'makeLessonComplete'])->name('make-lesson-complete');
        Route::get('learning/resource-download/{id}', [LearningController::class, 'downloadResource'])->name('download-resource');

        Route::get('learning/quiz/{id}', [LearningController::class, 'quizIndex'])->name('quiz.index');
        Route::post('learning/quiz/{id}', [LearningController::class, 'quizStore'])->name('quiz.store');
        Route::get('learning/quiz-result/{id}/{result_id}', [LearningController::class, 'quizResult'])->name('quiz.result');
        Route::get('learning/{slug}/{lesson_id}', [LearningController::class, 'liveSession'])->name('learning.live');

        /** qna routes */
        Route::post('create-question', [QnaController::class, 'create'])->name('qna.create');
        Route::get('fetch-lesson-questions', [QnaController::class, 'fetchLessonQuestions'])->name('fetch-lesson-questions');
        Route::post('create-reply', [QnaController::class, 'createReply'])->name('create-reply');
        Route::get('fetch-replies', [QnaController::class, 'fetchReply'])->name('fetch-replies');

        Route::delete('delete-question/{id}', [QnaController::class, 'destroyQuestion'])->name('destroy-question');
        Route::delete('delete-reply/{id}', [QnaController::class, 'destroyReply'])->name('destroy-reply');

        /** course review Routes */
        Route::post('add-review', [LearningController::class, 'addReview'])->name('add-review');
        Route::get('fetch-reviews/{course_id}', [LearningController::class, 'fetchReviews'])->name('fetch-reviews');

        /** download certificate route */
        Route::get('download-certificate/{id}', [StudentDashboardController::class, 'downloadCertificate'])->name('download-certificate');
    });

    /**
     * ============================================================================
     * School Dashboard Routes
     * ============================================================================
     */

    Route::group(['middleware' => ['auth', 'verified', 'role:school'], 'prefix' => 'school', 'as' => 'school.'], function () {
        Route::get('dashboard', [SchoolDashboardController::class, 'index'])->name('dashboard');

        /** Teachers */
        Route::get('teachers', [SchoolTeacherController::class, 'index'])->name('teachers.index');
        Route::get('teachers/create', [SchoolTeacherController::class, 'create'])->name('teachers.create');
        Route::get('teachers/download-template', [SchoolTeacherController::class, 'downloadTemplate'])->name('teachers.download-template');
        Route::get('teachers/login-details', [SchoolTeacherController::class, 'downloadCredentials'])->name('teachers.login-details');
        Route::get('teachers/{member}', [SchoolTeacherController::class, 'show'])->name('teachers.show');
        Route::post('teachers', [SchoolTeacherController::class, 'store'])->name('teachers.store');
        Route::post('teachers/import', [SchoolTeacherController::class, 'import'])->name('teachers.import');
        Route::patch('teachers/{member}/toggle-status', [SchoolTeacherController::class, 'toggleStatus'])->name('teachers.toggle-status');
        Route::delete('teachers/{member}', [SchoolTeacherController::class, 'destroy'])->name('teachers.destroy');

        /** Students */
        Route::get('students', [SchoolStudentController::class, 'index'])->name('students.index');
        Route::get('students/create', [SchoolStudentController::class, 'create'])->name('students.create');
        Route::get('students/download-template', [SchoolStudentController::class, 'downloadTemplate'])->name('students.download-template');
        Route::get('students/login-details', [SchoolStudentController::class, 'downloadCredentials'])->name('students.login-details');
        Route::get('students/{member}', [SchoolStudentController::class, 'show'])->name('students.show');
        Route::post('students', [SchoolStudentController::class, 'store'])->name('students.store');
        Route::post('students/import', [SchoolStudentController::class, 'import'])->name('students.import');
        Route::patch('students/{member}/toggle-status', [SchoolStudentController::class, 'toggleStatus'])->name('students.toggle-status');
        Route::delete('students/{member}', [SchoolStudentController::class, 'destroy'])->name('students.destroy');

        /** Courses & Assignments */
        Route::get('courses', [SchoolCourseController::class, 'index'])->name('courses.index');
        Route::get('courses/{courseId}/assign', [SchoolCourseController::class, 'assign'])->name('courses.assign');
        Route::post('courses/{courseId}/assign', [SchoolCourseController::class, 'storeAssignment'])->name('courses.store-assignment');
        Route::get('courses/{courseId}/assignments', [SchoolCourseController::class, 'assignments'])->name('courses.assignments');
        Route::patch('courses/assignment/{assignmentId}/revoke', [SchoolCourseController::class, 'revokeAssignment'])->name('courses.revoke-assignment');

        /** Order History */
        Route::get('orders', [SchoolOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{id}', [SchoolOrderController::class, 'show'])->name('orders.show');
        Route::get('orders/invoice/{id}', [SchoolOrderController::class, 'printInvoice'])->name('orders.print-invoice');

        /** Profile Settings */
        Route::get('profile', [SchoolProfileSettingController::class, 'index'])->name('profile.index');
        Route::put('profile', [SchoolProfileSettingController::class, 'updateProfile'])->name('profile.update');
        Route::put('profile/password', [SchoolProfileSettingController::class, 'updatePassword'])->name('profile.update-password');
    });

    /**
     * ============================================================================
     * Instructor Dashboard Routes
     * ============================================================================
     */

    Route::group(['middleware' => ['auth', 'verified', 'approved.instructor', 'role:instructor'], 'prefix' => 'instructor', 'as' => 'instructor.'], function () {
        Route::get('dashboard', [InstructorDashboardController::class, 'index'])->name('dashboard');
        // Profile setting routes
        Route::get('zoom-setting', [InstructorLiveCredentialController::class, 'index'])->name('zoom-setting.index');
        Route::put('zoom-setting', [InstructorLiveCredentialController::class, 'update'])->name('zoom-setting.update');
        Route::get('jitsi-setting', [InstructorLiveCredentialController::class, 'jitsi_index'])->name('jitsi-setting.index');
        Route::put('jitsi-setting', [InstructorLiveCredentialController::class, 'jitsi_update'])->name('jitsi-setting.update');
        Route::get('setting', [InstructorProfileSettingController::class, 'index'])->name('setting.index');
        Route::put('setting/profile', [InstructorProfileSettingController::class, 'updateProfile'])->name('setting.profile.update');
        Route::put('setting/bio', [InstructorProfileSettingController::class, 'updateBio'])->name('setting.bio.update');
        Route::put('setting/password', [InstructorProfileSettingController::class, 'updatePassword'])->name('setting.password.update');
        Route::get('setting/experience-modal', [InstructorProfileSettingController::class, 'showExperienceModal'])->name('setting.experience-modal');
        Route::get('setting/edit-experience-modal/{id}', [InstructorProfileSettingController::class, 'editExperienceModal'])->name('setting.edit-experience-modal');

        Route::post('setting/experience', [InstructorProfileSettingController::class, 'storeExperience'])->name('setting.experience.store');
        Route::put('setting/experience/{id}', [InstructorProfileSettingController::class, 'updateExperience'])->name('setting.experience.update');
        Route::delete('setting/experience/{id}', [InstructorProfileSettingController::class, 'destroyExperience'])->name('setting.experience.destroy');

        Route::get('setting/add-education-modal', [InstructorProfileSettingController::class, 'addEducationModal'])->name('setting.add-education-modal');
        Route::post('setting/education', [InstructorProfileSettingController::class, 'storeEducation'])->name('setting.education.store');
        Route::get('setting/edit-education-modal/{id}', [InstructorProfileSettingController::class, 'editEducationModal'])->name('setting.edit-education-modal');
        Route::put('setting/education/{id}', [InstructorProfileSettingController::class, 'updateEducation'])->name('setting.education.update');
        Route::delete('setting/education/{id}', [InstructorProfileSettingController::class, 'destroyEducation'])->name('setting.education.destroy');

        Route::put('setting/payout', [InstructorProfileSettingController::class, 'updatePayout'])->name('setting.payout.update');

        Route::put('setting/address', [InstructorProfileSettingController::class, 'updateAddress'])->name('setting.address.update');
        Route::put('setting/socials', [InstructorProfileSettingController::class, 'updateSocials'])->name('setting.socials.update');

        /** Course Routes */
        Route::get('courses', [InstructorCourseController::class, 'index'])->name('courses.index');
        Route::get('courses/create', [InstructorCourseController::class, 'create'])->name('courses.create');
        Route::get('courses/create/{id}/step/{step?}', [InstructorCourseController::class, 'edit'])->name('courses.edit');
        Route::get('courses/{id}/edit', [InstructorCourseController::class, 'editView'])->name('courses.edit-view');

        Route::get('courses/get-filters/{category_id}', [InstructorCourseController::class, 'getFiltersByCategory'])->name('courses.get-filters');
        Route::get('courses/get-instructors', [InstructorCourseController::class, 'getInstructors'])->name('courses.get-instructors');

        Route::post('courses/create', [InstructorCourseController::class, 'store'])->name('courses.store');
        Route::post('courses/update', [InstructorCourseController::class, 'update'])->name('courses.update');

        /** Course content routes */
        Route::post('course-chapter/{course_id?}/store', [CourseContentController::class, 'chapterStore'])->name('course-chapter.store');
        Route::get('course-chapter/sorting/{course_id}', [CourseContentController::class, 'chapterSorting'])->name('course-chapter.sorting.index');
        Route::get('course-chapter/edit/{chapter_id}', [CourseContentController::class, 'chapterEdit'])->name('course-chapter.edit');
        Route::put('course-chapter/update/{chapter_id}', [CourseContentController::class, 'chapterUpdate'])->name('course-chapter.update');
        Route::delete('course-chapter/delete/{chapter_id}', [CourseContentController::class, 'chapterDestroy'])->name('course-chapter.destroy');

        Route::post('course-chapter/sorting/{course_id}', [CourseContentController::class, 'chapterSortingStore'])->name('course-chapter.sorting.store');
        Route::get('course-chapter/lesson/create', [CourseContentController::class, 'lessonCreate'])->name('course-chapter.lesson.create');
        Route::post('course-chapter/lesson/create', [CourseContentController::class, 'lessonStore'])->name('course-chapter.lesson.store');
        Route::get('course-chapter/lesson/edit', [CourseContentController::class, 'lessonEdit'])->name('course-chapter.lesson.edit');

        Route::post('course-chapter/lesson/update', [CourseContentController::class, 'lessonUpdate'])->name('course-chapter.lesson.update');
        Route::delete('course-chapter/lesson/{chapter_item_id}/destroy', [CourseContentController::class, 'chapterLessonDestroy'])->name('course-chapter.lesson.destroy');
        Route::post('course-chapter/lesson/sorting/{chapter_id}', [CourseContentController::class, 'sortLessons'])->name('course-chapter.lesson.sorting');

        Route::get('course-chapter/quiz-question/create/{quiz_id}', [CourseContentController::class, 'createQuizQuestion'])->name('course-chapter.quiz-question.create');
        Route::post('course-chapter/quiz-question/create/{quiz_id}', [CourseContentController::class, 'storeQuizQuestion'])->name('course-chapter.quiz-question.store');
        Route::get('course-chapter/quiz-question/edit/{question_id}', [CourseContentController::class, 'editQuizQuestion'])->name('course-chapter quiz-question.edit');
        Route::put('course-chapter/quiz-question/update/{question_id}', [CourseContentController::class, 'updateQuizQuestion'])->name('course-chapter.quiz-question.update');
        Route::delete('course-chapter/quiz-question/delete/{question_id}', [CourseContentController::class, 'destroyQuizQuestion'])->name('course-chapter.quiz-question.destroy');
        Route::get('course-delete-request/{course_id}', [InstructorCourseController::class, 'showDeleteRequest'])->name('course.delete-request.show');
        Route::post('course-delete-request', [InstructorCourseController::class, 'sendDeleteRequest'])->name('course.send-delete-request');

        /** payout routes */
        Route::get('payout', [InstructorPayoutController::class, 'index'])->name('payout.index');
        Route::get('payout/create', [InstructorPayoutController::class, 'create'])->name('payout.create');
        Route::post('payout/create', [InstructorPayoutController::class, 'store'])->name('payout.store');
        Route::delete('payout/delete/{id}', [InstructorPayoutController::class, 'destroy'])->name('payout.destroy');

        /** announcement routes */
        Route::resource('announcements', InstructorAnnouncementController::class);

        /** my sales routes */
        Route::get('my-sells', [InstructorDashboardController::class, 'mySells'])->name('my-sells.index');
        /** lessons qna routes */
        Route::get('lesson-question', [InstructorLessonQnaController::class, 'index'])->name('lesson-questions.index');
        Route::post('lesson-question/{id}', [InstructorLessonQnaController::class, 'createReply'])->name('lesson-question.reply');
        Route::delete('lesson-question/destroy/{id}', [InstructorLessonQnaController::class, 'destroyQuestion'])->name('lesson-question.destroy');
        Route::delete('lesson-question/reply/destroy/{id}', [InstructorLessonQnaController::class, 'destroyReply'])->name('lesson-reply.destroy');
        Route::put('lesson-question/seen-update/{id}', [InstructorLessonQnaController::class, 'markAsReadUnread'])->name('lesson-question.seen-update');

        Route::post('cloud/store', [CloudStorageController::class, 'store'])->name('cloud.store');
    });

    Route::group(['middleware' => ['auth', 'verified']], function () {
        /** checkout routes */
        Route::get('checkout', [CheckOutController::class, 'index'])->name('checkout.index');

        /**payment related route start */
        Route::get('payment', [PaymentController::class, 'payment'])->name('payment');
        Route::post('pay-via-stripe', [PaymentController::class, 'pay_via_stripe'])->name('pay-via-stripe');
        Route::get('pay-via-paypal', [PaymentController::class, 'pay_via_paypal'])->name('pay-via-paypal');
        Route::post('pay-via-bank', [PaymentController::class, 'pay_via_bank'])->name('pay-via-bank');
        Route::post('pay-via-razorpay', [PaymentController::class, 'pay_via_razorpay'])->name('pay-via-razorpay');
        Route::get('pay-via-mollie', [PaymentController::class, 'pay_via_mollie'])->name('pay-via-mollie');
        Route::get('pay-via-instamojo', [PaymentController::class, 'pay_via_instamojo'])->name('pay-via-instamojo');
        Route::post('pay-via-flutterwave', [PaymentController::class, 'pay_via_flutterwave'])->name('pay-via-flutterwave');
        Route::post('pay-via-paystack', [PaymentController::class, 'pay_via_paystack'])->name('pay-via-paystack');
        Route::post('pay-via-bank', [PaymentController::class, 'pay_via_bank'])->name('pay-via-bank');
        Route::post('pay-via-free-gateway', [PaymentController::class, 'pay_via_free_gateway'])->name('pay-via-free-gateway');
        Route::get('/payment-addon-success', [PaymentController::class, 'payment_addon_success'])->name('payment-addon-success');
        Route::get('/payment-addon-faild', [PaymentController::class, 'payment_addon_faild'])->name('payment-addon-faild');
        Route::get('order-completed', [PaymentController::class, 'order_success'])->name('order-success');
        Route::get('order-fail', [PaymentController::class, 'order_fail'])->name('order-fail');

        Route::post('tinymce-upload-image', [TinymceImageUploadController::class, 'upload']);
        Route::delete('tinymce-delete-image', [TinymceImageUploadController::class, 'destroy']);
    });
});

//maintenance mode route
Route::get('/maintenance-mode', function () {
    $setting = Illuminate\Support\Facades\Cache::get('setting', null);
    if (!$setting?->maintenance_mode) {
        return redirect()->route('home');
    }

    return view('global.maintenance');
})->name('maintenance.mode');

// Web Route to run Myskool International Seeder without SSH / artisan access
Route::get('/seed-myskool-data', function () {
    try {
        $seeder = new \Database\Seeders\MyskoolInternationalDataSeeder();
        $seeder->run();

        $school = \App\Models\User::where('email', 'myskool.international@myskool.club')->first();
        $teacher = \App\Models\User::where('email', 'saraswathi@myskool.club')->first();
        $student = \App\Models\User::where('email', 'rahul@myskool.club')->first();

        $html = "
        <!DOCTYPE html>
        <html>
        <head>
            <title>Myskool Data Seeder — Skillvation</title>
            <meta name='viewport' content='width=device-width, initial-scale=1'>
            <style>
                body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #0f172a; color: #f8fafc; padding: 40px 20px; line-height: 1.6; }
                .container { max-width: 800px; margin: 0 auto; background: #1e293b; border-radius: 16px; padding: 32px; box-shadow: 0 10px 25px rgba(0,0,0,0.4); border: 1px solid #334155; }
                h1 { color: #38bdf8; margin-top: 0; font-size: 26px; }
                .badge { display: inline-block; padding: 6px 14px; border-radius: 9999px; font-weight: bold; font-size: 13px; background: #059669; color: #fff; margin-bottom: 20px; }
                table { width: 100%; border-collapse: collapse; margin: 20px 0; background: #0f172a; border-radius: 10px; overflow: hidden; }
                th, td { padding: 12px 16px; text-align: left; border-bottom: 1px solid #334155; }
                th { background: #1e293b; color: #94a3b8; font-size: 13px; text-transform: uppercase; }
                .btn { display: inline-block; background: #2563eb; color: #fff; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: bold; margin-top: 20px; }
                .btn:hover { background: #1d4ed8; }
                ul { padding-left: 20px; }
                li { margin-bottom: 6px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <span class='badge'>✓ SEEDING COMPLETED SUCCESSFULLY</span>
                <h1>Myskool International & Scenarios Ready</h1>
                <p>All institutional accounts, purchases, course assignments, assessments, and shop orders are now fully seeded and linked in the database.</p>

                <h3>Login Accounts & Credentials</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Role</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Password</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>School</strong></td>
                            <td>" . htmlspecialchars($school?->name ?? 'Myskool International') . "</td>
                            <td><code>myskool.international@myskool.club</code></td>
                            <td><code>Password123!</code></td>
                        </tr>
                        <tr>
                            <td><strong>Teacher</strong></td>
                            <td>" . htmlspecialchars($teacher?->name ?? 'Saraswathi') . "</td>
                            <td><code>saraswathi@myskool.club</code></td>
                            <td><code>Password123!</code></td>
                        </tr>
                        <tr>
                            <td><strong>Student</strong></td>
                            <td>" . htmlspecialchars($student?->name ?? 'Rahul') . "</td>
                            <td><code>rahul@myskool.club</code></td>
                            <td><code>Password123!</code></td>
                        </tr>
                    </tbody>
                </table>

                <h3>Purchased & Assigned Items:</h3>
                <ul>
                    <li><strong>SV Lab:</strong> Skillvation Lab with Infrastructure (ID: 46)</li>
                    <li><strong>CAMPS:</strong> Complete Programme (Grades 1 to 5) (ID: 47)</li>
                    <li><strong>U4T:</strong> Upskill 4 Teacher Professional Development (ID: 48)</li>
                    <li><strong>S2S:</strong> Skill 2 Skool Institutional Framework (ID: 49)</li>
                    <li><strong>Integrate My Curriculum:</strong> 1000 Credits (Publisher: Elif) (ID: 50)</li>
                    <li><strong>Create My Curriculum:</strong> 1000 Credits (Grade 6, NCERT) (ID: 51)</li>
                    <li><strong>Assignments:</strong> All 21 courses assigned to Saraswathi; 11 STEM courses assigned to Rahul.</li>
                    <li><strong>Assessments:</strong> Teacher Assessment (Quiz 495) & Student Self-Assessment recorded.</li>
                    <li><strong>Shop Order:</strong> SkillBox STEM Robotic Starter Kit ordered for Rahul.</li>
                </ul>

                <a href='" . url('/login') . "' class='btn'>Go to Login Page &rarr;</a>
            </div>
        </body>
        </html>
        ";

        return response($html);
    } catch (\Throwable $e) {
        return response("<pre style='padding:25px;background:#1e293b;color:#f87171;font-family:monospace;font-size:15px;'>Seeding Error: " . htmlspecialchars($e->getMessage()) . "\n\n" . htmlspecialchars($e->getTraceAsString()) . "</pre>", 500);
    }
});

require __DIR__ . '/auth.php';

require __DIR__ . '/admin.php';

