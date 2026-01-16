<div class="question-card card mb-3" data-question-id="{{ $question->id }}">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
                <h6 class="mb-0 {{ $question->is_required ? 'required' : '' }}">
                    {{ $question->text }}
                </h6>
                <div class="text-muted small mt-1">
                    <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $question->type)) }}</span>
                    @if($question->is_required)
                        <span class="badge bg-warning">Required</span>
                    @endif
                    @if($question->has_other_option)
                        <span class="badge bg-secondary">Has "Other" Option</span>
                    @endif
                </div>
            </div>
            <div class="btn-group btn-group-sm">
                <button class="btn btn-outline-primary edit-question-btn"
                        data-question-id="{{ $question->id }}"
                        data-question-text="{{ $question->text }}"
                        data-question-type="{{ $question->type }}"
                        data-is-required="{{ $question->is_required }}"
                        data-has-other-option="{{ $question->has_other_option }}"
                        data-options='@json($question->options)'>
                    <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-outline-danger delete-question-btn"
                        data-question-id="{{ $question->id }}">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
        
        @if(in_array($question->type, ['multiple_choice', 'radio']) && $question->options->isNotEmpty())
        <div class="options-list mt-2">
            <p class="mb-1 small text-muted">Options:</p>
            <ul class="list-unstyled">
                @foreach($question->options as $option)
                <li>
                    <i class="fas fa-check-circle text-success me-1"></i>
                    {{ $option->text }}
                </li>
                @endforeach
                @if($question->has_other_option)
                <li><i class="fas fa-plus-circle text-info me-1"></i> Other (with text input)</li>
                @endif
            </ul>
        </div>
        @endif
    </div>
</div>