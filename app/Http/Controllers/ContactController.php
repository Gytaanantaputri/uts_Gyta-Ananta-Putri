<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Tampilkan semua pesan contact.
     */
    public function index()
    {
        $contacts = Contact::latest()->paginate(10);
        return view('contacts.index', compact('contacts'));
    }

    /**
     * Tampilkan form untuk mengirim pesan.
     */
    public function create()
    {
        return view('contacts.create');
    }

    /**
     * Simpan pesan baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'subject' => 'nullable|string|max:150',
            'message' => 'required|string|max:1000',
        ]);

        Contact::create($validated);

        return redirect()->route('contacts.create')->with('success', 'Pesan kamu berhasil dikirim! 💌');
    }

    /**
     * Hapus pesan tertentu.
     */
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('contacts.index')->with('success', 'Pesan berhasil dihapus 🗑️');
    }
}
