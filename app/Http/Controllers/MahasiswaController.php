<?php

namespace App\Http\Controllers;

use App\Models\Lecturer;
use App\Models\AdvisorSubmission;
use App\Models\Notification;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function dashboard()
    {
        $student = auth()->user()->student;

        if (!$student) {
            abort(403, 'Student profile not found.');
        }

        $submissions = AdvisorSubmission::where('student_id', $student->id)
            ->with('lecturer.user')
            ->latest()
            ->get();

        $approvedAdvisor = $submissions->where('status', 'approved')->first();
        $canSubmitMore   = $student->canSubmitMore();

        // notif unread (ambil 5)
        $notifications = auth()->user()->notifications()->unread()->latest()->take(5)->get();

        // list dosen kuota
        $lecturers = Lecturer::with('user')->get();

        return view('dashboard', compact(
            'student',
            'submissions',
            'approvedAdvisor',
            'canSubmitMore',
            'notifications',
            'lecturers'
        ));
    }

    public function browseLecturers(Request $request)
    {
        $query = Lecturer::with('user')->where('quota', '>', 0);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('expertise', 'like', "%{$search}%")
                  ->orWhere('specialization', 'like', "%{$search}%");
            });
        }

        $lecturers = $query->get();

        return view('mahasiswa.browse-lecturers', compact('lecturers'));
    }

    public function submitRequest(Request $request)
    {
        $student = auth()->user()->student;

        if (!$student->canSubmitMore()) {
            return back()->with('error', 'You have reached the maximum submission limit (3).');
        }

        $validated = $request->validate([
            'lecturer_id'    => 'required|exists:lecturers,id',
            'research_topic' => 'required|string',
            'priority'       => 'required|integer|min:1|max:3',
        ]);

        // Check if already submitted to this lecturer
        $existing = AdvisorSubmission::where('student_id', $student->id)
            ->where('lecturer_id', $validated['lecturer_id'])
            ->exists();

        if ($existing) {
            return back()->with('error', 'You have already submitted a request to this lecturer.');
        }

        // ✅ buat submission
        $submission = AdvisorSubmission::create([
            'student_id'     => $student->id,
            'lecturer_id'    => $validated['lecturer_id'],
            'research_topic' => $validated['research_topic'],
            'priority'       => $validated['priority'],
            'status'         => 'pending',
        ]);

        // ✅ ambil dosen tujuan
        $lecturer = Lecturer::with('user')->find($validated['lecturer_id']);

        // ✅ buat notif ke dosen (ADA LINK langsung ke permintaan)
        if ($lecturer && $lecturer->user) {
            Notification::create([
                'user_id'  => $lecturer->user->id,
                'type'     => 'new_submission',
                'message'  => "Ada pengajuan bimbingan baru dari {$student->user->name}. Topik: {$validated['research_topic']}",
                'data'     => [
                    'submission_id'  => $submission->id,
                    'student_name'   => $student->user->name,
                    'research_topic' => $validated['research_topic'],
                    'priority'       => $validated['priority'],
                    'url'            => route('dosen.requests'),
                ],
            ]);
        }

        return redirect()->route('mahasiswa.submissions')->with('success', 'Submission sent successfully!');
    }

    public function submissions()
    {
        $student = auth()->user()->student;

        $submissions = AdvisorSubmission::where('student_id', $student->id)
            ->with('lecturer.user')
            ->latest()
            ->get();

        return view('mahasiswa.submissions', compact('submissions'));
    }

    // ✅ hapus submission hanya jika REJECTED
    public function deleteSubmission($id)
    {
        $student = auth()->user()->student;

        $submission = AdvisorSubmission::where('id', $id)
            ->where('student_id', $student->id)
            ->firstOrFail();

        if ($submission->status !== 'rejected') {
            return back()->with('error', 'Pengajuan hanya bisa dihapus jika statusnya DITOLAK.');
        }

        $submission->delete();

        return redirect()->route('mahasiswa.submissions')
            ->with('success', 'Pengajuan yang ditolak berhasil dihapus. Silakan ajukan ke dosen lain.');
    }

    public function notifications()
    {
        $notifications = auth()->user()->notifications()->latest()->paginate(20);
        return view('mahasiswa.notifications', compact('notifications'));
    }

    public function markNotificationAsRead($id)
    {
        $notification = Notification::where('user_id', auth()->id())->findOrFail($id);
        $notification->markAsRead();

        return back();
    }
}
