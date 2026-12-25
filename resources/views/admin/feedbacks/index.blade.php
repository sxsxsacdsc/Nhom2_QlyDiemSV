@extends('layouts.app')

@section('content')
<div class="page-head"><h1 class="page-title">Phản hồi của sinh viên</h1></div>

<form method="GET" class="mb-3" style="max-width: 260px">
    <select name="status" class="form-select" onchange="this.form.submit()">
        <option value="">Tất cả trạng thái</option>
        @foreach(\App\Models\Feedback::STATUSES as $key => $label)
        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
        @endforeach
    </select>
</form>

<div class="table-card">
    <div class="card-head"><b>Danh sách phản hồi</b></div>
    <table class="data-table">
        <thead><tr><th>Ngày gửi</th><th>Sinh viên</th><th>Loại</th><th>Tiêu đề</th><th>Trạng thái</th><th>Xử lý</th></tr></thead>
        <tbody>
            @forelse($feedbacks as $row)
            <tr>
                <td>{{ $row->created_at->format('d/m/Y') }}</td>
                <td>{{ $row->student->student_code }} - {{ $row->student->full_name }}</td>
                <td>{{ \App\Models\Feedback::CATEGORIES[$row->category] }}</td>
                <td>
                    {{ $row->title }}
                    @if(! $row->viewed_at)<span class="badge bg-danger">Mới</span>@endif
                </td>
                <td>{{ \App\Models\Feedback::STATUSES[$row->status] }}</td>
                <td><a href="{{ route('admin.feedbacks.show', $row) }}" class="icon-btn"><i class="bi bi-pencil-square"></i></a></td>
            </tr>
            @empty
            <tr><td colspan="6" class="empty">Chưa có phản hồi nào</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pager">{{ $feedbacks->links() }}</div>
</div>
@endsection
