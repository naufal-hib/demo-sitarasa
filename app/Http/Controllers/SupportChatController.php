<?php

namespace App\Http\Controllers;


use App\Models\SupportChat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SupportChatController extends Controller
{
    /**
     * Get all chats for widget
     */
    public function getChats(Request $request)
    {
        try {
            $category = $request->get('category');

            $query = SupportChat::with(['user:id,name', 'user.roles'])
                ->visible()
                ->latest();

            if ($category && $category !== 'all') {
                $query->byCategory($category);
            }

            $chats = $query->get()->map(function ($chat) {
                return [
                    'id' => $chat->id,
                    'category' => $chat->category,
                    'title' => $chat->title,
                    'message' => $chat->message,
                    'answer' => $chat->answer,
                    'status' => $chat->status,
                    'status_text' => $chat->status_text,
                    'user_display' => $chat->user_display,
                    'created_at' => $chat->created_at->diffForHumans(),
                    'user' => [
                        'name' => $chat->user->name,
                        'role' => $chat->user->getRoleDisplayName()
                    ]
                ];
            });

            // Get slot info
            $slots = [
                'question' => SupportChat::getSlotInfo('question'),
                'suggestion' => SupportChat::getSlotInfo('suggestion')
            ];

            // Check user submission status
            $userStatus = null;
            if (Auth::check()) {
                $userStatus = [
                    'question' => SupportChat::canUserSubmit(Auth::id(), 'question'),
                    'suggestion' => SupportChat::canUserSubmit(Auth::id(), 'suggestion')
                ];
            }

            return response()->json([
                'success' => true,
                'chats' => $chats,
                'slots' => $slots,
                'userCanSubmit' => $userStatus
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data'
            ], 500);
        }
    }

    /**
     * Store new chat
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|in:question,suggestion',
            'title' => 'required|string|max:255|min:5',
            'message' => 'required|string|max:1000|min:10'
        ], [
            'title.required' => 'Judul harus diisi',
            'title.min' => 'Judul minimal 5 karakter',
            'message.required' => 'Detail harus diisi',
            'message.min' => 'Detail minimal 10 karakter'
        ]);

        DB::beginTransaction();
        try {
            // Check if user can submit
            if (!SupportChat::canUserSubmit(Auth::id(), $validated['category'])) {
                $categoryLabel = $validated['category'] === 'question' ? 'pertanyaan' : 'usulan';

                // Check specific reason
                $hasUnanswered = SupportChat::where('user_id', Auth::id())
                    ->where('category', $validated['category'])
                    ->whereNull('answer')
                    ->exists();

                if ($hasUnanswered) {
                    throw new \Exception("Anda masih memiliki {$categoryLabel} yang belum dijawab");
                } else {
                    throw new \Exception("Slot {$categoryLabel} sudah penuh (maksimal 5)");
                }
            }

            $chat = SupportChat::create([
                'user_id' => Auth::id(),
                'category' => $validated['category'],
                'title' => $validated['title'],
                'message' => $validated['message']
            ]);

            DB::commit();

            $categoryLabel = $validated['category'] === 'question' ? 'Pertanyaan' : 'Usulan';

            return response()->json([
                'success' => true,
                'message' => "{$categoryLabel} berhasil dikirim"
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Generate WhatsApp link for bug report
     */
    public function generateBugReportLink(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:100',
            'message' => 'required|string|max:500|min:10'
        ]);

        $user = Auth::user();
        $phoneNumber = '62895397978257';

        $waMessage = "*LAPORAN BUG SISTEM*\n";
        $waMessage .= "========================\n\n";
        $waMessage .= "📋 *INFORMASI PELAPOR*\n";
        $waMessage .= "Nama: {$user->name}\n";
        $waMessage .= "Role: {$user->getRoleDisplayName()}\n";

        if ($user->village) {
            $waMessage .= "Desa: {$user->village->village}\n";
        }
        if ($user->group) {
            $waMessage .= "Kelompok: {$user->group->group}\n";
        }

        $waMessage .= "\n🐛 *DETAIL BUG*\n";
        $waMessage .= "Kategori: {$validated['category']}\n";
        $waMessage .= "URL: " . $request->header('referer', url()->current()) . "\n";
        $waMessage .= "Waktu: " . now()->format('d/m/Y H:i:s') . "\n\n";
        $waMessage .= "📝 *DESKRIPSI MASALAH*\n";
        $waMessage .= "{$validated['message']}\n\n";
        $waMessage .= "_Dikirim dari Sistem Pendataan Generus_";

        $waLink = "https://wa.me/{$phoneNumber}?text=" . urlencode($waMessage);

        return response()->json([
            'success' => true,
            'link' => $waLink
        ]);
    }

    /**
     * Admin page to manage chats
     */
    public function index(Request $request)
    {
        $query = SupportChat::with(['user', 'answeredBy']);

        // Filter by category
        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        // Filter by status
        if ($request->has('status')) {
            if ($request->status === 'answered') {
                $query->whereNotNull('answer');
            } elseif ($request->status === 'unanswered') {
                $query->whereNull('answer');
            }
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $chats = $query->latest()->paginate(10);

        // Get statistics
        $stats = [
            'total' => SupportChat::count(),
            'unanswered' => SupportChat::whereNull('answer')->count(),
            'questions' => SupportChat::where('category', 'question')->count(),
            'suggestions' => SupportChat::where('category', 'suggestion')->count()
        ];

        return view('support-chat.index', compact('chats', 'stats'));
    }

    /**
     * Answer a chat (superadmin only)
     */
    public function answer(Request $request, SupportChat $supportChat)
    {
        // Check if user is superadmin
        if (!Auth::user()->hasRole('superadmin')) {
            abort(403);
        }

        $validated = $request->validate([
            'answer' => 'required|string|max:1000'
        ]);

        try {
            $supportChat->update([
                'answer' => $validated['answer'],
                'answered_by' => Auth::id(),
                'answered_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Jawaban berhasil disimpan'
            ]);
        } catch (\Exception $e) {
            Log::error('Error saving answer: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan jawaban: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a chat (superadmin only)
     */
    public function destroy(SupportChat $supportChat)
    {
        // Check if user is superadmin
        if (!Auth::user()->roles->pluck('name')->contains('superadmin')) {
            abort(403);
        }

        try {
            $supportChat->delete();

            return back()->with('success', 'Chat berhasil dihapus');
        } catch (\Exception $e) {
            Log::error('Error deleting support chat: ' . $e->getMessage());

            return back()->with('error', 'Gagal menghapus chat: ' . $e->getMessage());
        }
    }

    /**
     * Toggle visibility (superadmin only)
     */
    public function toggleVisibility(SupportChat $supportChat)
    {
        // Check if user is superadmin
        if (!Auth::user()->roles->pluck('name')->contains('superadmin')) {
            abort(403);
        }

        try {
            $supportChat->update([
                'is_visible' => !$supportChat->is_visible
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Visibility berhasil diubah'
            ]);
        } catch (\Exception $e) {
            Log::error('Error toggling visibility: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah visibility: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show(SupportChat $supportChat)
    {
        $supportChat->load(['user', 'answeredBy']);

        return response()->json([
            'id' => $supportChat->id,
            'category' => $supportChat->category,
            'category_label' => $supportChat->category_label,
            'title' => $supportChat->title,
            'message' => $supportChat->message,
            'answer' => $supportChat->answer,
            'created_at' => $supportChat->created_at->format('d M Y H:i'),
            'answered_at' => $supportChat->answered_at?->format('d M Y H:i'),
            'user' => [
                'name' => $supportChat->user->name,
                'role' => $supportChat->user->getRoleDisplayName()
            ],
            'answered_by' => $supportChat->answeredBy ? [
                'name' => $supportChat->answeredBy->name
            ] : null
        ]);
    }
}
