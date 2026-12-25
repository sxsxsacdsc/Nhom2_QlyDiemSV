<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $feedbacks = Feedback::with('student')
            ->when(isset(Feedback::STATUSES[$status]), fn ($q) => $q->where('status', $status))
            ->latest()->paginate(10)->withQueryString();

        return view('admin.feedbacks.index', compact('feedbacks', 'status'));
    }

    public function show(Feedback $feedback)
    {
        // Đánh dấu đã xem khi quản trị viên mở phản hồi lần đầu
        if (! $feedback->viewed_at) {
            $feedback->forceFill(['viewed_at' => now()])->save();
        }

        $feedback->load('student.classRoom', 'replier');

        return view('admin.feedbacks.show', compact('feedback'));
    }

    public function update(Request $request, Feedback $feedback)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Feedback::STATUSES))],
            'reply' => ['nullable', 'required_if:status,resolved', 'string', 'max:2000'],
        ], [
            'reply.required_if' => 'Vui lòng nhập câu trả lời trước khi đánh dấu đã giải quyết.',
            'reply.max' => 'Câu trả lời tối đa 2000 ký tự.',
        ]);

        $reply = $data['reply'] ?? null;

        // Chỉ ghi người và thời điểm trả lời khi nội dung trả lời thay đổi
        if ($reply !== $feedback->reply) {
            $data['replied_by'] = $reply ? auth()->id() : null;
            $data['replied_at'] = $reply ? now() : null;
            // Báo lại cho sinh viên khi có câu trả lời mới
            $feedback->reply_viewed_at = null;
        }

        $feedback->update($data);

        return redirect()->route('admin.feedbacks.show', $feedback)
            ->with('success', 'Đã cập nhật phản hồi.');
    }
}
