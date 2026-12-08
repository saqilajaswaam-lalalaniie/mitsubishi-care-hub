<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reply;

class ReplyController extends Controller
{
    public function store(Request $request, $discussionId)
    {
        // Validasi input balasan
        $request->validate([
            'reply' => 'required|string|max:1000',
        ]);

        // Simpan balasan ke dalam database
        Reply::create([
            'discussion_id' => $discussionId,
            'user_id' => auth()->id(),
            'content' => $request->reply,
        ]);

        return redirect()->back()->with('success', 'Solusi berhasil dikirim ke pengguna!');
    }

    public function destroy($id)
    {
        $reply = Reply::findOrFail($id);

        // Pastikan hanya pemilik balasan atau admin yang bisa menghapus
        if (auth()->id() !== $reply->user_id && auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses untuk menghapus balasan ini.');
        }

        $reply->delete();

        return redirect()->back()->with('success', 'Balasan berhasil dihapus.');
    }
}