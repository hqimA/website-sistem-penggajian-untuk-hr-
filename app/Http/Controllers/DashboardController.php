<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Payroll;
use App\Services\PayrollService;
use App\Services\SlipPdfService;
use App\Services\WhatsappBusinessService;
use App\Services\WhatsappPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Menampilkan data dashboard utama seperti daftar karyawan dan payroll terbaru.
     */
    public function index()
    {
        $user = Auth::user();

        $employees = Employee::query()
            ->select(['id', 'nama', 'no_telp', 'jabatan', 'no_rekening', 'status', 'created_at'])
            ->with(['attendances' => function ($query) {
                $query->latest();
            }])
            ->latest()
            ->get();

        $payrolls = Payroll::query()
            ->select(['id', 'id_karyawan', 'bulan_tahun', 'gaji_bersih', 'created_at'])
            ->with(['employee' => function ($query) {
                $query->select(['id', 'nama']);
            }])
            ->latest()
            ->get();

        return view('dashboard', compact('user', 'employees', 'payrolls'));
    }

    /**
     * Menyimpan data karyawan baru ke database setelah validasi input.
     */
    public function storeEmployee(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'position' => 'required',
            'account_number' => 'required',
        ]);

        Employee::create($validated);

        return redirect('/dashboard')->with('success', 'Data karyawan berhasil ditambahkan.');
    }

    /**
     * Menghapus data karyawan dari database.
     */
    public function destroyEmployee(Employee $employee)
    {
        $employee->delete();

        return redirect('/dashboard')->with('success', 'Data karyawan berhasil dihapus.');
    }

    /**
     * Menampilkan halaman absensi beserta daftar absensi dan karyawan.
     */
    public function showAttendances()
    {
        $user = Auth::user();
        $employees = Employee::latest()->get();
        $attendances = Attendance::with('employee')->latest()->get();

        return view('attendances', compact('user', 'employees', 'attendances'));
    }

    /**
     * Menyimpan data absensi karyawan ke database.
     */
    public function storeAttendance(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:karyawan,id',
            'month_year' => 'required',
            'alpha' => 'nullable|integer',
            'permission' => 'nullable|integer',
            'leave' => 'nullable|integer',
            'present' => 'nullable|integer',
        ]);

        Attendance::create($validated);

        return redirect('/attendances')->with('success', 'Absensi berhasil disimpan.');
    }

    /**
     * Menghapus data absensi tertentu dari database.
     */
    public function destroyAttendance(Attendance $attendance)
    {
        $attendance->delete();

        return redirect('/attendances')->with('success', 'Data absensi berhasil dihapus.');
    }

    /**
     * Mengambil absensi terbaru karyawan dalam format JSON untuk kebutuhan frontend.
     */
    public function getLatestAttendance(Employee $employee)
    {
        $latestAttendance = $employee->attendances()->latest()->first();
        
        if (!$latestAttendance) {
            return response()->json(['month_year' => null], 404);
        }

        return response()->json(['month_year' => $latestAttendance->month_year]);
    }

    /**
     * Membuat data payroll baru berdasarkan hasil perhitungan gaji.
     */
    public function storePayroll(Request $request, PayrollService $payrollService)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:karyawan,id',
            'month_year' => 'required',
            'base_salary' => 'required|numeric',
            'allowance' => 'nullable|numeric',
            'deduction' => 'nullable|numeric',
        ]);

        $calculation = $payrollService->calculate(
            $validated['base_salary'],
            $request->present_days ?? 20,
            $validated['allowance'] ?? 0,
            $validated['deduction'] ?? 0
        );

        $payroll = Payroll::create([
            'employee_id' => $validated['employee_id'],
            'month_year' => $validated['month_year'],
            'base_salary' => $validated['base_salary'],
            'allowance' => $validated['allowance'] ?? 0,
            'deduction' => $validated['deduction'] ?? 0,
            'gross_salary' => $calculation['gross_salary'],
            'status' => 'sent',
        ]);

        return redirect('/dashboard')->with('success', 'Slip gaji berhasil dibuat.');
    }

    /**
     * Mengunduh file slip gaji dalam format PDF.
     */
    public function downloadSlip(Payroll $payroll, SlipPdfService $slipPdfService)
    {
        $path = $slipPdfService->generate($payroll);

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="slip-gaji-'.$payroll->id.'.pdf"',
        ]);
    }

    /**
     * Mengirim slip gaji ke WhatsApp karyawan, baik melalui API maupun link fallback.
     */
    public function sendSlipToWhatsapp(Payroll $payroll, SlipPdfService $slipPdfService, WhatsappPdfService $whatsappPdfService, WhatsappBusinessService $whatsappBusinessService)
    {
        $phone = $payroll->employee?->phone ?? '';

        if (empty($phone)) {
            return redirect('/dashboard')->with('error', 'Nomor WhatsApp karyawan belum tersedia.');
        }

        $slipPdfService->generate($payroll);
        $pdfPath = public_path('slip-gaji-'.$payroll->id.'.pdf');
        $pdfUrl = url('slip-gaji-'.$payroll->id.'.pdf');

        $employeeName = $payroll->employee?->name ?? 'Karyawan';
        $salary = number_format($payroll->gross_salary, 0, ',', '.');

        $apiResult = $whatsappBusinessService->sendPdf($phone, $pdfPath, $employeeName, $payroll->month_year, $salary);

        if ($apiResult['success'] && $apiResult['mode'] === 'api') {
            return redirect('/dashboard')->with('success', 'PDF slip gaji berhasil dikirim melalui WhatsApp Business API.');
        }

        $waLink = $whatsappPdfService->buildLink($phone, $pdfUrl, $employeeName, $payroll->month_year, $salary);

        if (empty($waLink)) {
            return redirect('/dashboard')->with('error', 'Nomor WhatsApp karyawan belum tersedia.');
        }

        return redirect()->away($waLink);
    }
}
