<?php

namespace App\Http\Controllers;

use App\Models\PartnershipApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PartnershipController extends Controller
{
    public function form() { return view('partnership'); }

    public function store(Request $r)
    {
        $r->merge(['whatsapp' => preg_replace('/[\s\-().]/', '', (string) $r->input('whatsapp'))]);

        $data = $r->validate([
            'organizer_name' => 'required|string|max:120',
            'company' => 'nullable|string|max:150',
            'contact_name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'whatsapp' => ['required', 'regex:/^(\+62|62|0)8\d{7,12}$/'],
            'event_type' => ['required', Rule::in(PartnershipApplication::EVENT_TYPES)],
            'expected_visitors' => 'required|integer|min:1|max:1000000',
            'event_date' => 'required|date|after_or_equal:today',
            'location' => 'required|string|max:200',
            'description' => 'nullable|string|max:3000',
            'document' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,jpg,jpeg,png|max:5120',
        ], [
            'required' => ':attribute wajib diisi.',
            'email' => 'Format email belum benar.',
            'whatsapp.regex' => 'Nomor WhatsApp belum benar, contoh: 081234567890.',
            'integer' => ':attribute harus berupa angka.',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute terlalu panjang atau terlalu besar.',
            'event_date.after_or_equal' => 'Tanggal pelaksanaan tidak boleh sudah lewat.',
            'mimes' => 'Dokumen harus PDF, DOC, DOCX, PPT, PPTX, JPG, atau PNG.',
            'document.max' => 'Ukuran dokumen maksimal 5 MB.',
            'document.uploaded' => 'Dokumen gagal diunggah. Periksa ukuran berkas (maksimal 5 MB).',
            'in' => ':attribute tidak valid.',
            'date' => ':attribute tidak valid.',
        ], [
            'organizer_name' => 'Nama penyelenggara', 'company' => 'Nama perusahaan', 'contact_name' => 'Nama penanggung jawab',
            'email' => 'Email', 'whatsapp' => 'Nomor WhatsApp', 'event_type' => 'Jenis event',
            'expected_visitors' => 'Perkiraan pengunjung', 'event_date' => 'Tanggal pelaksanaan', 'location' => 'Lokasi event',
            'description' => 'Deskripsi', 'document' => 'Dokumen',
        ]);

        unset($data['document']);
        if ($file = $r->file('document')) {
            // disk "local" = privat (storage/app/private), hanya bisa diunduh admin
            $data['document_path'] = $file->store('partnerships', 'local');
            $data['document_name'] = mb_substr($file->getClientOriginalName(), 0, 200);
        }

        PartnershipApplication::create($data + ['user_id' => $r->user()?->id]);

        return redirect()->route('partnership')->with('ok', 'Pengajuan kerja sama berhasil dikirim.');
    }

    private function admin(Request $r): void { abort_unless($r->user()->is_admin, 403); }

    public function index(Request $r)
    {
        $this->admin($r);
        $status = array_key_exists((string) $r->query('status'), PartnershipApplication::STATUSES) ? $r->query('status') : null;

        return view('admin.partnerships', [
            'status' => $status,
            'items' => PartnershipApplication::when($status, fn ($q) => $q->where('status', $status))->latest('id')->get(),
        ]);
    }

    public function show(Request $r, PartnershipApplication $application)
    {
        $this->admin($r);

        return view('admin.partnership', ['a' => $application]);
    }

    public function update(Request $r, PartnershipApplication $application)
    {
        $this->admin($r);
        $application->update($r->validate(['status' => ['required', Rule::in(array_keys(PartnershipApplication::STATUSES))]]));

        return back()->with('ok', 'Status pengajuan diperbarui.');
    }

    public function document(Request $r, PartnershipApplication $application)
    {
        $this->admin($r);
        abort_unless($application->document_path && Storage::disk('local')->exists($application->document_path), 404);

        return Storage::disk('local')->download($application->document_path, $application->document_name);
    }
}
