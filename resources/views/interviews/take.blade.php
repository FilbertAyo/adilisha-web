<x-layouts.interview :title="$interview->title ?? 'Online Interview'">
    @push('styles')
        <style>
            .question-prompt-text {
                white-space: pre-wrap;
                line-height: 1.55;
            }
        </style>
    @endpush

    @php
        $questionItems = $questions ?? collect();
        $currentIndex = 0;
        $firstQuestion = $questionItems->first();
        $statusNotStarted = $session->status === \App\Models\InterviewSession::STATUS_NOT_STARTED;
        $cameraRequired = (bool) ($interview->camera_required ?? false);
        $cameraVerified = (bool) ($session->camera_verified ?? false);
        $isSubmitted = in_array($session->status, [
            \App\Models\InterviewSession::STATUS_SUBMITTED,
            \App\Models\InterviewSession::STATUS_AUTO_SUBMITTED,
            \App\Models\InterviewSession::STATUS_EXPIRED,
        ], true);
        $hasStarted = ! $statusNotStarted;
        $canProceedWithoutCameraGate = ! $cameraRequired || $cameraVerified;
    @endphp

    <div class="container-fluid py-3">
        

        <div class="row mb-3 align-items-center g-2 g-md-3">
            <div class="col-12 col-md-3 text-center text-md-start">
                <img src="{{ asset('front-end/images/logo/logo-dark.png') }}" alt="Logo" class="img-fluid" style="height: 50px; width: auto; max-width: 100%;">
            </div>
            <div class="col-12 col-md-6 text-center">
                <h4 class="mb-1">{{ $interview->title ?? ($interviewTitle ?? 'Online Interview') }}</h4>
                <p class="text-muted mb-0">Candidate: {{ $session->invite->candidate_name ?? ($candidateName ?? 'Candidate') }}</p>
            </div>
            <div class="col-12 col-md-3 text-center text-md-end">
                <span class="badge bg-danger fs-6" id="timer-badge">{{ gmdate('i:s', (int) ($secondsLeft ?? (($durationMinutes ?? 0) * 60))) }}</span>
            </div>
        </div>

        <div id="start-gate" class="alert alert-info d-flex justify-content-between align-items-center {{ (($hasStarted && $canProceedWithoutCameraGate) || $isSubmitted) ? 'd-none' : '' }}">
            <div>
                <strong>Ready to begin?</strong>
                <span class="d-block small">
                    @if($cameraRequired)
                        Camera access is required. Click start, allow camera, then questions will open and timer will begin.
                    @else
                        Click start to load questions and begin countdown.
                    @endif
                </span>
                <span class="d-block small text-danger mt-1">Do not switch tabs or leave this page once you click Start.</span>
            </div>
            <button id="start-interview-btn" class="btn btn-sm btn-primary">
                {{ $hasStarted ? 'Enable Camera to Continue' : 'Start Interview' }}
            </button>
        </div>

        <div id="submitted-state" class="{{ $isSubmitted ? '' : 'd-none' }}">
            <div class="d-flex justify-content-center align-items-center" style="min-height: 60vh;">
                <div class="card text-center shadow-sm" style="max-width: 560px; width: 100%;">
                    <div class="card-body py-5">
                        <div class="mb-3">
                            <i class="ti ti-circle-check text-success" style="font-size: 3rem;"></i>
                        </div>
                        <h3 class="mb-2">Interview Submitted</h3>
                        <p class="text-muted mb-1" id="submitted-main-message">Your responses have been recorded successfully.</p>
                        <p class="text-muted mb-0" id="submitted-reason-message"></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row {{ ($hasStarted && $canProceedWithoutCameraGate && ! $isSubmitted) ? '' : 'd-none' }}" id="interview-content">
            <div class="col-xl-3">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h6 class="mb-0">Questions</h6>
                        <button class="btn btn-sm btn-light d-xl-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#questionNavigator">Open</button>
                    </div>
                    <div class="card-body p-0 d-none d-xl-block" style="max-height: 70vh; overflow-y: auto;">
                        <div class="list-group list-group-flush" id="question-list-desktop">
                            @foreach($questionItems as $index => $question)
                                <button type="button"
                                        class="list-group-item list-group-item-action question-nav-item text-start py-2"
                                        data-question-id="{{ $question->id }}"
                                        data-index="{{ $index }}">
                                    <strong>Q{{ $index + 1 }}.</strong>
                                    <span class="small text-muted d-block">{{ \Illuminate\Support\Str::limit($question->prompt, 48) }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="offcanvas offcanvas-start" tabindex="-1" id="questionNavigator">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Questions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body p-0">
                    <div class="list-group list-group-flush" id="question-list-mobile">
                        @foreach($questionItems as $index => $question)
                            <button type="button"
                                    class="list-group-item list-group-item-action question-nav-item text-start py-2"
                                    data-question-id="{{ $question->id }}"
                                    data-index="{{ $index }}"
                                    data-bs-dismiss="offcanvas">
                                <strong>Q{{ $index + 1 }}.</strong>
                                <span class="small text-muted d-block">{{ \Illuminate\Support\Str::limit($question->prompt, 48) }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-xl-9">
                <div class="alert alert-warning d-flex align-items-start mb-3">
                    <i class="ti ti-alert-triangle me-2 mt-1"></i>
                    <div>
                        <strong>Instruction:</strong> Do not switch tabs, minimize, or leave this page once you click Start.
                        The interview may be auto-submitted.
                    </div>
                </div>
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Answer Question</h6>
                        <span class="badge bg-light-primary text-primary" id="progress-text">1 / {{ max(1, $questionItems->count()) }}</span>
                    </div>
                    <div class="card-body">
                        @if($firstQuestion)
                            <div id="question-container">
                                @foreach($questionItems as $index => $question)
                                    @php
                                        $saved = $answers[$question->id] ?? null;
                                    @endphp
                                    <div class="question-pane {{ $index === 0 ? '' : 'd-none' }}" data-question-pane="{{ $question->id }}">
                                        <h5 class="mb-3 question-prompt-text">{{ $question->prompt }}</h5>
                                        <div class="small text-muted mb-3">Marks: {{ $question->marks }}</div>
                                        @if($question->type === 'mcq')
                                            @foreach(($question->options ?? []) as $option)
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input answer-input"
                                                           type="radio"
                                                           name="question_{{ $question->id }}"
                                                           value="{{ $option }}"
                                                           data-question-id="{{ $question->id }}"
                                                           @checked(($saved?->selected_option ?? null) === $option)>
                                                    <label class="form-check-label">{{ $option }}</label>
                                                </div>
                                            @endforeach
                                        @elseif($question->type === \App\Models\InterviewQuestion::TYPE_LONG)
                                            <p class="small text-muted mb-2">Use the toolbar below for formatting (like a word processor).</p>
                                            <textarea id="long-editor-{{ $question->id }}"
                                                      class="form-control answer-input long-answer-tinymce"
                                                      rows="10"
                                                      data-question-id="{{ $question->id }}"
                                                      data-answer-type="long"
                                                      placeholder="Write your answer…">{!! $saved?->answer_text ?? '' !!}</textarea>
                                        @else
                                            <textarea class="form-control answer-input"
                                                      rows="5"
                                                      data-question-id="{{ $question->id }}"
                                                      data-answer-type="text"
                                                      placeholder="Type your answer...">{{ $saved?->answer_text }}</textarea>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div class="d-flex justify-content-between mt-4">
                                <button class="btn btn-outline-secondary" type="button" id="prev-btn">Previous</button>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-primary" type="button" id="next-btn">Next</button>
                                    <button class="btn btn-success" type="button" id="submit-btn">Submit Interview</button>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-warning mb-0">No questions are configured for this interview.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('admin/js/plugins/tinymce/tinymce.min.js') }}"></script>
        <script>
            (function () {
                const sessionId = @json($session->id ?? null);
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                const questionIds = @json(($questionItems ?? collect())->pluck('id')->values()->all());
                const answerStates = {};
                const draftAnswers = {};
                let currentIndex = 0;
                let secondsLeft = Number(@json((int) ($secondsLeft ?? 0)));
                let finalized = @json($isSubmitted);
                let interviewLive = @json($hasStarted && $canProceedWithoutCameraGate && ! $isSubmitted);
                const cameraRequired = @json($cameraRequired);
                let cameraVerified = @json($cameraVerified);
                let tabSwitchGuardAt = 0;
                const tinymceBaseUrl = @json(rtrim(asset('admin/js/plugins/tinymce'), '/'));

                const getLongAnswerHtml = (questionId) => {
                    const editorId = 'long-editor-' + questionId;
                    const ed = window.tinymce?.get(editorId);
                    if (ed && !ed.removed) {
                        return ed.getContent();
                    }
                    const ta = document.getElementById(editorId);
                    return ta ? ta.value : '';
                };

                const initLongEditorByElement = (ta) => {
                    if (!interviewLive || typeof window.tinymce === 'undefined' || !ta || !ta.id) {
                        return;
                    }

                    const qid = Number(ta.dataset.questionId);
                    if (window.tinymce.get(ta.id)) {
                        return;
                    }

                    // Prevent duplicate in-flight init calls on rapid nav.
                    if (ta.dataset.editorInitializing === '1') {
                        return;
                    }
                    ta.dataset.editorInitializing = '1';

                    window.tinymce.init({
                        target: ta,
                        base_url: tinymceBaseUrl,
                        suffix: '.min',
                        height: 360,
                        menubar: false,
                        branding: false,
                        promotion: false,
                        plugins: 'lists link autoresize wordcount',
                        toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link | removeformat',
                        content_style: 'body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; font-size: 15px; line-height: 1.5; }',
                        setup: function (editor) {
                            editor.on('Change KeyUp', function () {
                                if (!interviewLive || finalized) {
                                    return;
                                }
                                draftAnswers[qid] = editor.getContent();
                            });
                        },
                        init_instance_callback: function (editor) {
                            ta.setAttribute('data-tinymce-ready', '1');
                            ta.dataset.editorInitializing = '0';
                            const draft = typeof draftAnswers[qid] === 'string' ? draftAnswers[qid] : '';
                            if (draft) {
                                editor.setContent(draft);
                            }
                        },
                    });
                };

                const initLongEditorIfNeeded = (index) => {
                    const pane = panes[index];
                    const ta = pane?.querySelector('textarea.long-answer-tinymce');
                    initLongEditorByElement(ta);
                };

                const initAllLongEditors = () => {
                    if (!interviewLive || typeof window.tinymce === 'undefined') {
                        return;
                    }
                    document.querySelectorAll('textarea.long-answer-tinymce').forEach((ta) => {
                        initLongEditorByElement(ta);
                    });
                };

                const navItems = Array.from(document.querySelectorAll('.question-nav-item'));
                const panes = Array.from(document.querySelectorAll('.question-pane'));
                const progressText = document.getElementById('progress-text');
                const timerBadge = document.getElementById('timer-badge');
                const prevBtn = document.getElementById('prev-btn');
                const nextBtn = document.getElementById('next-btn');
                const submitBtn = document.getElementById('submit-btn');
                const submittedState = document.getElementById('submitted-state');
                const interviewContent = document.getElementById('interview-content');
                const startGate = document.getElementById('start-gate');

                const submittedMainMessage = document.getElementById('submitted-main-message');
                const submittedReasonMessage = document.getElementById('submitted-reason-message');

                const showSubmittedState = (mode = 'manual') => {
                    finalized = true;
                    interviewLive = false;
                    if (timerBadge) timerBadge.textContent = 'Submitted';
                    if (submittedState) submittedState.classList.remove('d-none');
                    if (interviewContent) interviewContent.classList.add('d-none');
                    if (startGate) startGate.classList.add('d-none');

                    if (submittedMainMessage) {
                        submittedMainMessage.textContent = 'Your responses have been recorded successfully.';
                    }

                    if (submittedReasonMessage) {
                        if (mode === 'tab_switch') {
                            submittedReasonMessage.textContent = 'Interview closed due to tab switch.';
                        } else if (mode === 'timer_end') {
                            submittedReasonMessage.textContent = 'Interview closed because time ended.';
                        } else {
                            submittedReasonMessage.textContent = '';
                        }
                    }
                };

                const updateNavButtons = () => {
                    if (!prevBtn || !nextBtn || !submitBtn) return;
                    prevBtn.disabled = currentIndex === 0;
                    const isLastQuestion = currentIndex === (panes.length - 1);
                    nextBtn.classList.toggle('d-none', isLastQuestion);
                    submitBtn.classList.toggle('d-none', !isLastQuestion);
                };

                const markNav = () => {
                    navItems.forEach((item) => {
                        const id = Number(item.dataset.questionId);
                        const state = answerStates[id] || 'pending';
                        item.classList.remove('active', 'list-group-item-danger', 'list-group-item-success');
                        if (Number(item.dataset.index) === currentIndex) {
                            item.classList.add('active');
                        }
                        if (state === 'answered') item.classList.add('list-group-item-success');
                        if (state === 'pending') item.classList.add('list-group-item-danger');
                    });
                };

                const showQuestion = (index) => {
                    if (index < 0 || index >= panes.length) return;
                    currentIndex = index;
                    panes.forEach((pane, paneIndex) => pane.classList.toggle('d-none', paneIndex !== index));

                    const activeQuestionId = questionIds[index];
                    const activePane = panes[index];
                    if (activeQuestionId && activePane) {
                        const textArea = activePane.querySelector('textarea.answer-input');
                        if (textArea) {
                            const draft = typeof draftAnswers[activeQuestionId] === 'string' ? draftAnswers[activeQuestionId] : '';
                            if (textArea.classList.contains('long-answer-tinymce')) {
                                const ed = window.tinymce?.get(textArea.id);
                                if (ed && !ed.removed) {
                                    ed.setContent(draft);
                                } else {
                                    textArea.value = draft;
                                }
                            } else if (typeof draftAnswers[activeQuestionId] === 'string') {
                                textArea.value = draftAnswers[activeQuestionId];
                            }
                        }
                    }

                    if (progressText) progressText.textContent = `${index + 1} / ${panes.length}`;
                    markNav();
                    updateNavButtons();

                    if (interviewLive) {
                        window.requestAnimationFrame(function () {
                            initLongEditorIfNeeded(index);
                        });
                    }
                };

                const postJson = async (url, payload) => {
                    const response = await fetch(url, {
                        method: 'POST',
                        credentials: 'same-origin',
                        keepalive: true,
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify(payload || {}),
                    });

                    let data = {};
                    try {
                        data = await response.json();
                    } catch (e) {
                        data = {};
                    }

                    if (!response.ok) {
                        throw new Error(data.message || 'Request failed');
                    }

                    return data;
                };

                const saveQuestion = async (questionId) => {
                    if (finalized || !interviewLive) return;
                    const pane = document.querySelector(`[data-question-pane="${questionId}"]`);
                    if (!pane) return;

                    const textArea = pane.querySelector('textarea.answer-input');
                    let selectedOption = null;
                    let answerText = null;

                    if (textArea) {
                        if (textArea.classList.contains('long-answer-tinymce')) {
                            answerText = getLongAnswerHtml(questionId);
                        } else {
                            answerText = textArea.value;
                        }
                        draftAnswers[questionId] = answerText;
                    } else {
                        const selected = pane.querySelector('input[type="radio"]:checked');
                        selectedOption = selected ? selected.value : null;
                    }

                    const hasText = answerText && (typeof answerText === 'string') && answerText.replace(/<[^>]*>/g, '').trim().length > 0;
                    answerStates[questionId] = (selectedOption || hasText) ? 'answered' : 'pending';
                    markNav();

                    await postJson(`{{ url('/interviews/session') }}/${sessionId}/questions/${questionId}/answer`, {
                        selected_option: selectedOption,
                        answer_text: answerText,
                    });
                };

                const submitInterview = async (mode) => {
                    if (finalized || !interviewLive) return;
                    try {
                        await postJson(`{{ url('/interviews/session') }}/${sessionId}/submit`, {mode});
                        showSubmittedState(mode);
                    } catch (error) {
                        finalized = false;
                        alert('Submission failed. Please try again.');
                    }
                };

                const startTimer = () => {
                    const interval = setInterval(async () => {
                        if (finalized || !interviewLive) {
                            clearInterval(interval);
                            return;
                        }
                        secondsLeft -= 1;
                        const minutes = String(Math.max(0, Math.floor(secondsLeft / 60))).padStart(2, '0');
                        const seconds = String(Math.max(0, secondsLeft % 60)).padStart(2, '0');
                        if (timerBadge) timerBadge.textContent = `${minutes}:${seconds}`;
                        if (secondsLeft <= 0) {
                            clearInterval(interval);
                            await submitInterview('timer_end');
                        }
                    }, 1000);
                };

                prevBtn?.addEventListener('click', () => {
                    if (!interviewLive) return;
                    showQuestion(currentIndex - 1);
                });
                nextBtn?.addEventListener('click', async () => {
                    if (!interviewLive) return;
                    const currentQuestionId = questionIds[currentIndex];
                    if (currentQuestionId) await saveQuestion(currentQuestionId);
                    showQuestion(currentIndex + 1);
                });

                submitBtn?.addEventListener('click', async () => {
                    if (!interviewLive) return;
                    for (const questionId of questionIds) {
                        await saveQuestion(questionId);
                    }
                    await submitInterview('manual');
                });

                navItems.forEach((item) => {
                    item.addEventListener('click', async () => {
                        if (!interviewLive) return;
                        const activeId = questionIds[currentIndex];
                        if (activeId) await saveQuestion(activeId);
                        showQuestion(Number(item.dataset.index));
                    });
                });

                document.querySelectorAll('.answer-input').forEach((input) => {
                    if (input.classList.contains('long-answer-tinymce')) {
                        return;
                    }
                    if (input.tagName === 'TEXTAREA') {
                        input.addEventListener('input', (e) => {
                            const questionId = Number(e.target.dataset.questionId);
                            if (!questionId) return;
                            draftAnswers[questionId] = e.target.value;
                        });
                    }
                    input.addEventListener('change', async (e) => {
                        if (!interviewLive) return;
                        const questionId = Number(e.target.dataset.questionId);
                        if (questionId) await saveQuestion(questionId);
                    });
                    input.addEventListener('blur', async (e) => {
                        if (!interviewLive) return;
                        const questionId = Number(e.target.dataset.questionId);
                        if (questionId) await saveQuestion(questionId);
                    });
                });

                document.getElementById('start-interview-btn')?.addEventListener('click', async () => {
                    if (cameraRequired) {
                        if (cameraVerified && interviewLive) {
                            return;
                        }

                        try {
                            await navigator.mediaDevices.getUserMedia({video: true, audio: false});
                            await postJson(`{{ url('/interviews/session') }}/${sessionId}/camera-verify`, {});
                            cameraVerified = true;
                        } catch (error) {
                            alert('Camera permission is required to start this interview.');
                            return;
                        }
                    }

                    if (!interviewLive) {
                        await postJson(`{{ url('/interviews/session') }}/${sessionId}/start`, {});
                    }
                    interviewLive = true;
                    startGate?.classList.add('d-none');
                    interviewContent?.classList.remove('d-none');
                    showQuestion(0);
                    markNav();
                    initAllLongEditors();
                    startTimer();
                });

                document.addEventListener('visibilitychange', async () => {
                    const now = Date.now();
                    if (now - tabSwitchGuardAt < 1200) {
                        return;
                    }

                    if (document.hidden && !finalized && interviewLive) {
                        tabSwitchGuardAt = now;
                        await submitInterview('tab_switch');
                    }
                });

                setInterval(async () => {
                    if (finalized || !interviewLive) return;
                    const payload = await postJson(`{{ url('/interviews/session') }}/${sessionId}/heartbeat`, {});
                    if (payload.finalized) {
                        showSubmittedState('timer_end');
                    }
                }, 15000);

                window.addEventListener('beforeunload', (event) => {
                    if (finalized || !interviewLive) return;
                    event.preventDefault();
                    event.returnValue = '';
                });

                document.querySelectorAll('textarea.answer-input').forEach((ta) => {
                    const id = Number(ta.dataset.questionId);
                    if (id) draftAnswers[id] = ta.value;
                });

                showQuestion(0);
                markNav();
                updateNavButtons();
                if (finalized) {
                    showSubmittedState();
                } else if (interviewLive) {
                    initAllLongEditors();
                    startTimer();
                }
            })();
        </script>
    @endpush
</x-layouts.interview>

