@extends('frontend.home-four.layouts.master')

@php
  $courseId = $course['id'] ?? $id;
  $title = $course['title'] ?? ($course['course_name'] ?? 'Preschool Course');
  $shortDesc = $course['short_description'] ?? '';
  $price = (float) ($course['price'] ?? 0);
  $tax = (float) ($course['tax'] ?? 0);
  $taxType = (int) ($course['tax_type'] ?? 1); // 1 = inclusive, 2 = exclusive
  $shipping = (float) ($course['shipping_charges'] ?? 0);
  $image = $course['image'] ?? asset('designs/img/preskool/activity.jpeg');
  $ageMin = $course['age_min'] ?? null;
  $ageMax = $course['age_max'] ?? null;
  $hasLms = !empty($course['lms']);
  $courseOutcomes = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($course['learningoutcome'] ?? '')))));

  $reviews = ($localCourse && $localCourse->reviews) ? $localCourse->reviews : collect();
  $avgRating = $reviews->count() > 0 ? number_format($reviews->avg('rating'), 1) : '5.0';
@endphp

@section('meta_title', $title . ' — ' . config('app.name', 'Skillvation'))
@section('meta_description', Str::limit(strip_tags($shortDesc), 155))

@section('contents')
<div class="bg-white min-h-screen pb-16 pt-6">
  <div class="max-w-[1440px] mx-auto px-4 sm:px-8 lg:px-14">

    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-slate-500 mb-6">
      <a href="{{ route('home') }}" class="hover:text-[#DC143C] transition-colors">Home</a>
      <span>/</span>
      <a href="{{ route('skill2preschool') }}" class="hover:text-[#DC143C] transition-colors">Skill to Preschool</a>
      <span>/</span>
      <span class="text-slate-800 font-medium truncate max-w-xs sm:max-w-md">{{ $title }}</span>
    </nav>

    <!-- Top Cover Image -->
    <div class="w-full rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 mb-8 max-h-[420px]">
      <img
        src="{{ $image }}"
        alt="{{ $title }}"
        class="w-full h-[240px] sm:h-[340px] md:h-[400px] object-cover"
        onerror="this.onerror=null;this.src='{{ asset('designs/img/preskool/activity.jpeg') }}';"
      />
    </div>

    <!-- Main 2-Column Content + Sticky Purchase Card -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

      <!-- Left Column: Title, Badges, Milestones -->
      <div class="lg:col-span-8 space-y-6">
        <div>
          <div class="flex flex-wrap items-center gap-2 mb-3">
            @if($ageMin && $ageMax)
              <span class="px-3 py-1 rounded-full bg-sky-50 text-sky-700 text-xs font-semibold">
                Age {{ $ageMin }}–{{ $ageMax }} Years
              </span>
            @endif
            @if($hasLms)
              <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">
                LMS Included
              </span>
            @endif
          </div>

          <h1 class="text-2xl sm:text-3xl font-bold text-[#1A1A1A] leading-snug mb-3">
            {{ $title }}
          </h1>

          @if($shortDesc)
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
              {{ $shortDesc }}
            </p>
          @endif
        </div>

        <!-- Milestones Tabs -->
        @if(count($milestones) > 0)
          <div>
            <div class="flex flex-wrap gap-2 border-b border-slate-200 pb-3 mb-6" role="tablist" aria-label="Course Milestones">
              @foreach($milestones as $idx => $ms)
                <button
                  type="button"
                  role="tab"
                  aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                  data-milestone-tab="{{ $idx }}"
                  class="milestone-tab px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-all {{ $idx === 0 ? 'bg-[#DC143C] text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                >
                  {{ $ms['name'] ?? 'Milestone ' . ($idx + 1) }}
                </button>
              @endforeach
            </div>

            @foreach($milestones as $idx => $ms)
              @php
                $sessions = collect($ms['course_sprint'] ?? [])->flatMap(fn($s) => $s['course_sessions'] ?? [])->values();
                $msOutcomes = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($ms['learningOutcome'] ?? '')))));
              @endphp
              <div data-milestone-panel="{{ $idx }}" class="milestone-panel space-y-5 {{ $idx === 0 ? '' : 'hidden' }}">
                <div>
                  <h2 class="text-xl font-semibold text-[#1A1A1A] mb-2">
                    {{ $ms['name'] ?? 'Milestone ' . ($idx + 1) }}
                  </h2>
                  <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                    {{ $ms['description'] ?? '' }}
                  </p>
                </div>

                @if(count($msOutcomes) > 0)
                  <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-4 sm:p-5">
                    <h3 class="text-sm font-bold text-slate-900 mb-3">Learning Outcomes</h3>
                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs sm:text-sm text-slate-600">
                      @foreach($msOutcomes as $outcome)
                        <li class="flex items-start gap-2">
                          <i class="fa-solid fa-check text-[#DC143C] mt-1 text-xs flex-shrink-0"></i>
                          <span>{{ $outcome }}</span>
                        </li>
                      @endforeach
                    </ul>
                  </div>
                @endif

                @if($sessions->count() > 0)
                  <div class="space-y-3">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Included Sessions</h3>
                    @foreach($sessions as $session)
                      <div class="bg-[#F9F9F9] rounded-[7px] px-4 py-3.5 border border-slate-100">
                        <p class="text-sm sm:text-base font-semibold text-[#1A1A1A]">
                          {{ $session['sessionname'] ?? ($session['name'] ?? 'Activity Session') }}
                        </p>
                      </div>
                    @endforeach
                  </div>
                @endif
              </div>
            @endforeach
          </div>
        @else
          @if(count($courseOutcomes) > 0)
            <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-5">
              <h2 class="text-base font-bold text-slate-900 mb-3">Key Learning Outcomes</h2>
              <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm text-slate-600">
                @foreach($courseOutcomes as $outcome)
                  <li class="flex items-start gap-2">
                    <i class="fa-solid fa-check text-[#DC143C] mt-1 text-xs flex-shrink-0"></i>
                    <span>{{ $outcome }}</span>
                  </li>
                @endforeach
              </ul>
            </div>
          @else
            <div class="flex flex-col items-center justify-center py-12 text-center border border-dashed border-slate-200 rounded-2xl">
              <i class="fa-regular fa-folder-open text-4xl text-slate-300 mb-3"></i>
              <p class="text-base font-semibold text-[#1A1A1A] mb-1">No Milestones Available</p>
              <p class="text-sm text-slate-500">There are currently no milestones found for this course.</p>
            </div>
          @endif
        @endif
      </div>

      <!-- Right Column: Sticky Purchase Card -->
      <div class="lg:col-span-4">
        <div class="lg:sticky lg:top-24 rounded-[24px] shadow-[0_12px_40px_rgba(0,0,0,0.06)] border border-[#F0F0F0] bg-white p-6 space-y-5">

          <!-- Price + Payment Details Accordion -->
          <div>
            <button
              type="button"
              id="payment-accordion-toggle"
              aria-expanded="true"
              class="w-full flex items-center justify-between text-left"
            >
              <span class="text-2xl sm:text-3xl font-bold text-slate-900 flex items-center gap-1">
                <span class="text-[#DC143C]">₹</span>
                <span id="summary-header-total">{{ number_format($price, 0) }}</span>
              </span>
              <i id="payment-accordion-icon" class="fa-solid fa-chevron-up text-slate-500 text-sm transition-transform"></i>
            </button>

            <div id="payment-accordion-body" class="mt-4 pt-3 border-t border-slate-100 space-y-2 text-sm">
              <p class="font-semibold text-slate-900 mb-2">Payment Details</p>
              <div class="flex justify-between text-slate-600">
                <span>Subtotal</span>
                <span id="summary-subtotal">₹ {{ number_format($price, 2) }}</span>
              </div>
              <div class="flex justify-between text-slate-600">
                <span>{{ $taxType === 1 ? 'Tax (Inclusive)' : 'Tax (Exclusive)' }}</span>
                <span id="summary-tax">₹ 0.00</span>
              </div>
              <div class="flex justify-between text-slate-600">
                <span>Shipping Charge</span>
                <span id="summary-shipping">₹ {{ number_format($shipping, 2) }}</span>
              </div>
              <div class="border-t border-slate-200 my-2 pt-2 flex justify-between font-bold text-[#DC143C] text-base">
                <span>Total</span>
                <span id="summary-total">₹ {{ number_format($price + $shipping, 2) }}</span>
              </div>
            </div>
          </div>

          <hr class="border-[#F0F0F0]" />

          <!-- Milestones Accordion -->
          <div>
            <button
              type="button"
              id="milestones-accordion-toggle"
              aria-expanded="false"
              class="w-full flex items-center justify-between bg-[#ebeaea]/60 rounded-xl px-4 py-3 text-sm font-semibold text-slate-800"
            >
              <span>Milestones ({{ count($milestones) }})</span>
              <i id="milestones-accordion-icon" class="fa-solid fa-chevron-down text-slate-500 text-xs transition-transform"></i>
            </button>
            <div id="milestones-accordion-body" class="hidden pt-3 px-1 space-y-3">
              @forelse($milestones as $idx => $ms)
                <div>
                  <p class="text-xs font-semibold text-slate-800">{{ $ms['name'] ?? 'Milestone ' . ($idx + 1) }}</p>
                  <p class="text-xs text-slate-500 line-clamp-1">{{ $ms['description'] ?? '' }}</p>
                </div>
              @empty
                <p class="text-xs text-slate-500">No milestones available.</p>
              @endforelse
            </div>
          </div>

          <!-- Quantity Stepper -->
          <div class="flex items-center justify-between border border-[#e31e24]/20 rounded-lg bg-[#e31e24]/[0.04] p-1">
            <button
              type="button"
              id="qty-decrease"
              aria-label="Decrease quantity"
              class="w-10 h-9 rounded bg-white text-[#DC143C] font-semibold text-lg hover:bg-slate-50 transition"
            >-</button>
            <input
              type="text"
              id="qty-input"
              value="1"
              inputmode="numeric"
              aria-label="Quantity"
              class="w-24 h-9 text-center border-none bg-white text-[#DC143C] font-semibold text-base focus:outline-none focus:ring-0"
            />
            <button
              type="button"
              id="qty-increase"
              aria-label="Increase quantity"
              class="w-10 h-9 rounded bg-white text-[#DC143C] font-semibold text-lg hover:bg-slate-50 transition"
            >+</button>
          </div>

          <!-- Action Buttons -->
          <div class="space-y-2.5">
            <button
              type="button"
              id="preskool-purchase-now"
              class="w-full py-3 rounded-lg bg-[#DC143C] hover:bg-[#b81031] text-white font-semibold text-base transition-all active:scale-[0.99] flex items-center justify-center gap-2 disabled:opacity-60"
            >
              <span>Purchase Now</span>
            </button>

            <button
              type="button"
              id="preskool-add-to-cart"
              class="w-full py-2.5 rounded-lg border border-[#DC143C] text-[#DC143C] hover:bg-[#FAEAEE] font-semibold text-sm transition-all flex items-center justify-center gap-2 disabled:opacity-60"
            >
              <i class="fa-solid fa-cart-shopping text-xs"></i>
              <span>Add to Cart</span>
            </button>
          </div>

          <div id="preskool-cart-feedback" class="hidden text-xs font-medium text-center rounded-lg px-3 py-2"></div>

          @guest
            <p class="text-center text-xs text-emerald-700 font-medium">
              Do you have an account?
              <a href="{{ route('login') }}" class="text-[#DC143C] font-semibold hover:underline ml-1">Login</a>
            </p>
          @endguest
        </div>
      </div>

    </div>

    <!-- Reviews & Ratings Section -->
    <hr class="border-slate-200 my-12" />

    <section class="text-center my-8">
      <div class="inline-flex items-center justify-center gap-4 sm:gap-8">
        <i class="fa-solid fa-award text-4xl sm:text-5xl text-amber-400"></i>
        <div>
          <p class="text-4xl sm:text-5xl font-semibold text-[#16192c]">{{ $avgRating }}</p>
          <p class="text-xs sm:text-sm text-slate-500 max-w-[280px] mx-auto mt-2">
            This course is students favourite based on their review and ratings
          </p>
        </div>
        <i class="fa-solid fa-award text-4xl sm:text-5xl text-amber-400"></i>
      </div>
    </section>

    <section class="mt-10">
      <h2 class="text-xl font-semibold text-slate-900 mb-4">Review &amp; Rating</h2>
      @if($reviews->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          @foreach($reviews as $rev)
            <div class="border border-slate-200 rounded-xl p-4 bg-white">
              <div class="flex items-center justify-between mb-2">
                <span class="font-semibold text-sm text-slate-900">{{ $rev->user->name ?? 'Learner' }}</span>
                <span class="text-xs font-bold text-amber-500">★ {{ $rev->rating ?? 5 }}</span>
              </div>
              <p class="text-sm text-slate-600">{{ $rev->review ?? '' }}</p>
            </div>
          @endforeach
        </div>
      @else
        <p class="text-sm text-slate-400">No reviews yet for this course.</p>
      @endif
    </section>

  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const unitPrice = {{ $price }};
  const unitTax = {{ $tax }};
  const taxType = {{ $taxType }};
  const unitShipping = {{ $shipping }};
  const courseId = @json((string) $courseId);
  const addCartUrl = '{{ route("api.preskool-cart.add") }}';
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

  // Milestone Tabs
  const tabs = document.querySelectorAll('.milestone-tab');
  const panels = document.querySelectorAll('.milestone-panel');
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      const idx = tab.getAttribute('data-milestone-tab');
      tabs.forEach(t => {
        const active = t.getAttribute('data-milestone-tab') === idx;
        t.setAttribute('aria-selected', active ? 'true' : 'false');
        t.classList.toggle('bg-[#DC143C]', active);
        t.classList.toggle('text-white', active);
        t.classList.toggle('shadow-sm', active);
        t.classList.toggle('bg-slate-100', !active);
        t.classList.toggle('text-slate-700', !active);
      });
      panels.forEach(p => {
        p.classList.toggle('hidden', p.getAttribute('data-milestone-panel') !== idx);
      });
    });
  });

  // Accordions
  function bindAccordion(toggleId, bodyId, iconId) {
    const btn = document.getElementById(toggleId);
    const body = document.getElementById(bodyId);
    const icon = document.getElementById(iconId);
    if (!btn || !body) return;
    btn.addEventListener('click', () => {
      const hidden = body.classList.toggle('hidden');
      btn.setAttribute('aria-expanded', hidden ? 'false' : 'true');
      if (icon) icon.classList.toggle('rotate-180');
    });
  }
  bindAccordion('payment-accordion-toggle', 'payment-accordion-body', 'payment-accordion-icon');
  bindAccordion('milestones-accordion-toggle', 'milestones-accordion-body', 'milestones-accordion-icon');

  // Quantity & Totals
  const qtyInput = document.getElementById('qty-input');
  const qtyDec = document.getElementById('qty-decrease');
  const qtyInc = document.getElementById('qty-increase');

  function getQty() {
    const val = parseInt((qtyInput.value || '1').replace(/[^0-9]/g, ''), 10);
    return isNaN(val) || val < 1 ? 1 : val;
  }

  function updateSummary() {
    const qty = getQty();
    const subtotal = unitPrice * qty;
    const taxAmt = taxType === 1 ? (subtotal * unitTax / 100) : (unitTax * qty);
    const shipAmt = unitShipping * qty;
    const total = taxType === 1 ? (subtotal + shipAmt) : (subtotal + shipAmt + taxAmt);

    document.getElementById('summary-header-total').textContent = Math.round(total).toLocaleString('en-IN');
    document.getElementById('summary-subtotal').textContent = '₹ ' + subtotal.toFixed(2);
    document.getElementById('summary-tax').textContent = '₹ ' + taxAmt.toFixed(2);
    document.getElementById('summary-shipping').textContent = '₹ ' + shipAmt.toFixed(2);
    document.getElementById('summary-total').textContent = '₹ ' + total.toFixed(2);
  }

  qtyDec.addEventListener('click', () => {
    qtyInput.value = Math.max(1, getQty() - 1);
    updateSummary();
  });
  qtyInc.addEventListener('click', () => {
    qtyInput.value = getQty() + 1;
    updateSummary();
  });
  qtyInput.addEventListener('input', () => {
    qtyInput.value = qtyInput.value.replace(/[^0-9]/g, '');
    updateSummary();
  });
  qtyInput.addEventListener('blur', () => {
    qtyInput.value = getQty();
    updateSummary();
  });
  updateSummary();

  // Purchase Now & Add to Cart
  const purchaseBtn = document.getElementById('preskool-purchase-now');
  const addCartBtn = document.getElementById('preskool-add-to-cart');
  const feedbackEl = document.getElementById('preskool-cart-feedback');

  async function submitCartAction(redirectCheckout) {
    const activeBtn = redirectCheckout ? purchaseBtn : addCartBtn;
    const origHtml = activeBtn.innerHTML;
    purchaseBtn.disabled = true;
    addCartBtn.disabled = true;
    activeBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i><span>Processing...</span>';
    feedbackEl.classList.add('hidden');

    try {
      const res = await fetch(addCartUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify({ course_id: courseId, qty: getQty() }),
      });
      const data = await res.json();
      if (!res.ok || data.status === 'error') {
        throw new Error(data.message || 'Unable to process request.');
      }

      if (redirectCheckout) {
        window.location.href = data.checkout_url || '{{ route("checkout.index") }}';
        return;
      }

      feedbackEl.textContent = (data.message || 'Added to cart!') + ' ';
      feedbackEl.className = 'text-xs font-medium text-center rounded-lg px-3 py-2 bg-emerald-50 text-emerald-700 border border-emerald-200';
      const cartCountBadge = document.querySelector('.cart-count, #cart-count');
      if (cartCountBadge && data.cart_count !== undefined) {
        cartCountBadge.textContent = data.cart_count;
      }
    } catch (err) {
      feedbackEl.textContent = err.message || 'Network error. Please try again.';
      feedbackEl.className = 'text-xs font-medium text-center rounded-lg px-3 py-2 bg-red-50 text-[#DC143C] border border-red-200';
    } finally {
      purchaseBtn.disabled = false;
      addCartBtn.disabled = false;
      activeBtn.innerHTML = origHtml;
    }
  }

  purchaseBtn.addEventListener('click', () => submitCartAction(true));
  addCartBtn.addEventListener('click', () => submitCartAction(false));
});
</script>
@endpush

