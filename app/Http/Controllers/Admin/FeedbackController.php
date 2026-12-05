<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    public function index(): View
    {
        return view('admin.feedbacks.index', [
            'feedbacks' => Feedback::with('user')->latest()->paginate(20),
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->update(['status' => 'read']);
        Cache::forget('admin.unread_feedbacks_count');

        return redirect()->route('admin.feedbacks.index')
            ->with('success', 'Pesan ditandai telah dibaca.');
    }
}
