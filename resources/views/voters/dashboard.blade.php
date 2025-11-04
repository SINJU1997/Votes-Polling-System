@extends('voters.layout')
@section('content')
<div class="container mt-4 mb-4">
    <h2>Active Polls</h2>

    @php
    use Carbon\Carbon;

    // Active polls: current time is before the end of expire_date
    $activePolls = $polls->filter(function($poll) {
    $expireEndOfDay = Carbon::parse($poll->expire_date)->endOfDay();
    return now()->lt($expireEndOfDay);
    });
    @endphp

    <!-- Active Polls -->
    @if($polls->isEmpty())
    <p>No active polls available at the moment.</p>
    @else
    @foreach($polls as $poll)
    @php
    $isExpired = $poll->is_expired;
    $daysLeft = $poll->days_left;
    @endphp

    <div class="list-group-item full-border-item mt-3" style="border: 1px solid; border-radius: 7px;">
        <h5>{{ $poll->question }}</h5>

        @if($isExpired)
        <p class="text-danger"><strong>This poll has expired.</strong></p>
        @foreach(['option1','option2','option3','option4'] as $opt)
        @if(!empty($poll->$opt))
        <div class="form-check">
            <input class="form-check-input" type="radio" disabled>
            <label class="form-check-label">{{ $poll->$opt }}</label>
        </div>
        @endif
        @endforeach
        <small class="d-block mt-2">
            Expired on: {{ \Carbon\Carbon::parse($poll->expire_date)->format('d M, Y g:i A') }}
        </small>

        @elseif($poll->has_voted)
        <p class="text-success mt-2"><strong>You’ve already voted in this poll.</strong></p>
        @foreach(['option1','option2','option3','option4'] as $opt)
        @if(!empty($poll->$opt))
        <div class="form-check">
            <input class="form-check-input" type="radio" disabled @if($poll->user_vote == $opt) checked @endif>
            <label class="form-check-label">{{ $poll->$opt }}</label>
        </div>
        @endif
        @endforeach
        <small class="d-block mt-2">
            Expires on: {{ \Carbon\Carbon::parse($poll->expire_date)->format('d M, Y g:i A') }}
            @if($daysLeft >=0 && $daysLeft <=3)
                <span class="badge bg-danger ms-2">Expiring Soon</span>
                @endif
        </small>

        @else
        <form action="/polls/{{ $poll->id }}/vote" method="POST">
            @csrf
            @foreach(['option1','option2','option3','option4'] as $opt)
            @if(!empty($poll->$opt))
            <div class="form-check">
                <input class="form-check-input" type="radio" name="option" value="{{ $opt }}" id="{{ $opt }}-{{ $poll->id }}" required>
                <label class="form-check-label" for="{{ $opt }}-{{ $poll->id }}">{{ $poll->$opt }}</label>
            </div>
            @endif
            @endforeach
            <button type="submit" class="btn btn-primary btn-sm mt-2">Vote</button>
        </form>
        <small class="d-block mt-2">
            Expires on: {{ \Carbon\Carbon::parse($poll->expire_date)->format('d M, Y g:i A') }}
            @if($daysLeft >=0 && $daysLeft <=3)
                <span class="badge bg-danger ms-2">Expiring Soon</span>
                @endif
        </small>
        @endif
    </div>
    @endforeach

    <!-- Pagination -->
    <div class="mt-4">
        {{ $polls->links('pagination::bootstrap-5') }}
    </div>
    @endif

</div>
@endsection