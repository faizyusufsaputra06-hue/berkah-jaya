<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::latest()->paginate(10);

        return view('admin.messages.index', compact('messages'));
    }

    public function show(Message $pesan)
    {
        if (! $pesan->dibaca) {
            $pesan->update(['dibaca' => true]);
        }

        return view('admin.messages.show', ['message' => $pesan]);
    }

    public function destroy(Message $pesan)
    {
        $pesan->delete();

        return redirect()->route('admin.pesan.index')
            ->with('success', 'Pesan berhasil dihapus.');
    }
}
