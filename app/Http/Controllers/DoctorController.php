<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Models\AppNotification;
use App\Models\Appointment;
use App\Models\ChatMessage;
use App\Models\Consultation;
use App\Models\Homecare;
use App\Models\MedicalRecord;
use App\Models\Pet;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DoctorController extends Controller
{
    use HandlesUploads;

    public function dashboard()
    {
        $doctor = Auth::user();
        $activeConsultations = $doctor->doctorConsultations()->where('status', 'active')->with(['user', 'pet'])->latest()->get();
        $upcomingAppointments = $doctor->doctorAppointments()->whereIn('status', ['pending', 'confirmed', 'in_progress'])->with(['user', 'pet'])->orderBy('appointment_date')->get();
        $assignedHomecares = $doctor->doctorHomecares()->whereIn('status', ['pending', 'confirmed', 'on_the_way'])->with(['user', 'pet'])->get();
        $recordsCount = MedicalRecord::where('doctor_id', $doctor->id)->count();

        return view('doctor.dashboard', compact(
            'doctor',
            'activeConsultations',
            'upcomingAppointments',
            'assignedHomecares',
            'recordsCount'
        ));
    }

    public function consultationsIndex()
    {
        $consultations = Auth::user()->doctorConsultations()
            ->where(fn ($q) => $q->where('payment_status', 'paid')->orWhere('fee', '<=', 0))
            ->with(['user', 'pet', 'messages'])
            ->latest()
            ->get();

        return view('doctor.consultations.index', compact('consultations'));
    }

    public function consultationsChat(Consultation $consultation)
    {
        $this->authorizeDoctor($consultation->doctor_id);
        $consultation->load(['user', 'pet.medicalRecords', 'messages.sender']);

        ChatMessage::where('consultation_id', $consultation->id)
            ->where('sender_id', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('doctor.consultations.chat', compact('consultation'));
    }

    public function consultationsSendMessage(Request $request, Consultation $consultation)
    {
        $this->authorizeDoctor($consultation->doctor_id);

        if ($consultation->status === 'completed') {
            return back()->with('error', 'Sesi konsultasi telah selesai.');
        }

        $request->validate([
            'message' => ['nullable', 'string', 'max:2000'],
            'attachment' => ['nullable', 'image', 'max:4096'],
        ]);

        if (! $request->filled('message') && ! $request->hasFile('attachment')) {
            return back()->with('error', 'Tulis balasan atau unggah gambar terlebih dahulu.');
        }

        $attachmentPath = $request->hasFile('attachment')
            ? $this->saveUpload($request->file('attachment'), 'chats')
            : null;

        ChatMessage::create([
            'consultation_id' => $consultation->id,
            'sender_id' => Auth::id(),
            'message' => $request->input('message'),
            'attachment' => $attachmentPath,
            'is_read' => false,
        ]);

        AppNotification::send(
            $consultation->user_id,
            'Balasan Dokter untuk ' . $consultation->pet->name,
            Auth::user()->name . ': ' . Str::limit($request->input('message') ?? 'Mengirim gambar', 80),
            'chat',
            '/pelanggan/konsultasi/' . $consultation->id
        );

        return back();
    }

    public function consultationsMessages(Consultation $consultation)
    {
        $this->authorizeDoctor($consultation->doctor_id);

        $messages = $consultation->messages()->with('sender')->get()->map(fn ($m) => [
            'id' => $m->id,
            'is_me' => $m->sender_id === Auth::id(),
            'sender_name' => $m->sender->name,
            'time' => $m->created_at->format('H:i'),
            'message' => $m->message,
            'attachment' => $m->attachment ? asset($m->attachment) : null,
        ]);

        return response()->json([
            'status' => $consultation->status,
            'messages' => $messages,
        ]);
    }

    public function consultationsFinish(Request $request, Consultation $consultation)
    {
        $this->authorizeDoctor($consultation->doctor_id);

        $data = $request->validate([
            'diagnosis_summary' => ['required', 'string', 'max:1000'],
            'prescription_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $consultation->update([
            'status' => 'completed',
            'diagnosis_summary' => $data['diagnosis_summary'],
            'prescription_notes' => $data['prescription_notes'] ?? null,
            'completed_at' => now(),
        ]);

        MedicalRecord::create([
            'pet_id' => $consultation->pet_id,
            'doctor_id' => Auth::id(),
            'record_type' => 'Konsultasi',
            'title' => 'Konsultasi Online: ' . $consultation->topic,
            'diagnosis' => $data['diagnosis_summary'],
            'prescription' => $data['prescription_notes'] ?? null,
            'visit_date' => now()->toDateString(),
        ]);

        AppNotification::send(
            $consultation->user_id,
            'Konsultasi Selesai & Rekam Medis Tersimpan',
            Auth::user()->name . ' telah menyelesaikan sesi konsultasi ' . $consultation->consultation_code,
            'medical',
            '/pelanggan/rekam-medis'
        );

        return redirect()->route('doctor.consultations')->with('success', 'Konsultasi diselesaikan dan masuk ke rekam medis pasien.');
    }

    public function appointmentsIndex()
    {
        $appointments = Auth::user()->doctorAppointments()
            ->with(['user', 'pet', 'service'])
            ->orderByDesc('appointment_date')
            ->get();

        return view('doctor.appointments.index', compact('appointments'));
    }

    public function appointmentsUpdateStatus(Request $request, Appointment $appointment)
    {
        $this->authorizeDoctor($appointment->doctor_id);

        $data = $request->validate([
            'status' => ['required', 'in:pending,confirmed,in_progress,completed,cancelled'],
        ]);

        $appointment->update(['status' => $data['status']]);

        AppNotification::send(
            $appointment->user_id,
            'Pembaruan Status Janji Temu ' . $appointment->booking_code,
            'Status janji temu untuk ' . $appointment->pet->name . ' diperbarui menjadi: ' . strtoupper($data['status']),
            'booking',
            '/pelanggan/janji-temu'
        );

        return back()->with('success', 'Status janji temu berhasil diperbarui.');
    }

    public function homecaresIndex()
    {
        $homecares = Homecare::where(function ($q) {
            $q->where('doctor_id', Auth::id())->orWhereNull('doctor_id');
        })->with(['user', 'pet'])->latest()->get();

        return view('doctor.homecares.index', compact('homecares'));
    }

    public function homecaresUpdateStatus(Request $request, Homecare $homecare)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,confirmed,on_the_way,completed,cancelled'],
        ]);

        $homecare->update([
            'doctor_id' => $homecare->doctor_id ?? Auth::id(),
            'status' => $data['status'],
        ]);

        AppNotification::send(
            $homecare->user_id,
            'Update Homecare ' . $homecare->booking_code,
            'Status kunjungan homecare untuk ' . $homecare->pet->name . ' menjadi: ' . strtoupper($data['status']),
            'booking',
            '/pelanggan/homecare'
        );

        return back()->with('success', 'Status kunjungan homecare diperbarui.');
    }

    public function patientsIndex(Request $request)
    {
        $query = Pet::with(['owner', 'medicalRecords.doctor', 'medicalRecords.prescribedProduct'])->orderBy('name');
        if ($request->filled('q')) {
            $term = trim($request->input('q'));
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('species', 'like', "%{$term}%")
                  ->orWhere('breed', 'like', "%{$term}%")
                  ->orWhereHas('owner', fn ($u) => $u->where('name', 'like', "%{$term}%"));
            });
        }
        $pets = $query->get();
        return view('doctor.patients.index', compact('pets'));
    }

    public function patientsCreateRecord(Pet $pet)
    {
        $pet->load('owner', 'medicalRecords');
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('doctor.patients.create-record', compact('pet', 'products'));
    }

    public function patientsStoreRecord(Request $request, Pet $pet)
    {
        $data = $request->validate([
            'record_type' => ['required', 'in:Pemeriksaan,Vaksinasi,Steril,Scaling,Konsultasi'],
            'title' => ['required', 'string', 'max:150'],
            'diagnosis' => ['nullable', 'string', 'max:1000'],
            'treatment' => ['nullable', 'string', 'max:1000'],
            'prescription' => ['nullable', 'string', 'max:1000'],
            'prescription_product_id' => ['nullable', 'exists:products,id'],
            'vaccine_name' => ['nullable', 'string', 'max:120'],
            'visit_date' => ['required', 'date'],
            'next_visit_date' => ['nullable', 'date', 'after_or_equal:visit_date'],
            'weight_kg' => ['nullable', 'numeric', 'min:0.1', 'max:150'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $weightKg = $data['weight_kg'] ?? null;
        unset($data['weight_kg']);

        $data['pet_id'] = $pet->id;
        $data['doctor_id'] = Auth::id();

        MedicalRecord::create($data);

        if (! empty($weightKg)) {
            $pet->update(['weight_kg' => $weightKg]);
            \App\Models\PetWeightLog::create([
                'pet_id' => $pet->id,
                'weight_kg' => $weightKg,
                'recorded_at' => $data['visit_date'],
                'notes' => $data['title'],
            ]);
        }

        if ($data['record_type'] === 'Steril') {
            $pet->update(['is_sterilized' => true]);
        }

        AppNotification::send(
            $pet->user_id,
            'Rekam Medis Baru: ' . $pet->name,
            Auth::user()->name . ' menambahkan catatan ' . $data['record_type'] . ': ' . $data['title'],
            'medical',
            '/pelanggan/rekam-medis'
        );

        return redirect()->route('doctor.patients')->with('success', 'Rekam medis untuk ' . $pet->name . ' berhasil disimpan.');
    }

    public function queue()
    {
        $appointments = Auth::user()->doctorAppointments()
            ->whereDate('appointment_date', now()->toDateString())
            ->where('status', '!=', 'cancelled')
            ->with(['user', 'pet', 'doctor'])
            ->orderBy('appointment_time')
            ->get();

        $isAdmin = false;
        return view('clinic.queue', compact('appointments', 'isAdmin'));
    }

    public function profile()
    {
        $doctor = Auth::user()->load('doctorProfile');
        return view('doctor.profile', compact('doctor'));
    }

    public function profileUpdate(Request $request)
    {
        $doctor = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', new \App\Rules\IndonesianPhone()],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'specialization' => ['required', 'string', 'max:150'],
            'sip_number' => ['nullable', 'string', 'max:80'],
            'schedule_days' => ['required', 'string', 'max:80'],
            'schedule_hours' => ['required', 'string', 'max:80'],
            'consultation_fee' => ['required', 'integer', 'min:0'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $userUpdate = [
            'name' => $data['name'],
            'phone' => $data['phone'],
        ];
        if ($request->hasFile('avatar')) {
            $userUpdate['avatar'] = $this->saveUpload($request->file('avatar'), 'avatars');
        }
        $doctor->update($userUpdate);

        $doctor->doctorProfile()->updateOrCreate(
            ['user_id' => $doctor->id],
            [
                'specialization' => $data['specialization'],
                'sip_number' => $data['sip_number'],
                'schedule_days' => $data['schedule_days'],
                'schedule_hours' => $data['schedule_hours'],
                'consultation_fee' => $data['consultation_fee'],
                'bio' => $data['bio'],
                'is_available' => $request->boolean('is_available'),
            ]
        );

        return back()->with('success', 'Profil praktik dokter berhasil diperbarui.');
    }

    private function authorizeDoctor(int $doctorId): void
    {
        if ($doctorId !== Auth::id()) {
            abort(403, 'Anda tidak berwenang mengakses data dokter lain.');
        }
    }
}
