<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\IvfCycle;
use App\Models\Patient;
use App\Models\Setting;
use Illuminate\Support\Carbon;

class AdminController extends Controller
{
    private function setting(string $key): mixed
    {
        return json_decode(Setting::where('key', $key)->value('value'), true) ?? [];
    }

    public function dashboard()
    {
        return view('admin.dashboard', [
            'stats' => $this->setting('dashboard_stats'),
            'todayAppointments' => Appointment::with('patient')
                ->whereDate('appointment_date', Carbon::today())
                ->orderBy('appointment_time')
                ->get(),
            'ivfStats' => $this->setting('ivf_stats'),
        ]);
    }

    public function patients()
    {
        // The registered (file-numbered) patients — matches the source mock list.
        return view('admin.patients', [
            'patients' => Patient::whereNotNull('file_number')->orderBy('file_number')->get(),
        ]);
    }

    public function appointments()
    {
        return view('admin.appointments', [
            'appointments' => Appointment::with(['patient', 'branch'])
                ->whereDate('appointment_date', '2024-01-20')
                ->orderBy('appointment_time')
                ->get(),
            'stats' => $this->setting('appointment_stats'),
        ]);
    }

    public function ivf()
    {
        return view('admin.ivf', [
            'cycles' => IvfCycle::with(['patient', 'followups'])
                ->whereNotIn('current_stage', ['completed', 'cancelled'])
                ->orderBy('id')
                ->get(),
            'stats' => $this->setting('ivf_stats'),
            'tasks' => $this->setting('ivf_today_tasks'),
        ]);
    }

    public function permissions()
    {
        return view('admin.permissions');
    }
}
