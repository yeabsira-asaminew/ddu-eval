@extends('layouts.feedback')

@section('title', __('feedback.title'))

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-8">
        <div class="card">
            <div class="card-header">
                {{ __("feedback.give_feedback", ['name' => $employee->first_name . ' ' . $employee->middle_name . ' ' . $employee->last_name]) }}
            </div>

            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <div class="flex-grow-1">{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>{{ __('validation.fix_errors') }}</strong>
                        </div>
                        <ul class="mb-0 mt-2 ps-3">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Employee Profile Section -->
                <div class="employee-profile">
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center">
                             <img src="{{ asset('storage/' . $employee->photo) }}" 
                                 alt="{{ $employee->first_name }} {{ $employee->last_name }}"
                                 class="employee-photo"
                                 onerror="this.src='/images/default-avatar.png'">
                        </div>
                        <div class="col-md-9">
                            <div class="employee-info">
                                <div class="info-item">
                                    <div class="info-label">{{ __('feedback.full_name') }}</div>
                                    <div class="info-value">{{ $employee->first_name . ' ' . $employee->middle_name . ' ' . $employee->last_name ?? __('feedback.not_available') }}</div>
                                </div>
                                
                                <div class="info-item">
                                    <div class="info-label">{{ __('feedback.employee_code') }}</div>
                                    <div class="info-value">{{ $employee->employee_code ?? __('feedback.not_available') }}</div>
                                </div>
                              
                               
                                <div class="info-item">
    <div class="info-label">{{ __('feedback.department') }}</div>
    <div class="info-value">
        {{ $employee->department->name ?? __('feedback.not_available') }}
    </div>
</div>
                                <div class="info-item">
                                    <div class="info-label">{{ __('feedback.position') }}</div>
                                    <div class="info-value">{{ $employee->position ?? __('feedback.not_available') }}</div>
                                </div>

                              
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rate Limiting Warning -->
                @if($hasSubmittedThisWeek)
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-clock-history me-2"></i>
                            <div>
                                <strong>{{ __('feedback.limit_reached') }}</strong><br>
                                {{ __('feedback.limit_message', ['date' => \Carbon\Carbon::now()->addWeek()->startOfDay()->format('M j, Y')]) }}
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

            

                @if(!$hasSubmittedThisWeek)
                <form method="POST" action="{{ route('feedback.store') }}" class="needs-validation" novalidate>
                    @csrf
                    <input type="hidden" name="employee_code" value="{{ $employee->employee_code }}">

                    <!-- Reviewer Name -->
                    <div class="mb-4">
                        <label for="reviewer" class="form-label">
                            <i class="bi bi-person-fill me-2 text-primary"></i>{{ __('feedback.full_name') }}
                        </label>
                        <input type="text" name="reviewer" id="reviewer" class="form-control form-control-lg" 
                               placeholder="{{ __('feedback.placeholder.full_name') }}" 
                               value="{{ old('reviewer') }}" required>
                        <div class="invalid-feedback">{{ __('validation.required_name') }}</div>
                    </div>

                    <!-- Phone Number -->
                    <div class="mb-4">
                        <label for="phone" class="form-label">
                            <i class="bi bi-telephone-fill me-2 text-primary"></i>{{ __('feedback.phone') }}
                        </label>
                        <input type="text" name="phone" id="phone" class="form-control form-control-lg" 
                               placeholder="{{ __('feedback.placeholder.phone') }}" 
                               value="{{ old('phone') }}" required>
                        <div class="invalid-feedback">{{ __('validation.required_phone') }}</div>
                    </div>

                    <!-- Feedback Text -->
                    <div class="mb-4">
                        <label for="feedback" class="form-label">
                            <i class="bi bi-chat-left-text-fill me-2 text-primary"></i>{{ __('feedback.feedback') }}
                        </label>
                        <textarea name="feedback" id="feedback" rows="4" class="form-control" 
                                  placeholder="{{ __('feedback.placeholder.feedback') }}" 
                                  required>{{ old('feedback') }}</textarea>
                        <div class="invalid-feedback">{{ __('validation.required_feedback') }}</div>
                    </div>

                    <!-- Enhanced Star Rating -->
                    <div class="mb-4">
                        <label class="form-label d-block text-center mb-3">
                            <i class="bi bi-star-fill me-2 text-primary"></i>{{ __('feedback.rating') }}
                        </label>
                        
                        <!-- Star Container -->
                        <div class="stars-container">
                            <div class="stars">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star-fill star" data-value="{{ $i }}" title="{{ $i }} {{ __('feedback.star', ['count' => $i]) }}"></i>
                                @endfor
                            </div>
                        </div>
                        
                        <!-- Hidden input for form submission -->
                        <input type="hidden" name="rate" id="rate" required>
                        
                        <!-- Rating labels -->
                        <div class="text-center text-muted small mt-3">
                            <span id="rating-text">{{ __('feedback.select_rating') }}</span>
                            <div class="rating-required text-danger mt-2">
                                <i class="bi bi-exclamation-circle me-1"></i> {{ __('validation.required_rating') }}
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-custom btn-lg">
                            <i class="bi bi-send-fill me-2"></i>{{ __('feedback.submit_feedback') }}
                        </button>
                    </div>
                </form>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-clock-history text-warning mb-3" style="font-size: 3rem;"></i>
                        <h5 class="text-muted mb-2">{{ __('feedback.limit_reached') }}</h5>
                        <p class="text-muted mb-4">{{ __('feedback.try_again_later') }}</p>
                        <a href="{{ route('scanner.index') }}" class="btn btn-primary">
                            <i class="bi bi-qr-code-scan me-2"></i>{{ __('feedback.scan_another') }}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    const stars = document.querySelectorAll(".star");
    const rateInput = document.getElementById("rate");
    const ratingText = document.getElementById("rating-text");
    const form = document.querySelector('form');

    // Rating descriptions in different languages
    const ratingDescriptions = {
        en: {
            1: "Very Poor - Very dissatisfied",
            2: "Poor - dissatisfied", 
            3: "Fair - Met expectations",
            4: "Good - Exceeded expectations",
            5: "Excellent - Outstanding service"
        },
        am: {
            1: "በጣም ደካማ - አሰልቺ አገልግሎት",
            2: "ደካማ- አልረካሁም",
            3: "መካከለኛ - የሚጠበቀውን ያሟላ አገልግሎት",
            4: "ጥሩ - ከሚጠበቀው በላይ",
            5: "በጣም አስደናቂ - ማራኪ አገልግሎት"
        },
        so: {
            1: "Xun - Aad ayuu u qanacsan yahay",
            2: "Caadi - Waa in la wanaajiyaa",
            3: "Wanaagsan - Buuxiyay rajooyinka",
            4: "Aad u wanaagsan - Ka sii badan rajooyinka",
            5: "Aad u fiican - Adeegyo aad u fiican"
        },
        om: {
            1: "Hamaa - Gammachuu baay'ee hin qabne",
            2: "Giddu galeessa - Caaltu ta'uu danda'a",
            3: "Gaari - Eegumsa keessatti hirmaata",
            4: "Gaariidha - Eegumsa irra caala",
            5: "Bareedaa - Tajaajila guddaa"
        }
    };

    // Only initialize star rating if form exists (not rate limited)
    if (stars.length > 0 && rateInput) {
        // Get current language
        const currentLang = document.documentElement.lang || 'en';

        // Initialize stars
        stars.forEach(star => {
            // Hover effect
            star.addEventListener("mouseover", function() {
                const value = this.getAttribute('data-value');
                resetStars();
                fillStars(value);
                updateRatingText(value, false);
            });

            // Click to select
            star.addEventListener("click", function() {
                const value = this.getAttribute('data-value');
                rateInput.value = value;
                resetStars();
                fillStars(value);
                updateRatingText(value, true);
                validateRating();
            });

            // Mouse out - revert to selected rating
            star.addEventListener("mouseout", function() {
                const currentValue = rateInput.value;
                resetStars();
                if (currentValue) {
                    fillStars(currentValue);
                    updateRatingText(currentValue, true);
                } else {
                    ratingText.textContent = "{{ __('feedback.select_rating') }}";
                    ratingText.className = "text-muted";
                }
            });
        });

        // Form validation
        form.addEventListener('submit', function(event) {
            if (!rateInput.value) {
                event.preventDefault();
                event.stopPropagation();
                validateRating(true);
            }
            form.classList.add('was-validated');
        });

        function fillStars(count) {
            for (let i = 0; i < count; i++) {
                stars[i].classList.add("selected");
            }
        }

        function resetStars() {
            stars.forEach(s => s.classList.remove("selected"));
        }

        function updateRatingText(value, isSelected) {
            if (ratingDescriptions[currentLang] && ratingDescriptions[currentLang][value]) {
                const starText = value === 1 ? "{{ __('feedback.star_singular') }}" : "{{ __('feedback.star_plural') }}";
                ratingText.textContent = `${value} ${starText} - ${ratingDescriptions[currentLang][value]}`;
                ratingText.className = isSelected ? "text-success fw-bold" : "text-primary";
            }
        }

        function validateRating(showError = false) {
            const ratingRequired = document.querySelector('.rating-required');
            if (!rateInput.value && showError) {
                ratingText.className = "text-danger";
                ratingText.textContent = "{{ __('validation.required_rating') }}";
            }
        }

        // Initialize with any existing value (from form validation errors)
        if (rateInput.value) {
            fillStars(rateInput.value);
            updateRatingText(rateInput.value, true);
        }
    }
});
</script>
@endpush