@extends('layouts.app')

@section('title', 'Edit Survey Template')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Left Panel: Template Sections & Questions -->
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>{{ $surveyTemplate->title }}</h1>
                <div>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addSectionModal">
                        <i class="fas fa-plus"></i> Add Section
                    </button>
                    <a href="{{ route('template-analytics', $surveyTemplate) }}" class="btn btn-info">
                        <i class="fas fa-chart-bar"></i> Analytics
                    </a>
                </div>
            </div>
            
            @if($surveyTemplate->description)
            <div class="alert alert-info">
                {{ $surveyTemplate->description }}
            </div>
            @endif
            
            <!-- Template Status Toggle -->
            <div class="card mb-4">
                <div class="card-body">
                    <form action="{{ route('survey-templates.update', $surveyTemplate) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" 
                                           id="is_active" name="is_active" value="1" 
                                           {{ $surveyTemplate->is_active ? 'checked' : '' }}
                                           onchange="this.form.submit()">
                                    <label class="form-check-label" for="is_active">
                                        <strong>Survey Template is {{ $surveyTemplate->is_active ? 'Active' : 'Inactive' }}</strong>
                                        <p class="text-muted mb-0">
                                            {{ $surveyTemplate->is_active ? 
                                                'This survey is visible and can be filled out.' : 
                                                'This survey is hidden and cannot be filled out.' }}
                                        </p>
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4 text-end">
                                <button type="submit" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-save"></i> Save Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Sections List -->
            <div id="sections-container">
                @foreach($surveyTemplate->sections as $section)
                <div class="section-card card mb-4" data-section-id="{{ $section->id }}">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0">
                                <span class="sortable-handle me-2"><i class="fas fa-bars"></i></span>
                                Section {{ $loop->iteration }}: {{ $section->title }}
                            </h5>
                        </div>
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-secondary edit-section-btn"
                                    data-section-id="{{ $section->id }}"
                                    data-section-title="{{ $section->title }}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger delete-section-btn"
                                    data-section-id="{{ $section->id }}">
                                <i class="fas fa-trash"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-primary add-question-btn"
                                    data-section-id="{{ $section->id }}">
                                <i class="fas fa-plus"></i> Add Question
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="questions-container" data-section-id="{{ $section->id }}">
                            @foreach($section->questions as $question)
                            @include('partials.question-item', ['question' => $question])
                            @endforeach
                        </div>
                        
                        @if($section->questions->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-question-circle fa-2x mb-2"></i>
                            <p>No questions in this section yet.</p>
                            <button class="btn btn-sm btn-outline-primary add-question-btn"
                                    data-section-id="{{ $section->id }}">
                                <i class="fas fa-plus"></i> Add First Question
                            </button>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
                
                @if($surveyTemplate->sections->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-layer-group fa-3x text-muted mb-3"></i>
                    <h4>No sections yet</h4>
                    <p class="text-muted">Add sections to organize your survey questions</p>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSectionModal">
                        <i class="fas fa-plus"></i> Add First Section
                    </button>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Right Panel: Assigned Teachers & Actions -->
        <div class="col-md-4">
            <!-- Assigned Teachers -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Assigned Teachers</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('survey-templates.assign-teachers', $surveyTemplate) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <select name="teacher_ids[]" id="teacher_ids" class="form-select" multiple size="8">
                                @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" 
                                    {{ $surveyTemplate->teachers->contains($teacher->id) ? 'selected' : '' }}>
                                    {{ $teacher->name }} ({{ $teacher->department ?? 'No Department' }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Assigned Teachers
                            </button>
                        </div>
                    </form>
                    
                    @if($surveyTemplate->teachers->isNotEmpty())
                    <hr>
                    <h6>Current Links:</h6>
                    <div class="list-group">
                        @foreach($surveyTemplate->teachers as $teacher)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $teacher->name }}</strong>
                                    @if($teacher->department)
                                    <br><small class="text-muted">{{ $teacher->department }}</small>
                                    @endif
                                </div>
                                <a href="{{ route('survey.link', ['teacher' => $teacher->id, 'template' => $surveyTemplate->id]) }}" 
                                   class="btn btn-sm btn-outline-primary" target="_blank">
                                    <i class="fas fa-external-link-alt"></i> Survey Link
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            
            <!-- Survey Stats -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Survey Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="bg-light p-3 rounded">
                                <h3 class="text-primary">{{ $surveyTemplate->sections->count() }}</h3>
                                <p class="mb-0 text-muted">Sections</p>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="bg-light p-3 rounded">
                                <h3 class="text-primary">{{ $surveyTemplate->questions->count() }}</h3>
                                <p class="mb-0 text-muted">Questions</p>
                            </div>
                        </div>
                        <div class="col-12">
                            <a href="{{ route('responses.by-template', $surveyTemplate) }}" 
                               class="btn btn-outline-success w-100">
                                <i class="fas fa-list"></i> 
                                View Responses ({{ $surveyTemplate->responses->count() }})
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Section Modal -->
<div class="modal fade" id="addSectionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addSectionForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="sectionTitle" class="form-label">Section Title *</label>
                        <input type="text" class="form-control" id="sectionTitle" name="title" required>
                        <div class="form-text">e.g., "Personal Information", "Teaching Evaluation"</div>
                    </div>
                    <input type="hidden" name="survey_template_id" value="{{ $surveyTemplate->id }}">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Section</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Section Modal -->
<div class="modal fade" id="editSectionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Section</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editSectionForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editSectionTitle" class="form-label">Section Title *</label>
                        <input type="text" class="form-control" id="editSectionTitle" name="title" required>
                    </div>
                    <input type="hidden" id="editSectionId" name="section_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Question Modal -->
<div class="modal fade" id="addQuestionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Question</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addQuestionForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="questionText" class="form-label">Question Text *</label>
                        <textarea class="form-control" id="questionText" name="text" rows="3" required></textarea>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="questionType" class="form-label">Question Type *</label>
                            <select class="form-select" id="questionType" name="type" required>
                                <option value="short_answer">Short Answer (Text Input)</option>
                                <option value="multiple_choice">Multiple Choice (Checkboxes)</option>
                                <option value="radio">Single Choice (Radio Buttons)</option>
                                <option value="explanation">Long Answer (Textarea)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mt-4">
                                <input type="checkbox" class="form-check-input" id="isRequired" name="is_required" value="1">
                                <label class="form-check-label" for="isRequired">Required Question</label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Options Container (for multiple choice/radio) -->
                    <div id="optionsContainer" class="mb-3 d-none">
                        <label class="form-label">Options</label>
                        <div id="optionsList">
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" name="options[]" placeholder="Option text">
                                <button type="button" class="btn btn-outline-danger remove-option-btn">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <button type="button" id="addOptionBtn" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-plus"></i> Add Option
                        </button>
                        
                        <div class="form-check mt-3">
                            <input type="checkbox" class="form-check-input" id="hasOtherOption" name="has_other_option" value="1">
                            <label class="form-check-label" for="hasOtherOption">
                                Include "Other" option (with text input)
                            </label>
                        </div>
                    </div>
                    
                    <input type="hidden" id="questionSectionId" name="section_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Question</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Question Modal -->
<div class="modal fade" id="editQuestionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Question</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editQuestionForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editQuestionText" class="form-label">Question Text *</label>
                        <textarea class="form-control" id="editQuestionText" name="text" rows="3" required></textarea>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="editQuestionType" class="form-label">Question Type *</label>
                            <select class="form-select" id="editQuestionType" name="type" required disabled>
                                <option value="short_answer">Short Answer</option>
                                <option value="multiple_choice">Multiple Choice</option>
                                <option value="radio">Single Choice</option>
                                <option value="explanation">Long Answer</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mt-4">
                                <input type="checkbox" class="form-check-input" id="editIsRequired" name="is_required" value="1">
                                <label class="form-check-label" for="editIsRequired">Required Question</label>
                            </div>
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="editHasOtherOption" name="has_other_option" value="1">
                                <label class="form-check-label" for="editHasOtherOption">Has "Other" Option</label>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Options Management -->
                    <div id="editOptionsContainer" class="mb-3">
                        <label class="form-label">Options</label>
                        <div id="editOptionsList"></div>
                        <button type="button" id="editAddOptionBtn" class="btn btn-sm btn-outline-primary mt-2 d-none">
                            <i class="fas fa-plus"></i> Add Option
                        </button>
                    </div>
                    
                    <input type="hidden" id="editQuestionId" name="question_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const csrfToken = $('meta[name="csrf-token"]').attr('content');
    
    // Section Management
    $('#addSectionForm').submit(function(e) {
        e.preventDefault();
        const formData = $(this).serialize();
        
        $.ajax({
            url: '{{ route("sections.store", $surveyTemplate) }}',
            method: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            success: function(response) {
                $('#addSectionModal').modal('hide');
                location.reload();
            },
            error: function(xhr) {
                alert('Error adding section: ' + xhr.responseJSON.message);
            }
        });
    });
    
    $('.edit-section-btn').click(function() {
        const sectionId = $(this).data('section-id');
        const sectionTitle = $(this).data('section-title');
        
        $('#editSectionId').val(sectionId);
        $('#editSectionTitle').val(sectionTitle);
        $('#editSectionModal').modal('show');
    });
    
    $('#editSectionForm').submit(function(e) {
        e.preventDefault();
        const sectionId = $('#editSectionId').val();
        const formData = $(this).serialize();
        
        $.ajax({
            url: `/sections/${sectionId}`,
            method: 'PUT',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            success: function(response) {
                $('#editSectionModal').modal('hide');
                location.reload();
            },
            error: function(xhr) {
                alert('Error updating section: ' + xhr.responseJSON.message);
            }
        });
    });
    
    $('.delete-section-btn').click(function() {
        if (!confirm('Are you sure you want to delete this section? All questions in this section will also be deleted.')) {
            return;
        }
        
        const sectionId = $(this).data('section-id');
        
        $.ajax({
            url: `/sections/${sectionId}`,
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            success: function() {
                location.reload();
            }
        });
    });
    
    // Question Management
    $('.add-question-btn').click(function() {
        const sectionId = $(this).data('section-id');
        $('#questionSectionId').val(sectionId);
        
        // Show/hide options based on question type
        $('#questionType').trigger('change');
        $('#addQuestionModal').modal('show');
    });
    
    // Toggle options container based on question type
    $('#questionType').change(function() {
        const type = $(this).val();
        const showOptions = ['multiple_choice', 'radio'].includes(type);
        
        if (showOptions) {
            $('#optionsContainer').removeClass('d-none');
        } else {
            $('#optionsContainer').addClass('d-none');
        }
    });
    
    // Add option button
    $('#addOptionBtn').click(function() {
        const optionHtml = `
            <div class="input-group mb-2">
                <input type="text" class="form-control" name="options[]" placeholder="Option text">
                <button type="button" class="btn btn-outline-danger remove-option-btn">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        $('#optionsList').append(optionHtml);
    });
    
    // Remove option button (delegated)
    $(document).on('click', '.remove-option-btn', function() {
        if ($('#optionsList .input-group').length > 1) {
            $(this).closest('.input-group').remove();
        }
    });
    
    // Submit add question form
    $('#addQuestionForm').submit(function(e) {
        e.preventDefault();
        const sectionId = $('#questionSectionId').val();
        const formData = $(this).serialize();
        
        $.ajax({
            url: `/sections/${sectionId}/questions`,
            method: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            success: function(response) {
                $('#addQuestionModal').modal('hide');
                location.reload();
            },
            error: function(xhr) {
                alert('Error adding question: ' + xhr.responseJSON.message);
            }
        });
    });
    
    // Edit question
    $('.edit-question-btn').click(function() {
        const questionId = $(this).data('question-id');
        const questionText = $(this).data('question-text');
        const questionType = $(this).data('question-type');
        const isRequired = $(this).data('is-required') == 1;
        const hasOtherOption = $(this).data('has-other-option') == 1;
        const options = $(this).data('options');
        
        $('#editQuestionId').val(questionId);
        $('#editQuestionText').val(questionText);
        $('#editQuestionType').val(questionType);
        $('#editIsRequired').prop('checked', isRequired);
        $('#editHasOtherOption').prop('checked', hasOtherOption);
        
        // Show/hide options
        const showOptions = ['multiple_choice', 'radio'].includes(questionType);
        if (showOptions) {
            $('#editAddOptionBtn').removeClass('d-none');
            $('#editOptionsList').empty();
            
            if (options && options.length > 0) {
                options.forEach(function(option) {
                    const optionHtml = `
                        <div class="input-group mb-2">
                            <input type="text" class="form-control" value="${option.text}" readonly>
                            <button type="button" class="btn btn-outline-info edit-option-btn" 
                                    data-option-id="${option.id}" data-option-text="${option.text}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-outline-danger delete-option-btn" 
                                    data-option-id="${option.id}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    `;
                    $('#editOptionsList').append(optionHtml);
                });
            }
        } else {
            $('#editAddOptionBtn').addClass('d-none');
            $('#editOptionsList').html('<p class="text-muted">No options for this question type.</p>');
        }
        
        $('#editQuestionModal').modal('show');
    });
    
    // Submit edit question form
    $('#editQuestionForm').submit(function(e) {
        e.preventDefault();
        const questionId = $('#editQuestionId').val();
        const formData = $(this).serialize();
        
        $.ajax({
            url: `/questions/${questionId}`,
            method: 'PUT',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            success: function(response) {
                $('#editQuestionModal').modal('hide');
                location.reload();
            }
        });
    });
    
    // Delete question
    $('.delete-question-btn').click(function() {
        if (!confirm('Are you sure you want to delete this question?')) {
            return;
        }
        
        const questionId = $(this).data('question-id');
        
        $.ajax({
            url: `/questions/${questionId}`,
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            success: function() {
                location.reload();
            }
        });
    });
    
    // Drag and drop for sections
    const sectionsContainer = document.getElementById('sections-container');
    if (sectionsContainer) {
        new Sortable(sectionsContainer, {
            handle: '.sortable-handle',
            animation: 150,
            onEnd: function(evt) {
                const sectionIds = [];
                $('#sections-container .section-card').each(function() {
                    sectionIds.push($(this).data('section-id'));
                });
                
                // Update section order
                $.ajax({
                    url: '{{ route("survey-templates.update", $surveyTemplate) }}',
                    method: 'PUT',
                    data: {
                        sections_order: sectionIds,
                        _token: csrfToken
                    }
                });
            }
        });
    }
});
</script>
@endpush