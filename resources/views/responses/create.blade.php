@extends('layouts.feedback')

@section('title', 'Survey Response')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-0">{{ $template->title }}</h4>
                            @if($template->description)
                            <p class="mb-0 small">{{ $template->description }}</p>
                            @endif
                        </div>
                        <div class="text-end">
                            <h5 class="mb-0">Teacher: {{ $teacher->name }}</h5>
                            @if($teacher->department)
                            <p class="mb-0 small">{{ $teacher->department }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    <form id="surveyForm" action="{{ route('responses.store', ['teacher' => $teacher->id, 'template' => $template->id]) }}" method="POST">
                        @csrf
                        
                        <!-- Respondent Information -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Your Information (Optional)</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="respondent_name" class="form-label">Your Name</label>
                                        <input type="text" class="form-control" id="respondent_name" 
                                               name="respondent_name" value="{{ old('respondent_name') }}">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="respondent_email" class="form-label">Your Email</label>
                                        <input type="email" class="form-control" id="respondent_email" 
                                               name="respondent_email" value="{{ old('respondent_email') }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Survey Sections -->
                        @foreach($template->sections as $section)
                        <div class="section-card card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Section {{ $loop->iteration }}: {{ $section->title }}</h5>
                            </div>
                            <div class="card-body">
                                @foreach($section->questions as $question)
                                <div class="question-item mb-4" data-question-id="{{ $question->id }}">
                                    <div class="mb-2">
                                        <label class="form-label {{ $question->is_required ? 'required' : '' }}">
                                            {{ $question->text }}
                                            @if($question->is_required)
                                            <span class="text-danger">*</span>
                                            @endif
                                        </label>
                                    </div>
                                    
                                    @if($question->type === 'short_answer')
                                    <input type="text" class="form-control" 
                                           name="answers[{{ $question->id }}]"
                                           {{ $question->is_required ? 'required' : '' }}>
                                    <div class="invalid-feedback">Please provide an answer.</div>
                                    
                                    @elseif($question->type === 'explanation')
                                    <textarea class="form-control" rows="4"
                                              name="answers[{{ $question->id }}]"
                                              {{ $question->is_required ? 'required' : '' }}></textarea>
                                    <div class="invalid-feedback">Please provide an answer.</div>
                                    
                                    @elseif($question->type === 'radio')
                                    <div class="options-container">
                                        @foreach($question->options as $option)
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="radio" 
                                                   name="answers[{{ $question->id }}]" 
                                                   id="option_{{ $option->id }}" 
                                                   value="{{ $option->id }}"
                                                   {{ $question->is_required ? 'required' : '' }}
                                                   data-question-id="{{ $question->id }}">
                                            <label class="form-check-label" for="option_{{ $option->id }}">
                                                {{ $option->text }}
                                            </label>
                                        </div>
                                        @endforeach
                                        
                                        @if($question->has_other_option)
                                        <div class="form-check mb-2">
                                            <input class="form-check-input other-radio" type="radio"
                                                   name="answers[{{ $question->id }}]"
                                                   id="other_radio_{{ $question->id }}"
                                                   value="other"
                                                   data-question-id="{{ $question->id }}">
                                            <label class="form-check-label" for="other_radio_{{ $question->id }}">
                                                Other
                                            </label>
                                        </div>
                                        <div class="other-input ms-4 d-none" id="other_text_container_{{ $question->id }}">
                                            <input type="text" class="form-control mt-2"
                                                   placeholder="Please specify..."
                                                   name="other_texts[{{ $question->id }}]">
                                        </div>
                                        @endif
                                    </div>
                                    
                                    @elseif($question->type === 'multiple_choice')
                                    <div class="options-container">
                                        @foreach($question->options as $option)
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox"
                                                   name="answers[{{ $question->id }}][]"
                                                   id="option_{{ $option->id }}"
                                                   value="{{ $option->id }}"
                                                   data-question-id="{{ $question->id }}">
                                            <label class="form-check-label" for="option_{{ $option->id }}">
                                                {{ $option->text }}
                                            </label>
                                        </div>
                                        @endforeach
                                        
                                        @if($question->has_other_option)
                                        <div class="form-check mb-2">
                                            <input class="form-check-input other-checkbox" type="checkbox"
                                                   name="answers[{{ $question->id }}][]"
                                                   id="other_checkbox_{{ $question->id }}"
                                                   value="other"
                                                   data-question-id="{{ $question->id }}">
                                            <label class="form-check-label" for="other_checkbox_{{ $question->id }}">
                                                Other
                                            </label>
                                        </div>
                                        <div class="other-input ms-4 d-none" id="other_text_container_{{ $question->id }}">
                                            <input type="text" class="form-control mt-2"
                                                   placeholder="Please specify..."
                                                   name="other_texts[{{ $question->id }}]">
                                        </div>
                                        @endif
                                    </div>
                                    @endif
                                    
                                    @if($errors->has("answers.{$question->id}"))
                                    <div class="text-danger small mt-1">
                                        {{ $errors->first("answers.{$question->id}") }}
                                    </div>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                        
                        <!-- Form Actions -->
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                                        <i class="fas fa-arrow-left"></i> Cancel
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-paper-plane"></i> Submit Survey
                                    </button>
                                </div>
                                <p class="text-muted small mt-3">
                                    <span class="text-danger">*</span> Indicates required questions
                                </p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Handle "Other" option for radio buttons
    $('.other-radio').on('change', function() {
        const questionId = $(this).data('question-id');
        const container = $(`#other_text_container_${questionId}`);
        
        if ($(this).is(':checked')) {
            container.removeClass('d-none');
            container.find('input').prop('required', true);
        } else {
            container.addClass('d-none');
            container.find('input').prop('required', false).val('');
        }
    });
    
    // Handle "Other" option for checkboxes
    $('.other-checkbox').on('change', function() {
        const questionId = $(this).data('question-id');
        const container = $(`#other_text_container_${questionId}`);
        
        if ($(this).is(':checked')) {
            container.removeClass('d-none');
            container.find('input').prop('required', true);
        } else {
            container.addClass('d-none');
            container.find('input').prop('required', false).val('');
        }
    });
    
    // Form validation
    $('#surveyForm').on('submit', function(e) {
        let isValid = true;
        
        // Reset previous errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').hide();
        
        // Check required questions
        $('.question-item').each(function() {
            const questionId = $(this).data('question-id');
            const questionType = $(this).find('input[type="radio"], input[type="checkbox"], textarea, input[type="text"]').first().attr('type');
            const isRequired = $(this).find('.required').length > 0;
            
            if (isRequired) {
                if (questionType === 'radio') {
                    const radioName = `answers[${questionId}]`;
                    if (!$(`input[name="${radioName}"]:checked`).length) {
                        $(this).find('.options-container').addClass('is-invalid');
                        isValid = false;
                    }
                } else if (questionType === 'checkbox') {
                    const checkboxName = `answers[${questionId}][]`;
                    if (!$(`input[name="${checkboxName}"]:checked`).length) {
                        $(this).find('.options-container').addClass('is-invalid');
                        isValid = false;
                    }
                } else {
                    const input = $(this).find('input, textarea');
                    if (!input.val().trim()) {
                        input.addClass('is-invalid');
                        input.siblings('.invalid-feedback').show();
                        isValid = false;
                    }
                }
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Please answer all required questions before submitting.');
            $('html, body').animate({
                scrollTop: $('.is-invalid').first().offset().top - 100
            }, 500);
        }
    });
});
</script>
@endpush