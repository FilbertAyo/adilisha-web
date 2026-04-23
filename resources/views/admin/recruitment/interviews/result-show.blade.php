<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="mb-0">Review Interview Session</h5>
            <p class="text-muted mb-0">{{ $interview->title }} - {{ $session->invite?->candidate_name }}</p>
        </div>
        <a href="{{ route('admin.recruitment.interviews.results', $interview) }}" class="text-secondary"> <i class="ti ti-arrow-left me-1"></i> Back</a>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4"><small class="text-muted d-block">Candidate</small><strong>{{ $session->invite?->candidate_name ?? '-' }}</strong></div>
                <div class="col-md-4"><small class="text-muted d-block">Email</small><strong>{{ $session->invite?->candidate_email ?? '-' }}</strong></div>
                <div class="col-md-4"><small class="text-muted d-block">Current Total Score</small><strong>{{ $session->score_total }}</strong></div>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.recruitment.interviews.results.score-short', [$interview, $session]) }}">
        @csrf
        @method('PATCH')

        @forelse($session->answers as $answer)
            @php $question = $answer->question; @endphp
            @if($question)
                <div class="card mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Q{{ $question->display_order }} - {{ strtoupper($question->type) }}</h6>
                        <span class="badge bg-light-primary text-primary">Marks: {{ $question->marks }}</span>
                    </div>
                    <div class="card-body">
                        <p class="mb-3">{{ $question->prompt }}</p>

                        @if($question->type === \App\Models\InterviewQuestion::TYPE_MCQ)
                            <div class="small text-muted">Candidate answer:</div>
                            <div class="mb-2"><strong>{{ $answer->selected_option ?: '-' }}</strong></div>
                            <div class="small text-muted">Correct answer:</div>
                            <div><strong>{{ $question->correct_option ?: '-' }}</strong></div>
                        @else
                            <div class="small text-muted">Candidate answer:</div>
                            <div class="border rounded p-2 mb-3" style="white-space: pre-wrap;">{{ $answer->answer_text ?: '-' }}</div>
                            <div class="row align-items-end">
                                <div class="col-md-4">
                                    <label class="form-label">Awarded marks (0 - {{ $question->marks }})</label>
                                    <input type="number"
                                           min="0"
                                           max="{{ $question->marks }}"
                                           name="scores[{{ $answer->id }}]"
                                           class="form-control"
                                           value="{{ old('scores.'.$answer->id, $answer->awarded_marks) }}">
                                </div>
                                <div class="col-md-8">
                                    <small class="text-muted">
                                        Leave empty if not graded yet.
                                    </small>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        @empty
            <div class="card">
                <div class="card-body text-muted">No answers were recorded for this session.</div>
            </div>
        @endforelse

        <button class="btn btn-primary">Save Short-Answer Scores</button>
    </form>
</x-app-layout>

