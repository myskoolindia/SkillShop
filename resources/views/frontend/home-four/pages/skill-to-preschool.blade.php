@extends('frontend.home-four.layouts.master')

@section('meta_title', 'Skill to Preskool — ' . config('app.name', 'Skillvation'))
@section('meta_description', 'Empowering preschools through structured skill education. Activity-based curriculum, teacher manuals, ready-to-use materials, LMS with 300+ activities, and 7000+ worksheets.')

@push('styles')
<style>
  .preskool-page {
    background-color: #ffffff;
    overflow-x: hidden;
  }

  .preskool-heading-bg {
    background-image: url('{{ asset('designs/img/preskool/heading-bg.png') }}');
    background-size: contain;
    background-position: top left;
    background-repeat: no-repeat;
  }

  .preskool-connecting-wire {
    background-image: url('{{ asset('designs/img/preskool/connecting-wire.png') }}');
    background-size: 70%;
    background-position: center;
    background-repeat: no-repeat;
  }

  .preskool-triangle {
    clip-path: polygon(100% 100%, 0% 100%, 50% 0%);
    transform: rotate(160deg);
  }

  .preskool-card-hover {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .preskool-card-hover:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px -8px rgba(15, 23, 42, 0.12);
  }

  @keyframes preskoolFadeUp {
    from {
      opacity: 0;
      transform: translateY(14px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .preskool-fade-up {
    animation: preskoolFadeUp 0.55s ease-out both;
  }
</style>
@endpush

@section('contents')
<div class="preskool-page text-slate-800">
  <div class="max-w-[1536px] mx-auto px-4 sm:px-8 lg:px-14">

    <!-- =========================================================
         SECTION 1: HERO BANNER
    ========================================================= -->
    <section class="relative py-8 md:py-14 min-h-[auto] md:min-h-[420px] flex items-center">
      <!-- Decorative Shapes (sm+) -->
      <span aria-hidden="true" class="hidden sm:block absolute w-[22px] h-[22px] md:w-[30px] md:h-[30px] lg:w-[36px] lg:h-[36px] rounded-full border-[3px] border-[#FAC584] top-4 md:top-5 right-[70px] md:right-[28%] lg:right-[30%] pointer-events-none"></span>
      <span aria-hidden="true" class="hidden sm:block absolute w-[22px] h-[22px] md:w-[30px] md:h-[30px] lg:w-[36px] lg:h-[36px] rounded-full border-[3px] border-[#87CEEB] top-14 md:top-[72px] lg:top-[75px] right-[40px] md:right-[40%] lg:right-[42%] pointer-events-none"></span>
      <span aria-hidden="true" class="hidden sm:block absolute w-[22px] h-[22px] md:w-[30px] md:h-[30px] lg:w-[36px] lg:h-[36px] rounded-full border-[3px] border-[#FAC584] top-[100px] md:top-[124px] lg:top-[130px] right-[10px] md:right-[52%] lg:right-[54%] pointer-events-none"></span>
      <span aria-hidden="true" class="hidden sm:block absolute w-[24px] h-[24px] md:w-[30px] md:h-[30px] lg:w-[36px] lg:h-[36px] bg-[#87CEEB] top-9 md:top-11 lg:top-[50px] right-1.5 md:right-[1%] lg:right-[2%] preskool-triangle pointer-events-none z-10"></span>

      <div class="grid grid-cols-1 md:grid-cols-12 gap-6 lg:gap-10 items-center w-full relative z-10">
        <!-- Left Copy -->
        <div class="md:col-span-7 md:pl-8 space-y-4 preskool-fade-up">
          <div class="relative inline-flex items-center gap-2 w-fit">
            <span aria-hidden="true" class="absolute left-0 w-7 h-7 rounded-full bg-[#87CEEB] z-0"></span>
            <p class="relative z-10 pl-2.5 text-sm font-medium text-[#0D0D0D] m-0">
              About Skill to Preskool !!
            </p>
          </div>

          <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-bold text-slate-900 leading-tight">
            Empowering <span class="text-[#DC143C]">Preschools</span> Through Structured Skill Education
          </h1>

          <p class="text-sm sm:text-[15px] leading-relaxed text-[#6E6E6E]">
            At Pedaskills, we help preschools move beyond routine classroom activities and create meaningful early learning experiences focused on holistic skill development. Our activity-based curriculum is carefully designed to nurture essential developmental skills in preschoolers while making classroom execution easy, organized, and effective for teachers.
          </p>

          <p class="text-sm sm:text-[15px] leading-relaxed text-[#6E6E6E]">
            We provide a complete ecosystem that includes structured planners, activity manuals, ready-to-use materials, digital learning resources, worksheets, and parent engagement tools — enabling schools to focus more on children and less on preparation.
          </p>

          <div class="pt-2 flex flex-wrap items-center gap-3">
            <a href="#course-list" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#DC143C] hover:bg-[#b81031] text-white text-sm font-semibold shadow-sm transition-all active:scale-95">
              <span>Explore Courses</span>
              <i class="fa-solid fa-arrow-down text-xs"></i>
            </a>
            <a href="#partner-enquiry" class="inline-flex items-center gap-2 px-6 py-3 rounded-full border border-slate-300 bg-white hover:border-[#DC143C] hover:text-[#DC143C] text-slate-700 text-sm font-semibold transition-all">
              <span>Partner With Us</span>
              <i class="fa-regular fa-paper-plane text-xs"></i>
            </a>
          </div>
        </div>

        <!-- Right Visual -->
        <div class="md:col-span-5 flex justify-center md:justify-end">
          <img
            src="{{ asset('designs/img/preskool/hero.png') }}"
            alt="Skill to Preskool Learning Kit"
            class="w-full max-w-lg aspect-video object-contain min-h-[180px] sm:min-h-[220px] md:min-h-[300px]"
          />
        </div>
      </div>
    </section>

    <!-- =========================================================
         SECTION 2: THE POWER OF EARLY LEARNING
    ========================================================= -->
    <section class="preskool-heading-bg pt-8 sm:pt-12 md:pt-20 pb-8">
      <div class="text-center max-w-4xl mx-auto">
        <p class="text-sm font-semibold text-[#DC143C] mb-2">The Power of Early Learning</p>
        <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-bold text-slate-900 mb-5">
          Why Skill Education in Early Childhood Matters
        </h2>
        <p class="text-sm sm:text-[15px] text-[#6E6E6E] leading-relaxed mb-7 px-1 sm:px-4">
          The preschool years are the foundation of a child's future learning, behavior, communication, creativity, and confidence. Children learn best through hands-on experiences, exploration, movement, play, and guided interaction. A strong skill-based curriculum helps develop:
        </p>
      </div>

      @php
        $earlyLearningFeatures = [
          'Social and emotional development',
          'Creativity and problem-solving',
          'Observation and concentration',
          'Cognitive abilities',
          'Fine and gross motor skills',
          'Language and communication',
          'Independence and confidence',
        ];
      @endphp

      <div class="flex flex-wrap justify-center items-center gap-3 sm:gap-4 max-w-[1200px] mx-auto px-2 sm:px-0">
        @foreach($earlyLearningFeatures as $feature)
          <div class="flex items-center justify-start sm:justify-center gap-2.5 px-2 sm:px-4 py-1.5 w-full sm:w-[45%] md:w-[30%] text-left sm:text-center">
            <i class="fa-solid fa-star text-[#DC143C] text-sm flex-shrink-0"></i>
            <span class="text-sm text-[#6E6E6E]">{{ $feature }}</span>
          </div>
        @endforeach
      </div>

      <p class="text-center text-sm text-[#6E6E6E] mt-7 px-2 sm:px-4">
        Our curriculum ensures that every activity has a developmental purpose and measurable learning outcome
      </p>
    </section>

    <!-- =========================================================
         SECTION 3: BUILDING STRONG FOUNDATIONS
    ========================================================= -->
    <section class="relative pt-8 md:pt-12 pb-6">
      <span aria-hidden="true" class="hidden sm:block absolute w-9 h-9 rounded-full border-[3px] border-[#FAC584] top-1 right-2.5 md:right-[10%] pointer-events-none"></span>
      <span aria-hidden="true" class="hidden sm:block absolute w-9 h-9 rounded-full border-[3px] border-[#87CEEB] top-12 left-[5%] pointer-events-none"></span>

      <div class="text-center max-w-4xl mx-auto">
        <p class="text-sm font-semibold text-[#DC143C] mb-2">Building Strong Foundations</p>
        <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-bold text-slate-900 mb-4">
          Why is preschool the first big step?
        </h2>
        <p class="text-sm sm:text-[15px] text-[#6E6E6E] leading-relaxed max-w-3xl mx-auto">
          Early childhood is the most critical window for brain development. Every experience shapes how children think, feel, and relate to the world around them.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-12 gap-6 lg:gap-8 items-center mt-6 md:mt-10">
        <!-- Left Photo Collage -->
        <div class="md:col-span-7">
          <div class="grid grid-cols-12 gap-3 relative min-h-[260px] sm:min-h-[340px] md:min-h-[420px]">
            <div class="col-span-5">
              <img
                src="{{ asset('designs/img/preskool/material-photo.jpeg') }}"
                alt="Classroom activity materials"
                class="w-full h-[260px] sm:h-[360px] md:h-[420px] object-cover rounded-xl shadow-sm"
              />
            </div>
            <div class="col-span-7 relative min-h-[260px] sm:min-h-[360px] md:min-h-[420px]">
              <img
                src="{{ asset('designs/img/preskool/teacher-support.jpeg') }}"
                alt="Complete teacher support system"
                class="absolute top-0 right-0 md:right-5 w-[90%] h-[135px] sm:h-[175px] md:h-[200px] object-cover rounded-xl shadow-md z-10"
              />
              <span aria-hidden="true" class="hidden sm:block absolute w-7 h-7 rounded-full border-[3px] border-[#87CEEB] top-1/2 -translate-y-1/2 left-[4%] z-20 pointer-events-none"></span>
              <span aria-hidden="true" class="hidden sm:block absolute w-7 h-7 rounded-full border-[3px] border-[#FAC584] bottom-1 left-[12%] z-20 pointer-events-none"></span>
              <img
                src="{{ asset('designs/img/preskool/activity-curriculum.jpeg') }}"
                alt="Comprehensive activity curriculum"
                class="absolute bottom-0 right-0 md:right-5 w-[80%] sm:w-[75%] md:w-[70%] h-[120px] sm:h-[160px] md:h-[185px] object-cover rounded-xl shadow-sm z-0"
              />
            </div>
          </div>
        </div>

        <!-- Right Points -->
        <div class="md:col-span-5 space-y-5 mt-4 md:mt-0">
          <div>
            <h3 class="text-base font-bold text-[#0D0D0D] mb-1.5">Comprehensive Activity Curriculum</h3>
            <p class="text-sm text-[#606060] leading-relaxed">
              Our curriculum helps schools deliver: Age-appropriate learning experiences, Activity-based education, Skill-focused classroom engagement, Consistent developmental tracking, and Easy classroom implementation.
            </p>
          </div>
          <div>
            <h3 class="text-base font-bold text-[#0D0D0D] mb-1.5">Complete Teacher Support System</h3>
            <p class="text-sm text-[#606060] leading-relaxed">
              We provide a detailed hardcopy manual and planner containing: 60 carefully curated classroom activities, Step-by-step execution guidance, Learning objectives, Required materials, Skill mapping, and Observation and assessment support.
            </p>
          </div>
          <div>
            <h3 class="text-base font-bold text-[#0D0D0D] mb-1.5">Ready-to-Use Activity Materials</h3>
            <p class="text-sm text-[#606060] leading-relaxed">
              All required activity materials are provided to ensure smooth classroom implementation. Teachers no longer need to spend hours sourcing or preparing resources separately. This creates better classroom consistency, hassle-free activity execution, improved learning outcomes, and more engagement for children.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================================================
         SECTION 4: LMS ACCESS & 7000+ WORKSHEETS
    ========================================================= -->
    <section class="pt-8 md:pt-12 pb-6">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-6 lg:gap-8 items-center">
        <!-- Left Points (order-2 on mobile, order-1 on md+) -->
        <div class="md:col-span-5 order-2 md:order-1 space-y-5">
          <div>
            <h3 class="text-base font-bold text-[#0D0D0D] mb-1.5">LMS Access With 300+ Activities</h3>
            <p class="text-sm text-[#606060] leading-relaxed">
              Schools receive access to our Learning Management System (LMS), which includes 300+ additional activities, theme-based learning ideas, skill-wise activity categorization, easy activity selection, and continuous teaching support. This gives teachers flexibility to choose activities based on classroom needs, child learning levels, themes and occasions, and specific developmental goals.
            </p>
          </div>
          <div class="relative">
            <span aria-hidden="true" class="hidden sm:block absolute w-9 h-9 rounded-full border-[3px] border-[#FAC584] right-[1%] top-0 pointer-events-none"></span>
            <h3 class="text-base font-bold text-[#0D0D0D] mb-1.5">7000+ Worksheets for Reinforcement</h3>
            <p class="text-sm text-[#606060] leading-relaxed">
              Our extensive worksheet bank supports practice and reinforcement, skill assessment, home engagement, and independent learning. Worksheets are designed to strengthen pre-writing skills, logical thinking, visual discrimination, numeracy, literacy readiness, and fine motor coordination.
            </p>
          </div>
        </div>

        <!-- Right Photo Collage (order-1 on mobile, order-2 on md+) -->
        <div class="md:col-span-7 order-1 md:order-2">
          <div class="grid grid-cols-12 gap-3 relative min-h-[280px] sm:min-h-[340px] md:min-h-[420px]">
            <div class="col-span-7 relative min-h-[280px] sm:min-h-[340px] md:min-h-[420px]">
              <img
                src="{{ asset('designs/img/preskool/lms-access.jpeg') }}"
                alt="LMS Access with 300+ activities"
                class="absolute top-0 right-0 md:right-2.5 w-[75%] sm:w-[70%] h-[130px] sm:h-[160px] md:h-[200px] object-cover rounded-xl shadow-md z-10"
              />
              <span aria-hidden="true" class="hidden sm:block absolute w-7 h-7 rounded-full border-[3px] border-[#87CEEB] top-[40%] left-[6%] z-20 pointer-events-none"></span>
              <img
                src="{{ asset('designs/img/preskool/coffee-book.jpeg') }}"
                alt="Parent awareness coffee table book"
                class="absolute bottom-2.5 left-0 md:left-2.5 w-[95%] h-[130px] sm:h-[160px] md:h-[200px] object-cover rounded-xl shadow-sm"
              />
            </div>
            <div class="col-span-5">
              <img
                src="{{ asset('designs/img/preskool/activity.jpeg') }}"
                alt="Hands-on preschool classroom activity"
                class="w-full h-[280px] sm:h-[340px] md:h-[420px] object-cover rounded-xl shadow-sm"
              />
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================================================
         SECTION 5: PARENT AWARENESS & CERTIFICATE OF ASSOCIATION
    ========================================================= -->
    <section class="pt-6 md:pt-10 pb-8">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-6 lg:gap-10 items-center">
        <div class="md:col-span-6">
          <img
            src="{{ asset('designs/img/preskool/certificate.jpeg') }}"
            alt="Pedaskills Certificate of Association"
            class="w-full rounded-xl object-cover shadow-sm"
          />
        </div>

        <div class="md:col-span-5 md:mx-auto space-y-6">
          <div>
            <h3 class="text-base font-bold text-[#0D0D0D] mb-1.5">Parent Awareness Coffee Table Book</h3>
            <div class="relative">
              <span aria-hidden="true" class="hidden sm:block absolute w-9 h-9 rounded-full border-[3px] border-[#FAC584] top-[4%] -right-[8%] pointer-events-none"></span>
              <p class="text-sm text-[#606060] leading-relaxed">
                We also provide a beautifully designed coffee table book that helps parents understand the importance of skill education, how children learn during early years, why activity-based learning matters, developmental milestones in preschoolers, and the role of parents in early learning. This strengthens parent-school partnership and builds trust in the learning process.
              </p>
            </div>
          </div>

          <div>
            <h3 class="text-base font-bold text-[#0D0D0D] mb-1.5">Certificate of Association</h3>
            <p class="text-sm text-[#606060] leading-relaxed">
              Partner schools receive an official Certificate of Association, showcasing their commitment to quality skill-based early childhood education. This adds value to the school’s academic positioning and parent confidence.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================================================
         SECTION 6: COURSE LIST (DYNAMIC API)
    ========================================================= -->
    <section id="course-list" class="preskool-heading-bg pt-12 pb-10 scroll-mt-20">
      <div class="text-center mb-8">
        <p class="text-sm font-semibold text-[#DC143C] mb-1">Our Learning Resources</p>
        <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-bold text-slate-900">Course List</h2>
      </div>

      <!-- Search Bar -->
      <div class="max-w-md mb-6">
        <div class="relative">
          <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
          <input
            type="text"
            id="preskool-course-search"
            placeholder="Search for Courses..."
            aria-label="Search for Preschool Courses"
            class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#DC143C] focus:ring-2 focus:ring-[#DC143C]/15 transition"
          />
          <button
            type="button"
            id="preskool-search-clear"
            aria-label="Clear search"
            class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-sm"
          >
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
      </div>

      <!-- Loading Skeleton -->
      <div id="preskool-courses-loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
        @for($i = 0; $i < 3; $i++)
          <div class="rounded-[15px] border border-[#E7E7E7] p-4 animate-pulse bg-white">
            <div class="w-full h-[220px] bg-slate-200 rounded-[12px] mb-4"></div>
            <div class="flex justify-between items-center mb-2">
              <div class="h-5 bg-slate-200 rounded w-2/3"></div>
              <div class="h-5 bg-slate-200 rounded w-16"></div>
            </div>
            <div class="h-3.5 bg-slate-200 rounded w-full mb-1.5"></div>
            <div class="h-3.5 bg-slate-200 rounded w-4/5"></div>
          </div>
        @endfor
      </div>

      <!-- Error State -->
      <div id="preskool-courses-error" class="hidden max-w-xl mx-auto bg-red-50 border border-red-200 rounded-2xl p-6 text-center my-6">
        <i class="fa-solid fa-triangle-exclamation text-2xl text-[#DC143C] mb-2"></i>
        <p class="text-sm font-medium text-slate-700 mb-3" id="preskool-courses-error-msg">
          Unable to load courses at the moment.
        </p>
        <button type="button" id="preskool-courses-retry" class="px-5 py-2 rounded-full bg-[#DC143C] hover:bg-[#b81031] text-white text-xs font-semibold transition">
          Retry
        </button>
      </div>

      <!-- Empty State -->
      <div id="preskool-courses-empty" class="hidden text-center py-12">
        <i class="fa-solid fa-book-open text-5xl text-slate-300 mb-3"></i>
        <h3 class="text-lg font-semibold text-slate-800">No Course Found</h3>
        <p class="text-sm text-slate-500 mt-1">There are currently no courses matching your search. Please check back later.</p>
      </div>

      <!-- Courses Grid -->
      <div id="preskool-courses-grid" class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8"></div>
    </section>

    <!-- =========================================================
         SECTION 6B: TRY IT BEFORE YOU BUY
    ========================================================= -->
    <section id="try-before-buy" class="preskool-heading-bg pt-12 pb-10 scroll-mt-20">
      <div class="text-center mb-8">
        <p class="text-sm font-semibold text-[#DC143C] mb-1">Preview Our Curriculum</p>
        <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-bold text-slate-900">Try it Before you buy (Sample Box)</h2>
        <p class="text-sm sm:text-[15px] text-[#6E6E6E] max-w-2xl mx-auto mt-2">
          Explore sample preschool courses and activity modules before enrolling.
        </p>
      </div>

      <!-- Loading Skeleton -->
      <div id="preskool-try-loading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
        @for($i = 0; $i < 3; $i++)
          <div class="rounded-[15px] border border-[#E7E7E7] p-4 animate-pulse bg-white">
            <div class="w-full h-[200px] bg-slate-200 rounded-[12px] mb-4"></div>
            <div class="h-5 bg-slate-200 rounded w-2/3 mb-2"></div>
            <div class="h-3.5 bg-slate-200 rounded w-full mb-1.5"></div>
            <div class="h-3.5 bg-slate-200 rounded w-4/5"></div>
          </div>
        @endfor
      </div>

      <!-- Empty State -->
      <div id="preskool-try-empty" class="hidden text-center py-8">
        <p class="text-sm text-slate-500">Sample courses will appear here shortly.</p>
      </div>

      <!-- Try Before You Buy Courses Grid -->
      <div id="preskool-try-grid" class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8"></div>
    </section>

    <!-- =========================================================
         SECTION 7: BENEFITS FOR PRESCHOOLS
    ========================================================= -->
    <section class="preskool-heading-bg pt-12 pb-8">
      <div class="text-center max-w-3xl mx-auto mb-10">
        <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-bold text-slate-900 mb-2">Benefits for Preschools</h2>
        <p class="text-sm sm:text-[15px] text-[#6E6E6E]">
          We believe preschool education should not be limited to rote learning or worksheet completion
        </p>
      </div>

      <div class="relative grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Connecting Wire Background (md+) -->
        <div aria-hidden="true" class="hidden md:block preskool-connecting-wire absolute inset-0 pointer-events-none z-0"></div>

        <!-- Left Blue Card Group -->
        <div class="relative z-10 bg-[#E2F3FD] rounded-2xl p-6 sm:p-8 md:pb-0 overflow-hidden grid grid-cols-1 sm:grid-cols-2 gap-6 items-start">
          <!-- For Children -->
          <div class="flex flex-col">
            <div class="h-[200px] rounded-t-[15px] overflow-hidden bg-white">
              <img src="{{ asset('designs/img/preskool/benefit-children.png') }}" alt="Benefits for Children" class="w-full h-full object-cover" />
            </div>
            <div class="bg-[#DE8B46] rounded-b-[15px] px-4 py-3">
              <h3 class="text-base font-semibold text-white">For Children</h3>
            </div>
            <ul class="mt-4 space-y-1.5 text-sm text-slate-700 font-light">
              <li>Holistic skill development</li>
              <li>Engaging learning experiences</li>
              <li>Improved confidence and independence</li>
              <li>Better school readiness</li>
              <li>Joyful learning environment</li>
            </ul>
          </div>

          <!-- Decorative Frame 2 -->
          <div class="hidden sm:flex justify-center items-center h-[200px]">
            <img src="{{ asset('designs/img/preskool/frame2.png') }}" alt="" class="w-1/2 max-w-full h-auto" />
          </div>

          <!-- Decorative Frame 1 -->
          <div class="hidden sm:flex justify-center items-center h-[200px]">
            <img src="{{ asset('designs/img/preskool/frame1.png') }}" alt="" class="w-1/2 max-w-full h-auto" />
          </div>

          <!-- For Preschools & Academies -->
          <div class="flex flex-col md:-translate-y-12">
            <div class="h-[200px] rounded-t-[15px] overflow-hidden bg-white">
              <img src="{{ asset('designs/img/preskool/benefit-preschools.png') }}" alt="Benefits for Preschools and Academies" class="w-full h-full object-cover" />
            </div>
            <div class="bg-[#9D972F] rounded-b-[15px] px-4 py-3">
              <h3 class="text-base font-semibold text-white">For Preschools &amp; Academies</h3>
            </div>
            <ul class="mt-4 space-y-1.5 text-sm text-slate-700 font-light">
              <li>Structured academic system</li>
              <li>Stronger curriculum positioning</li>
              <li>Enhanced parent trust</li>
              <li>Better learning outcomes</li>
              <li>Easy implementation framework</li>
            </ul>
          </div>
        </div>

        <!-- Right Peach Card Group -->
        <div class="relative z-10 bg-[#FBF1E8] rounded-2xl p-6 sm:p-8 md:pb-0 overflow-hidden grid grid-cols-1 sm:grid-cols-2 gap-6 items-start">
          <!-- Decorative Frame 1 -->
          <div class="hidden sm:flex justify-center items-center h-[200px]">
            <img src="{{ asset('designs/img/preskool/frame1.png') }}" alt="" class="w-1/2 max-w-full h-auto" />
          </div>

          <!-- For Teacher -->
          <div class="flex flex-col">
            <div class="h-[200px] rounded-t-[15px] overflow-hidden bg-white">
              <img src="{{ asset('designs/img/preskool/benefit-teacher.png') }}" alt="Benefits for Teacher" class="w-full h-full object-cover" />
            </div>
            <div class="bg-[#377EAC] rounded-b-[15px] px-4 py-3">
              <h3 class="text-base font-semibold text-white">For Teacher</h3>
            </div>
            <ul class="mt-4 space-y-1.5 text-sm text-slate-700 font-light">
              <li>Reduced preparation time</li>
              <li>Simplified activity execution</li>
              <li>Better classroom organization</li>
              <li>Continuous activity support</li>
              <li>Easy developmental monitoring</li>
            </ul>
          </div>

          <!-- For Parents -->
          <div class="flex flex-col md:-translate-y-12">
            <div class="h-[200px] rounded-t-[15px] overflow-hidden bg-white">
              <img src="{{ asset('designs/img/preskool/benefit-parents.png') }}" alt="Benefits for Parents" class="w-full h-full object-cover" />
            </div>
            <div class="bg-[#E6AA05] rounded-b-[15px] px-4 py-3">
              <h3 class="text-base font-semibold text-white">For Parents</h3>
            </div>
            <p class="mt-4 text-sm text-slate-700 font-light leading-relaxed">
              Stay connected with your child’s growth through engaging skill-based learning experiences. We help parents understand developmental milestones, encourage learning at home, and support every stage of early childhood development. Together, we build confident, happy, and successful learners.
            </p>
          </div>

          <!-- Decorative Frame 2 -->
          <div class="hidden sm:flex justify-center items-center h-[200px]">
            <img src="{{ asset('designs/img/preskool/frame2.png') }}" alt="" class="w-1/2 max-w-full h-auto" />
          </div>
        </div>
      </div>
    </section>

    <!-- =========================================================
         SECTION 8: LITTLE SKILLS BIG FUTURE — OUR APPROACH
    ========================================================= -->
    <section class="preskool-heading-bg pt-8 md:pt-16 pb-8">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-6 lg:gap-10 items-center">
        <div class="md:col-span-6">
          <img
            src="{{ asset('designs/img/preskool/approach.png') }}"
            alt="Little Skills Big Future — Our Approach"
            class="w-full h-[220px] sm:h-[340px] md:h-[380px] object-cover rounded-xl shadow-sm"
          />
        </div>

        <div class="md:col-span-5 md:mx-auto space-y-3">
          <p class="text-sm font-semibold text-[#DC143C]">Little Skills Big Future</p>
          <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Our Approach</h2>

          <div class="relative space-y-3">
            <span aria-hidden="true" class="hidden sm:block absolute w-9 h-9 rounded-full border-[3px] border-[#FAC584] top-[4%] -right-[8%] pointer-events-none"></span>

            <p class="text-sm text-[#606060] leading-relaxed">
              We believe preschool education should not be limited to rote learning or worksheet completion.
            </p>

            <div class="text-sm text-[#606060] space-y-1.5">
              <p class="font-medium text-slate-800">Our approach combines:</p>
              <ul class="space-y-1 pl-4 list-disc">
                <li>Play-based learning</li>
                <li>Experiential education</li>
                <li>Skill-focused activities</li>
                <li>Structured progression</li>
                <li>Child-centered teaching methodologies</li>
              </ul>
            </div>

            <p class="text-sm text-[#606060] leading-relaxed pt-1">
              Every activity is designed with purpose, progression, and measurable developmental outcomes
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- =========================================================
         SECTION 9: QUOTE CTA & PARTNER ENQUIRY FORM
    ========================================================= -->
    <section class="preskool-heading-bg pt-16 pb-10">
      <div class="relative text-center max-w-4xl mx-auto mb-12">
        <span aria-hidden="true" class="hidden sm:block absolute w-9 h-9 rounded-full border-[3px] border-[#FAC584] left-[6%] -bottom-6 pointer-events-none"></span>
        <h2 class="text-2xl sm:text-3xl font-semibold text-[#DC143C] leading-snug">
          Let’s build confident, capable, and creative young learners together
        </h2>
      </div>

      <!-- Partner / Demo Enquiry Card -->
      <div id="partner-enquiry" class="max-w-3xl mx-auto bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8 scroll-mt-24">
        <div class="text-center mb-6">
          <span class="inline-block px-3.5 py-1 rounded-full bg-[#FAEAEE] text-[#DC143C] text-xs font-bold uppercase tracking-wider mb-2">
            Partner With Pedaskills
          </span>
          <h3 class="text-xl sm:text-2xl font-bold text-slate-900">Request a Preschool Demo &amp; Curriculum Kit</h3>
          <p class="text-sm text-slate-500 mt-1">Share your preschool details and our academic team will get in touch with you.</p>
        </div>

        <div id="preskool-enquiry-success" class="hidden mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-start gap-2.5">
          <i class="fa-solid fa-circle-check text-emerald-600 mt-0.5"></i>
          <span id="preskool-enquiry-success-msg">Thank you! Our team will contact you within 24 hours.</span>
        </div>

        <div id="preskool-enquiry-error" class="hidden mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-[#DC143C] text-sm flex items-start gap-2.5">
          <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
          <span id="preskool-enquiry-error-msg">Please check the form fields and try again.</span>
        </div>

        <form id="preskool-enquiry-form" novalidate class="space-y-4">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="school_name" class="block text-xs font-semibold text-slate-700 mb-1">Preschool / Academy Name <span class="text-[#DC143C]">*</span></label>
              <input type="text" id="school_name" name="school_name" required placeholder="e.g. Little Sprouts Preschool" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#DC143C] focus:ring-2 focus:ring-[#DC143C]/15" />
              <p class="hidden text-xs text-[#DC143C] mt-1" data-error-for="school_name"></p>
            </div>
            <div>
              <label for="contact_name" class="block text-xs font-semibold text-slate-700 mb-1">Contact Person Name <span class="text-[#DC143C]">*</span></label>
              <input type="text" id="contact_name" name="contact_name" required placeholder="Your full name" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#DC143C] focus:ring-2 focus:ring-[#DC143C]/15" />
              <p class="hidden text-xs text-[#DC143C] mt-1" data-error-for="contact_name"></p>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email Address <span class="text-[#DC143C]">*</span></label>
              <input type="email" id="email" name="email" required placeholder="you@preschool.com" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#DC143C] focus:ring-2 focus:ring-[#DC143C]/15" />
              <p class="hidden text-xs text-[#DC143C] mt-1" data-error-for="email"></p>
            </div>
            <div>
              <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1">Phone / WhatsApp Number <span class="text-[#DC143C]">*</span></label>
              <input type="tel" id="phone" name="phone" required placeholder="+91 98765 43210" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#DC143C] focus:ring-2 focus:ring-[#DC143C]/15" />
              <p class="hidden text-xs text-[#DC143C] mt-1" data-error-for="phone"></p>
            </div>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label for="city" class="block text-xs font-semibold text-slate-700 mb-1">City</label>
              <input type="text" id="city" name="city" placeholder="e.g. Bengaluru" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#DC143C] focus:ring-2 focus:ring-[#DC143C]/15" />
            </div>
            <div>
              <label for="course_interest" class="block text-xs font-semibold text-slate-700 mb-1">Interested Program / Kit</label>
              <input type="text" id="course_interest" name="course_interest" placeholder="e.g. Nursery / LKG / UKG Activity Kit" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#DC143C] focus:ring-2 focus:ring-[#DC143C]/15" />
            </div>
          </div>

          <div>
            <label for="message" class="block text-xs font-semibold text-slate-700 mb-1">Message (Optional)</label>
            <textarea id="message" name="message" rows="3" placeholder="Tell us about your student strength or requirements..." class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#DC143C] focus:ring-2 focus:ring-[#DC143C]/15"></textarea>
          </div>

          <div class="text-center pt-2">
            <button
              type="submit"
              id="preskool-enquiry-submit"
              class="inline-flex items-center justify-center gap-2 px-8 py-3 rounded-full bg-[#DC143C] hover:bg-[#b81031] text-white text-sm font-semibold shadow-sm transition-all active:scale-95 disabled:opacity-60 disabled:cursor-not-allowed"
            >
              <span>Submit Enquiry</span>
              <i class="fa-solid fa-arrow-right text-xs"></i>
            </button>
          </div>
        </form>
      </div>
    </section>

  </div>
</div>

<!-- =========================================================
     COURSE DETAIL MODAL
========================================================= -->
<div id="preskool-course-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="preskool-modal-title">
  <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-slate-200 relative">
    <button
      type="button"
      id="preskool-modal-close"
      aria-label="Close course details"
      class="sticky top-3 float-right mr-3 mt-3 w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition z-10"
    >
      <i class="fa-solid fa-xmark"></i>
    </button>

    <div class="p-6 sm:p-8 space-y-5">
      <div class="w-full h-56 sm:h-64 rounded-xl overflow-hidden bg-slate-100">
        <img id="preskool-modal-img" src="" alt="" class="w-full h-full object-cover" />
      </div>

      <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
          <div class="flex flex-wrap items-center gap-2 mb-2">
            <span id="preskool-modal-age" class="hidden px-2.5 py-0.5 rounded-full bg-sky-50 text-sky-700 text-xs font-semibold"></span>
            <span id="preskool-modal-lms" class="hidden px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">LMS Included</span>
          </div>
          <h3 id="preskool-modal-title" class="text-xl sm:text-2xl font-bold text-slate-900"></h3>
        </div>
        <div class="text-xl font-extrabold text-[#DC143C]" id="preskool-modal-price"></div>
      </div>

      <p id="preskool-modal-desc" class="text-sm text-slate-600 leading-relaxed"></p>

      <div id="preskool-modal-outcomes-wrap" class="hidden">
        <h4 class="text-sm font-bold text-slate-900 mb-2">Key Learning Outcomes</h4>
        <ul id="preskool-modal-outcomes" class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-xs sm:text-sm text-slate-600"></ul>
      </div>

      <div class="pt-4 border-t border-slate-100 flex flex-wrap justify-end gap-3">
        <button type="button" id="preskool-modal-enquire" class="px-6 py-2.5 rounded-full bg-[#DC143C] hover:bg-[#b81031] text-white text-sm font-semibold transition">
          Enquire About This Course
        </button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const clubShopBaseUrl   = '{{ rtrim(url("/club-shop"), "/") }}';
  const defaultCategoryId = 23; // preskool kit
  const enquiryApiUrl     = '{{ route("api.preskool-enquiry") }}';
  const fallbackImg       = '{{ asset("designs/img/preskool/activity.jpeg") }}';

  const gridEl      = document.getElementById('preskool-courses-grid');
  const loadingEl   = document.getElementById('preskool-courses-loading');
  const errorEl     = document.getElementById('preskool-courses-error');
  const errorMsgEl  = document.getElementById('preskool-courses-error-msg');
  const emptyEl     = document.getElementById('preskool-courses-empty');
  const retryBtn    = document.getElementById('preskool-courses-retry');
  const searchInput = document.getElementById('preskool-course-search');
  const clearBtn    = document.getElementById('preskool-search-clear');

  const tryGridEl    = document.getElementById('preskool-try-grid');
  const tryLoadingEl = document.getElementById('preskool-try-loading');
  const tryEmptyEl   = document.getElementById('preskool-try-empty');

  const modalEl         = document.getElementById('preskool-course-modal');
  const modalCloseBtn   = document.getElementById('preskool-modal-close');
  const modalImg        = document.getElementById('preskool-modal-img');
  const modalTitle      = document.getElementById('preskool-modal-title');
  const modalPrice      = document.getElementById('preskool-modal-price');
  const modalAge        = document.getElementById('preskool-modal-age');
  const modalLms        = document.getElementById('preskool-modal-lms');
  const modalDesc       = document.getElementById('preskool-modal-desc');
  const modalOutWrap    = document.getElementById('preskool-modal-outcomes-wrap');
  const modalOutcomes   = document.getElementById('preskool-modal-outcomes');
  const modalEnquireBtn = document.getElementById('preskool-modal-enquire');

  let allCourses = [];
  let allTryCourses = [];
  let activeModalCourse = null;

  function escapeHtml(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function formatPrice(val, product = null) {
    if (product) {
      const rawPrice = Number(product.price || 0);
      const discounted = Number(product.price_discounted ?? rawPrice);
      const effective = discounted > 0 ? discounted : rawPrice;
      return '₹ ' + effective.toLocaleString('en-IN');
    }
    const num = Number(val || 0);
    return '₹ ' + num.toLocaleString('en-IN');
  }

  function getClubShopProductUrl(product) {
    return product.url || (product.slug ? `${clubShopBaseUrl}/${encodeURIComponent(product.slug)}` : '#');
  }

  function openCourseModal(course) {
    activeModalCourse = course;
    modalImg.src = course.image || fallbackImg;
    modalImg.alt = course.title || 'Preschool Course';
    modalImg.onerror = function () { this.onerror = null; this.src = fallbackImg; };

    modalTitle.textContent = course.title || 'Preschool Course';
    modalPrice.textContent = formatPrice(course.price, course);
    modalDesc.textContent  = course.short_description || course.description || course.tags || '';

    if (course.age_min && course.age_max) {
      modalAge.textContent = `Age ${course.age_min}–${course.age_max} Years`;
      modalAge.classList.remove('hidden');
    } else {
      modalAge.classList.add('hidden');
    }

    modalLms.classList.toggle('hidden', !course.lms);

    const outcomes = Array.isArray(course.learning_outcomes) ? course.learning_outcomes : [];
    if (outcomes.length > 0) {
      modalOutcomes.innerHTML = outcomes
        .map(o => `<li class="flex items-start gap-2"><i class="fa-solid fa-check text-[#DC143C] mt-1 text-xs"></i><span>${escapeHtml(o)}</span></li>`)
        .join('');
      modalOutWrap.classList.remove('hidden');
    } else {
      modalOutWrap.classList.add('hidden');
    }

    modalEl.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
  }

  function closeCourseModal() {
    modalEl.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
  }

  modalCloseBtn.addEventListener('click', closeCourseModal);
  modalEl.addEventListener('click', function (e) {
    if (e.target === modalEl) closeCourseModal();
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && !modalEl.classList.contains('hidden')) closeCourseModal();
  });

  modalEnquireBtn.addEventListener('click', function () {
    const interestInput = document.getElementById('course_interest');
    if (interestInput && activeModalCourse?.title) {
      interestInput.value = activeModalCourse.title;
    }
    closeCourseModal();
    document.getElementById('partner-enquiry')?.scrollIntoView({ behavior: 'smooth' });
  });

  function renderCourses(courses) {
    if (!courses.length) {
      gridEl.classList.add('hidden');
      emptyEl.classList.remove('hidden');
      return;
    }

    emptyEl.classList.add('hidden');
    gridEl.innerHTML = '';

    courses.forEach(course => {
      const detailUrl = getClubShopProductUrl(course);
      const card = document.createElement('a');
      card.href = detailUrl;
      card.className = 'preskool-card-hover rounded-[15px] border border-[#E7E7E7] bg-white p-4 flex flex-col gap-3 cursor-pointer h-full no-underline';

      const ageBadge = (course.age_min && course.age_max)
        ? `<span class="px-2.5 py-0.5 rounded-full bg-sky-50 text-sky-700 text-[11px] font-semibold">Age ${escapeHtml(course.age_min)}–${escapeHtml(course.age_max)} yrs</span>`
        : '';

      const lmsBadge = course.lms
        ? `<span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">LMS</span>`
        : '';

      const desc = course.short_description || course.description || course.tags || '';

      card.innerHTML = `
        <div class="w-full h-[220px] rounded-[12px] overflow-hidden bg-slate-100">
          <img src="${escapeHtml(course.image || fallbackImg)}" alt="${escapeHtml(course.title)}" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='${fallbackImg}';" />
        </div>
        <div class="flex items-start justify-between gap-3 pt-1">
          <h3 class="text-base font-semibold text-slate-900 leading-snug">${escapeHtml(course.title)}</h3>
          <span class="text-base font-bold text-[#DC143C] whitespace-nowrap">${formatPrice(course.price, course)}</span>
        </div>
        ${(ageBadge || lmsBadge) ? `<div class="flex flex-wrap items-center gap-1.5">${ageBadge}${lmsBadge}</div>` : ''}
        <p class="text-xs sm:text-sm text-[#6E6E6E] line-clamp-2 leading-relaxed flex-grow">${escapeHtml(desc)}</p>
        <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-[#DC143C]">
          <span>View Course &amp; Purchase</span>
          <i class="fa-solid fa-arrow-right"></i>
        </div>
      `;

      gridEl.appendChild(card);
    });

    gridEl.classList.remove('hidden');
  }

  function renderTryCourses(courses) {
    if (!tryGridEl || !tryLoadingEl || !tryEmptyEl) return;
    tryLoadingEl.classList.add('hidden');

    if (!courses.length) {
      tryGridEl.classList.add('hidden');
      tryEmptyEl.classList.remove('hidden');
      return;
    }

    tryEmptyEl.classList.add('hidden');
    tryGridEl.innerHTML = '';

    courses.forEach(course => {
      const detailUrl = getClubShopProductUrl(course);
      const card = document.createElement('div');
      card.className = 'preskool-card-hover rounded-[15px] border border-[#E7E7E7] bg-white p-4 flex flex-col gap-3 h-full';

      const ageBadge = (course.age_min && course.age_max)
        ? `<span class="px-2.5 py-0.5 rounded-full bg-sky-50 text-sky-700 text-[11px] font-semibold">Age ${escapeHtml(course.age_min)}–${escapeHtml(course.age_max)} yrs</span>`
        : '';

      const lmsBadge = course.lms
        ? `<span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-semibold">LMS</span>`
        : '';

      const desc = course.short_description || course.description || course.tags || '';

      card.innerHTML = `
        <div class="relative w-full h-[200px] rounded-[12px] overflow-hidden bg-slate-100">
          <img src="${escapeHtml(course.image || fallbackImg)}" alt="${escapeHtml(course.title)}" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='${fallbackImg}';" />
          <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-[#DC143C] text-white text-[11px] font-semibold shadow-sm">
            Try Before You Buy
          </span>
        </div>
        <div class="flex items-start justify-between gap-3 pt-1">
          <h3 class="text-base font-semibold text-slate-900 leading-snug">${escapeHtml(course.title)}</h3>
          <span class="text-base font-bold text-[#DC143C] whitespace-nowrap">${formatPrice(course.price, course)}</span>
        </div>
        ${(ageBadge || lmsBadge) ? `<div class="flex flex-wrap items-center gap-1.5">${ageBadge}${lmsBadge}</div>` : ''}
        <p class="text-xs sm:text-sm text-[#6E6E6E] line-clamp-2 leading-relaxed flex-grow">${escapeHtml(desc)}</p>
        <div class="pt-2 border-t border-slate-100 flex items-center justify-between gap-2">
          <button type="button" class="preskool-try-preview-btn px-3.5 py-1.5 rounded-full bg-[#DC143C]/10 hover:bg-[#DC143C] text-[#DC143C] hover:text-white text-xs font-semibold transition">
            <i class="fa-solid fa-play mr-1 text-[10px]"></i> Try Preview
          </button>
          <a href="${detailUrl}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-700 hover:text-[#DC143C] no-underline transition">
            <span>View Course</span>
            <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      `;

      const previewBtn = card.querySelector('.preskool-try-preview-btn');
      if (previewBtn) {
        previewBtn.addEventListener('click', function () {
          openCourseModal(course);
        });
      }

      tryGridEl.appendChild(card);
    });

    tryGridEl.classList.remove('hidden');
  }

  function applyFilter() {
    const q = (searchInput.value || '').trim().toLowerCase();
    clearBtn.classList.toggle('hidden', q.length === 0);
    const filtered = q
      ? allCourses.filter(c =>
          (c.title || '').toLowerCase().includes(q) ||
          (c.tags || '').toLowerCase().includes(q) ||
          (c.short_description || '').toLowerCase().includes(q) ||
          (c.description || '').toLowerCase().includes(q)
        )
      : allCourses;
    renderCourses(filtered);
  }

  async function resolvePreskoolKitCategoryId() {
    try {
      const catRes = await fetch(`${clubShopBaseUrl}/api/categories`, { headers: { Accept: 'application/json' } });
      if (catRes.ok) {
        const catJson = await catRes.json();
        const cats = Array.isArray(catJson?.data) ? catJson.data : [];
        const match = cats.find(c => {
          const name = String(c.name || '').trim().toLowerCase();
          const slug = String(c.slug || '').trim().toLowerCase();
          return name === 'preskool kit' || slug === 'preskool-kit';
        });
        if (match?.id) return match.id;
      }
    } catch (e) {
      // Fallback to defaultCategoryId
    }
    return defaultCategoryId;
  }

  async function loadCourses() {
    loadingEl.classList.remove('hidden');
    errorEl.classList.add('hidden');
    emptyEl.classList.add('hidden');
    gridEl.classList.add('hidden');

    try {
      const categoryId = await resolvePreskoolKitCategoryId();
      const res = await fetch(`${clubShopBaseUrl}/api/categories/${encodeURIComponent(categoryId)}/products?per_page=100`, {
        headers: { Accept: 'application/json' }
      });
      if (!res.ok) throw new Error('HTTP ' + res.status);
      const data = await res.json();
      const products = Array.isArray(data?.data) ? data.data : [];

      allCourses = products.filter(p => String(p.type ?? '').trim() === '0');
      allTryCourses = products.filter(p => String(p.type ?? '').trim() === '1');

      loadingEl.classList.add('hidden');
      applyFilter();
      renderTryCourses(allTryCourses);
    } catch (err) {
      loadingEl.classList.add('hidden');
      errorMsgEl.textContent = 'Unable to load preschool courses right now. Please try again.';
      errorEl.classList.remove('hidden');
      if (tryLoadingEl) tryLoadingEl.classList.add('hidden');
      if (tryEmptyEl) tryEmptyEl.classList.remove('hidden');
    }
  }

  searchInput.addEventListener('input', applyFilter);
  clearBtn.addEventListener('click', function () {
    searchInput.value = '';
    applyFilter();
    searchInput.focus();
  });
  retryBtn.addEventListener('click', loadCourses);
  loadCourses();

  // ---------------------------------------------------------
  // Enquiry Form Validation & Submission
  // ---------------------------------------------------------
  const form        = document.getElementById('preskool-enquiry-form');
  const submitBtn   = document.getElementById('preskool-enquiry-submit');
  const successBox  = document.getElementById('preskool-enquiry-success');
  const successMsg  = document.getElementById('preskool-enquiry-success-msg');
  const errorBox    = document.getElementById('preskool-enquiry-error');
  const errorBoxMsg = document.getElementById('preskool-enquiry-error-msg');

  function clearFieldErrors() {
    form.querySelectorAll('[data-error-for]').forEach(el => {
      el.textContent = '';
      el.classList.add('hidden');
    });
  }

  function showFieldError(field, message) {
    const el = form.querySelector(`[data-error-for="${field}"]`);
    if (el) {
      el.textContent = message;
      el.classList.remove('hidden');
    }
  }

  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    clearFieldErrors();
    successBox.classList.add('hidden');
    errorBox.classList.add('hidden');

    const payload = {
      school_name: form.school_name.value.trim(),
      contact_name: form.contact_name.value.trim(),
      email: form.email.value.trim(),
      phone: form.phone.value.trim(),
      city: form.city.value.trim(),
      course_interest: form.course_interest.value.trim(),
      message: form.message.value.trim(),
    };

    let hasError = false;
    if (payload.school_name.length < 2) {
      showFieldError('school_name', 'Please enter your preschool or academy name.');
      hasError = true;
    }
    if (payload.contact_name.length < 2) {
      showFieldError('contact_name', 'Please enter your name.');
      hasError = true;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(payload.email)) {
      showFieldError('email', 'Please enter a valid email address.');
      hasError = true;
    }
    if (payload.phone.replace(/\D/g, '').length < 7) {
      showFieldError('phone', 'Please enter a valid phone number.');
      hasError = true;
    }

    if (hasError) return;

    const originalHtml = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i><span>Submitting...</span>';

    try {
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
      const res = await fetch(enquiryApiUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrf,
        },
        body: JSON.stringify(payload),
      });

      const data = await res.json();
      if (!res.ok) {
        if (data.errors) {
          Object.entries(data.errors).forEach(([field, msgs]) => {
            showFieldError(field, Array.isArray(msgs) ? msgs[0] : msgs);
          });
        }
        throw new Error(data.message || 'Submission failed.');
      }

      successMsg.textContent = data.message || 'Thank you! Our team will contact you within 24 hours.';
      successBox.classList.remove('hidden');
      form.reset();
    } catch (err) {
      errorBoxMsg.textContent = err.message || 'Unable to submit enquiry. Please try again.';
      errorBox.classList.remove('hidden');
    } finally {
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalHtml;
    }
  });
});
</script>
@endpush

