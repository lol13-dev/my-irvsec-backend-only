<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Support;
use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;

class FormController extends Controller
{
    public function showForm()
    {
        return view('frontend.contact-resources.index');
    }

    public function submitForm(Request $request)
    {
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'email' => 'required|email:rfc,dns|max:255',
            'comments' => 'required|string|min:10|max:1000'
        ], [
            'first_name.required' => 'Nama depan wajib diisi',
            'last_name.required' => 'Nama belakang wajib diisi',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Format email tidak valid',
            'comments.required' => 'Komentar tidak boleh kosong',
            'comments.min' => 'Komentar minimal 10 karakter',
            'comments.max' => 'Komentar maksimal 1000 karakter',
        ]);

        try {

            Support::create($validatedData);

            // Mail::to('support@irvawareness.org')
            //     ->send(new ContactFormMail($validatedData));
            return redirect()->route('frontend.success.index')->with('status', 'success');

        } catch (\Exception $e) {
            \Log::error('Gagal mengirim email formulir kontak: ' . $e->getMessage());
            return redirect()->route('frontend.contact-resources.index')->with('error', 'Maaf, terjadi kesalahan saat mengirim pesan Anda. Mohon coba lagi nanti.');
        }

    }


    public function showSuccessPage()
    {
        return view('frontend.success.index');
    }
}