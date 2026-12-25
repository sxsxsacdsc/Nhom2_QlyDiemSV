@extends('layouts.app')

@section('content')
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<div class="page-head"><h1 class="page-title">Phản hồi ý kiến</h1></div>

<div class="table-card">
    <div class="card-head">
        <b>Phản hồi đã gửi</b>
        <a href="{{ route('student.feedbacks.create') }}" class="btn-primary-soft">Gửi phản hồi</a>
    </div>
    <table class="data-table">
        <thead><tr><th>Ngày gửi</th><th>Loại</th><th>Tiêu đề</th><th>Trạng thái</th><th>Xem</th></tr></thead>
        <tbody>
            @forelse($feedbacks as $row)
            <tr>
                <td>{{ $row->created_at->format('d/m/Y') }}</td>
                <td>{{ \App\Models\Feedback::CATEGORIES[$row->category] }}</td>
                <td>
                    {{ $row->title }}
                    @if($row->hasUnreadReply())<span class="badge bg-danger">Trả lời mới</span>@endif
                </td>
                <td>{{ \App\Models\Feedback::STATUSES[$row->status] }}</td>
                <td><a href="{{ route('student.feedbacks.show', $row) }}" class="icon-btn"><i class="bi bi-eye"></i></a></td>
            </tr>
            @empty
            <tr><td colspan="5" class="empty">Bạn chưa gửi phản hồi nào</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pager">{{ $feedbacks->links() }}</div>
</div>
@endsection
