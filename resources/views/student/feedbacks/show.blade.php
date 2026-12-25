@extends('layouts.app')

@section('content')
<x-form-card title="Chi tiết phản hồi">
    <h5>{{ $feedback->title }}</h5>
    <p class="text-muted">
        {{ \App\Models\Feedback::CATEGORIES[$feedback->category] }} ·
        {{ $feedback->created_at->format('d/m/Y') }} ·
        {{ \App\Models\Feedback::STATUSES[$feedback->status] }}
    </p>
    <p style="white-space: pre-line">{{ $feedback->content }}</p>
    <hr>
    <b>Trả lời của nhà trường</b>
    <p style="white-space: pre-line">{{ $feedback->reply ?? 'Chưa có câu trả lời.' }}</p>
    <a href="{{ route('student.feedbacks.index') }}" class="btn btn-light">Quay lại</a>
</x-form-card>
@endsection
