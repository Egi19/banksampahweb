<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    // Menyimpan feedback dari frontend
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'pesan' => 'required|string|max:1000',
        ]);

        Feedback::create($validated);

        // Redirect ke home dengan pesan sukses
        return redirect('/')->with('feedback_success', true);
    }

    // Menampilkan semua feedback (untuk admin, dengan pencarian)
    public function index(Request $request)
    {
        $query = Feedback::query();
        if ($request->q) {
            $q = $request->q;
            $query->where(function($qr) use ($q) {
                $qr->where('nama', 'like', "%$q%")
                   ->orWhere('email', 'like', "%$q%")
                   ->orWhere('pesan', 'like', "%$q%") ;
            });
        }
        $feedback = $query->latest()->paginate(20);
        return view('pages.admin.feedback.index', compact('feedback'));
    }

    // Menghapus feedback
    public function destroy($id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->delete();
        return redirect()->route('admin.feedback.index')->with('success', 'Feedback berhasil dihapus.');
    }
}
