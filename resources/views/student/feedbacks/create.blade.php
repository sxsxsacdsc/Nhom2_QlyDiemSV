@extends('layouts.app')

@section('content')
<x-form-card title="Gửi phản hồi">
    @if($errors->any())
    <div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif

    <form method="POST" action="{{ route('student.feedbacks.store') }}">
        @csrf
        <label class="form-label">Loại phản hồi</label>
        <select name="category" class="form-select mb-3">
            @foreach(\App\Models\Feedback::CATEGORIES as $key => $label)
            <option value="{{ $key }}" @selected(old('category') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <label class="form-label">Tiêu đề</label>
        <input name="title" class="form-control mb-3" maxlength="150" value="{{ old('title') }}" required>
        <label class="form-label">Nội dung</label>
        <textarea name="content" class="form-control mb-3" rows="6" maxlength="2000" required>{{ old('content') }}</textarea>
        <button class="btn btn-primary">Gửi</button>
        <a href="{{ route('student.feedbacks.index') }}" class="btn btn-light">Quay lại</a>
    </form>
</x-form-card>
@endsection
