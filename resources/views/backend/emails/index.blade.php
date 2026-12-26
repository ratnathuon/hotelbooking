@extends('layouts.backend')

@section('content')
<div class="container-xxl py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h6 class="section-title text-start text-primary text-uppercase">Email Preview</h6>
                <h1 class="mb-0">Sent <span class="text-primary text-uppercase">Emails</span></h1>
            </div>
            @if ($emails->isNotEmpty())
                <form method="POST" action="{{ route('backend.emails.clear') }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">Clear Inbox</button>
                </form>
            @endif
        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if ($emails->isEmpty())
            <div class="alert alert-info">
                No sent emails recorded yet. Submit a booking or approve/decline/cancel a booking to see the rendered emails here.
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="list-group shadow-sm">
                        @foreach ($emails as $email)
                            <a href="{{ route('backend.emails.index', ['email' => $email->id]) }}"
                               class="list-group-item list-group-item-action {{ $selectedEmail && $selectedEmail->id === $email->id ? 'active' : '' }}">
                                <div class="d-flex w-100 justify-content-between">
                                    <strong class="text-truncate me-2">{{ $email->to }}</strong>
                                    <small>{{ $email->created_at?->format('H:i:s') }}</small>
                                </div>
                                <div class="small text-truncate">{{ $email->subject }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-8">
                    @if ($selectedEmail)
                        <div class="card shadow-sm">
                            <div class="card-header bg-white">
                                <div class="fw-bold">{{ $selectedEmail->subject }}</div>
                                <div class="small text-muted">
                                    To: <strong>{{ $selectedEmail->to }}</strong> &middot;
                                    Sent: {{ $selectedEmail->created_at?->format('Y-m-d H:i:s') }}
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <iframe
                                    src="{{ route('backend.emails.preview', $selectedEmail) }}"
                                    title="Email Preview"
                                    style="width: 100%; min-height: 460px; border: 0; background: #fff;">
                                </iframe>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
