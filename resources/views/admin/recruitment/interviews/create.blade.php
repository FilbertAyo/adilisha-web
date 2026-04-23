<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">Create Interview</h5>
        <a href="{{ route('admin.recruitment.interviews.index') }}" class="btn btn-secondary">Back</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.recruitment.interviews.store') }}" class="row g-3">
                @csrf
                @include('admin.recruitment.interviews.partials.form-fields', ['interview' => null])
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Create Interview</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

