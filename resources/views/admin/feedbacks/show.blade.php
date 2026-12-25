@extends('layouts.app')

@section('content')
<x-form-card title="Xử lý phản hồi">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())
    <div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif

    <h5>{{ $feedback->title }}</h5>
    <p class="text-muted">
        {{ $feedback->student->student_code }} - {{ $feedback->student->full_name }}
        ({{ $feedback->student->classRoom->name ?? 'Chưa có lớp' }}) ·
        {{ \App\Models\Feedback::CATEGORIES[$feedback->category] }} ·
        {{ $feedback->created_at->format('d/m/Y') }}
    </p>
    <p style="white-space: pre-line">{{ $feedback->content }}</p>
    <hr>
    <form method="POST" action="{{ route('admin.feedbacks.update', $feedback) }}">
        @csrf @method('PUT')
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select mb-3">
            @foreach(\App\Models\Feedback::STATUSES as $key => $label)
            <option value="{{ $key }}" @selected(old('status', $feedback->status) === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <label class="form-label">Câu trả lời</label>
        <textarea name="reply" class="form-control mb-3" rows="5" maxlength="2000">{{ old('reply', $feedback->reply) }}</textarea>
        <button class="btn btn-primary">Lưu</button>
        <a href="{{ route('admin.feedbacks.index') }}" class="btn btn-light">Quay lại</a>
    </form>
</x-form-card>
@endsection
