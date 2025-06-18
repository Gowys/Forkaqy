<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FaqController extends Controller
{
    // Menampilkan semua FAQ
    public function index()
    {
        $adminFaqs = Faq::where(function ($query) {
            $query->where('type', 'admin_created')
                ->orWhere(function ($q) {
                    $q->where('type', 'guest_question')
                        ->where('status', 'answered');
                });
        })->orderBy('order')->get();

        $guestQuestions = Faq::where('type', 'guest_question')
            ->where('status', '!=', 'answered')
            ->latest()
            ->get();

        return view('admin.dashboard-faq', compact('adminFaqs', 'guestQuestions'));
    }

    // Menyimpan FAQ yang dibuat admin
    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'status' => 'required|in:published,draft'
        ]);

        Faq::create([
            'question' => $request->question,
            'answer' => $request->answer,
            'order' => Faq::count() + 1,
            'type' => 'admin_created',
            'status' => $request->status,
            'is_visible' => $request->status === 'published'
        ]);

        return redirect()->route('admin.faq')->with('success', 'FAQ added successfully!');
    }

    // Menyimpan pertanyaan dari guest
    public function storeGuestQuestion(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'email' => 'required|email',
        ]);

        Faq::create([
            'question' => $request->question,
            'answer' => '',
            'type' => 'guest_question',
            'status' => 'draft',
            'guest_email' => $request->email,
            'is_visible' => false
        ]);

        return redirect()->back()->with('success', 'Your question has been submitted!');
    }

    // Update FAQ
    public function update(Request $request, $id)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'status' => 'required|in:draft,published,archived,answered'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $faq = Faq::findOrFail($id);

            $updateData = [
                'question' => $request->question,
                'answer' => $request->answer,
                'status' => $request->status
            ];

            // Jika pertanyaan dari guest dijawab
            if ($faq->type === 'guest_question') {
                if ($request->status === 'published') {
                    $updateData['type'] = 'admin_created';
                    $updateData['is_visible'] = true;
                } elseif ($request->status === 'answered') {
                    $updateData['is_visible'] = false;
                }
            }

            $faq->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'FAQ updated successfully',
                'data' => $faq
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update FAQ',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Hapus FAQ
    public function destroy($id)
    {
        $faq = Faq::findOrFail($id);
        $faq->delete();

        return redirect()->route('admin.faq')->with('success', 'FAQ deleted successfully!');
    }

    // Update urutan FAQ
    public function updateOrder(Request $request)
    {
        try {
            foreach ($request->order as $position => $id) {
                Faq::where('id', $id)->update(['order' => $position + 1]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Order updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update order',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}