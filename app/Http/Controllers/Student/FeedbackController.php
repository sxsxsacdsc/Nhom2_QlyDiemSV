<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FeedbackController extends Controller
{
    private function studentId(): int
    {
        $id = auth()->user()->student_id;
        abort_unless($id, 404, 'Tài khoản chưa được liên kết với dữ liệu sinh viên.');

        return (int) $id;
    }

    public function index()
    {
        $feedbacks = Feedback::where('student_id', $this->studentId())
            ->latest()->paginate(10);

        return view('student.feedbacks.index', compact('feedbacks'));
    }

    public function create()
    {
        $this->studentId();

        return view('student.feedbacks.create');
    }

    public function store(Request $request)
    {
        $studentId = $this->studentId();

        $data = $request->validate([
            'category' => ['required', Rule::in(array_keys(Feedback::CATEGORIES))],
            'title' => ['required', 'string', 'max:150'],
            'content' => ['required', 'string', 'max:2000'],
        ], [
            'required' => 'Vui lòng nhập :attribute.',
            'max' => ':attribute tối đa :max ký tự.',
            'in' => ':attribute không hợp lệ.',
        ], [
            'category' => 'loại phản hồi',
            'title' => 'tiêu đề',
            'content' => 'nội dung',
        ]);

        Feedback::create($data + ['student_id' => $studentId, 'status' => 'pending']);

        return redirect()->route('student.feedbacks.index')
            ->with('success', 'Đã gửi phản hồi.');
    }

    public function show(Feedback $feedback)
    {
        // Sinh viên chỉ được xem phản hồi của chính mình
        abort_unless((int) $feedback->student_id === $this->studentId(), 404);

        // Đánh dấu đã xem khi sinh viên mở câu trả lời lần đầu
        if ($feedback->hasUnreadReply()) {
            $feedback->forceFill(['reply_viewed_at' => now()])->save();
        }

        return view('student.feedbacks.show', compact('feedback'));
    }
}
