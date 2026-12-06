<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    /**
     * Daftar pesan, dengan filter "belum dibaca".
     */
    public function index(Request $request)
    {
        $filter = $request->query('filter') === 'unread' ? 'unread' : 'all';

        $query = ContactMessage::query()->latest()->orderByDesc('id');

        if ($filter === 'unread') {
            $query->whereNull('read_at');
        }

        return view('admin.messages.index', [
            'messages' => $query->paginate(10)->withQueryString(),
            'filter' => $filter,
            'totalCount' => ContactMessage::count(),
            'unreadCount' => ContactMessage::whereNull('read_at')->count(),
        ]);
    }

    /**
     * Baca satu pesan. Pesan yang belum dibaca otomatis ditandai sudah dibaca.
     */
    public function show(ContactMessage $message)
    {
        if (is_null($message->read_at)) {
            // read_at tidak ada di $fillable (pengunjung tidak boleh mengisinya),
            // jadi diisi lewat forceFill dari kode admin ini.
            $message->forceFill(['read_at' => now()])->save();
        }

        return view('admin.messages.show', [
            'message' => $message,
        ]);
    }

    /**
     * Tandai pesan sebagai belum dibaca.
     */
    public function markUnread(ContactMessage $message): RedirectResponse
    {
        $message->forceFill(['read_at' => null])->save();

        return redirect()
            ->route('admin.messages.index')
            ->with('status', 'Pesan dari "' . $message->name . '" ditandai belum dibaca.');
    }

    /**
     * Hapus pesan.
     */
    public function destroy(ContactMessage $message): RedirectResponse
    {
        $name = $message->name;

        $message->delete();

        return redirect()
            ->route('admin.messages.index')
            ->with('status', 'Pesan dari "' . $name . '" berhasil dihapus.');
    }
}