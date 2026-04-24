<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="mb-0">Edit Interview: {{ $interview->title }}</h5>
            <p class="text-muted mb-0">Configure questions and candidate invites.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.recruitment.interviews.results', $interview) }}" class="btn btn-info">Results</a>
            <a href="{{ route('admin.recruitment.interviews.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.recruitment.interviews.update', $interview) }}" class="row g-3">
                @csrf
                @method('PUT')
                @include('admin.recruitment.interviews.partials.form-fields', ['interview' => $interview])
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="card mb-3">
                <div class="card-header"><h6 class="mb-0">Add Question</h6></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.recruitment.interviews.questions.store', $interview) }}" class="row g-3">
                        @csrf
                        <div class="col-md-4">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select">
                                <option value="mcq">Multiple Choice</option>
                                <option value="short">Short Answer</option>
                                <option value="long">Long Answer (essay)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Marks</label>
                            <input type="number" name="marks" class="form-control" min="1" max="100" value="1" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Prompt</label>
                            <textarea name="prompt" rows="3" class="form-control" required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Options (for MCQ, one per line)</label>
                            <textarea name="options" rows="4" class="form-control"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Correct Option (MCQ)</label>
                            <input type="text" name="correct_option" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Expected Answer (short / long, optional)</label>
                            <input type="text" name="expected_answer" class="form-control">
                        </div>
                        <div class="col-12">
                            <button class="btn btn-outline-primary">Add Question</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h6 class="mb-0">Questions ({{ $interview->questions->count() }})</h6></div>
                <div class="card-body">
                    @forelse($interview->questions as $question)
                        <div class="border rounded p-3 mb-3">
                            <form method="POST" action="{{ route('admin.recruitment.interviews.questions.update', [$interview, $question]) }}" class="row g-2">
                                @csrf
                                @method('PUT')
                                <div class="col-md-2">
                                    <input type="number" name="display_order" class="form-control" value="{{ $question->display_order }}" min="1" required>
                                </div>
                                <div class="col-md-3">
                                    <select name="type" class="form-select">
                                        <option value="mcq" @selected($question->type === 'mcq')>MCQ</option>
                                        <option value="short" @selected($question->type === 'short')>Short</option>
                                        <option value="long" @selected($question->type === 'long')>Long</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <input type="number" name="marks" class="form-control" value="{{ $question->marks }}" min="1" required>
                                </div>
                                <div class="col-12">
                                    <textarea name="prompt" rows="2" class="form-control" required>{{ $question->prompt }}</textarea>
                                </div>
                                <div class="col-12">
                                    <textarea name="options" rows="3" class="form-control">{{ is_array($question->options) ? implode(PHP_EOL, $question->options) : '' }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="correct_option" class="form-control" value="{{ $question->correct_option }}" placeholder="Correct option">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="expected_answer" class="form-control" value="{{ $question->expected_answer }}" placeholder="Expected answer">
                                </div>
                                <div class="col-12 d-flex justify-content-between">
                                    <button class="btn btn-sm btn-outline-primary">Update</button>
                                    <button class="btn btn-sm btn-outline-danger"
                                            form="delete-question-{{ $question->id }}"
                                            onclick="return confirm('Delete question?');">
                                        Delete
                                    </button>
                                </div>
                            </form>
                            <form id="delete-question-{{ $question->id }}" method="POST" action="{{ route('admin.recruitment.interviews.questions.destroy', [$interview, $question]) }}">
                                @csrf
                                @method('DELETE')
                            </form>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No questions added yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card mb-3">
                <div class="card-header"><h6 class="mb-0">Send Candidate Invite</h6></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.recruitment.interviews.invites.send', $interview) }}" class="row g-2">
                        @csrf
                        <div class="col-md-6">
                            <input type="text" name="candidate_name" class="form-control" placeholder="Candidate name" required>
                        </div>
                        <div class="col-md-6">
                            <input type="email" name="candidate_email" class="form-control" placeholder="Candidate email" required>
                        </div>
                        <div class="col-md-8">
                            <select name="recruitment_application_id" class="form-select">
                                <option value="">Link to shortlisted application (optional)</option>
                                @foreach($applications as $application)
                                    <option value="{{ $application->id }}">{{ $application->name }} ({{ $application->email }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <input type="number" min="1" max="168" name="expires_in_hours" value="24" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-outline-success">Send Invite</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h6 class="mb-0">Invites</h6></div>
                <div class="card-body">
                    @forelse($interview->invites as $invite)
                        <div class="border rounded p-2 mb-2">
                            <div><strong>{{ $invite->candidate_name }}</strong></div>
                            <div class="small text-muted">{{ $invite->candidate_email }}</div>
                            <div class="small text-muted">Status: {{ ucfirst($invite->status) }} | Expires: {{ $invite->expires_at?->format('M d, Y h:i A') }}</div>
                            <div class="small text-muted">Sessions: {{ $invite->sessions->count() }}</div>
                            @if($invite->status !== 'revoked' && $invite->status !== 'submitted')
                                <form method="POST" action="{{ route('admin.recruitment.interviews.invites.revoke', [$interview, $invite]) }}" class="mt-2">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-outline-danger">Revoke</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted mb-0">No invites sent yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

