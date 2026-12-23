<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Penggajian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
@php
    $bodyStyle = $user->role === 'finansial'
        ? "min-height: 100vh; margin: 0; background: linear-gradient(135deg, rgba(255,255,255,0.22), rgba(255,255,255,0.12)), url('" . asset('istockphoto-155722622-612x612.jpg') . "') center/cover no-repeat;"
        : "min-height: 100vh; margin: 0; background: linear-gradient(135deg, #f8fbff 0%, #eef4ff 100%);";
@endphp
<body class="role-{{ $user->role }}" style="{{ $bodyStyle }}">
<div class="app bg-transparent">
    @include('partials.sidebar')
    <main class="main">
        <div class="container-fluid py-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-12">
            <div class="d-flex gap-3 flex-wrap mb-3">
                <div class="card p-3" style="min-width:220px;">
                    <div class="d-flex align-items-center">
                        <div class="me-3 display-6 text-primary"><i class="bi bi-people-fill"></i></div>
                        <div>
                            <div class="small text-muted">Karyawan</div>
                            <div class="h5 mb-0">{{ $employees->count() ?? 0 }}</div>
                        </div>
                    </div>
                    <a href="{{ route('dashboard') }}" class="stretched-link"></a>
                </div>

                <div class="card p-3" style="min-width:220px;">
                    <div class="d-flex align-items-center">
                        <div class="me-3 display-6 text-success"><i class="bi bi-calendar-check-fill"></i></div>
                        <div>
                            <div class="small text-muted">Absensi</div>
                            <div class="h5 mb-0">{{ \App\Models\Attendance::count() }}</div>
                        </div>
                    </div>
                    <a href="{{ route('attendances.index') }}" class="stretched-link"></a>
                </div>

                @if($user->role === 'finansial')
                    <div class="card p-3" style="min-width:220px;">
                        <div class="d-flex align-items-center">
                            <div class="me-3 display-6 text-warning"><i class="bi bi-currency-dollar"></i></div>
                            <div>
                                <div class="small text-muted">Payroll</div>
                                <div class="h5 mb-0">{{ $payrolls->count() ?? 0 }}</div>
                            </div>
                        </div>
                        <a href="{{ route('dashboard') }}" class="stretched-link"></a>
                    </div>
                @endif
            </div>
        </div>

        @if($user->role === 'hr')
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Tambah Karyawan</h5>
                        <form method="POST" action="{{ route('employees.store') }}">
                            @csrf
                            <div class="mb-2"><input type="text" name="name" class="form-control" placeholder="Nama" required></div>
                            <div class="mb-2"><input type="text" name="phone" class="form-control" placeholder="No Telp" required></div>
                            <div class="mb-2"><input type="text" name="position" class="form-control" placeholder="Jabatan" required></div>
                            <div class="mb-2"><input type="text" name="account_number" class="form-control" placeholder="No Rekening" required></div>
                            <button class="btn btn-primary">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-body d-flex flex-column gap-2">
                        <h5 class="card-title">Kelola Absensi</h5>
                        <p class="text-muted">Buka halaman absensi untuk input dan manajemen data.</p>
                        <a href="{{ route('attendances.index') }}" class="btn btn-info">Buka Absensi</a>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Lihat Semua Karyawan</a>
                    </div>
                </div>
            </div>
        @endif

        @if($user->role === 'finansial')
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0">Buat Slip Gaji</h5>
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">Lihat Semua Slip</a>
                        </div>
                        <form method="POST" action="{{ route('payrolls.store') }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-4"><select id="employee_select" name="employee_id" class="form-select" required><option value="">Pilih Karyawan</option>@foreach($employees as $employee)<option value="{{ $employee->id }}">{{ $employee->name }}</option>@endforeach</select></div>
                                <div class="col-md-2"><input type="text" id="month_year_input" name="month_year" class="form-control" placeholder="Periode" required></div>
                                <div class="col-md-2"><input type="number" name="base_salary" class="form-control" placeholder="Gaji Pokok" required></div>
                                <div class="col-md-2"><input type="number" name="allowance" class="form-control" placeholder="Tunjangan"></div>
                                <div class="col-md-2"><input type="number" name="deduction" class="form-control" placeholder="Potongan"></div>
                            </div>
                            <div class="mt-3"><button class="btn btn-success">Hitung & Simpan</button></div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card mt-3">
                    <div class="card-body">
                        <h5 class="card-title">Slip Gaji Terbaru</h5>
                        <div class="table-responsive" style="max-height:360px; overflow:auto;">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Periode</th>
                                        <th>Gaji</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($payrolls as $p)
                                        <tr>
                                            <td>{{ $p->employee->name ?? '-' }}</td>
                                            <td>{{ $p->month_year }}</td>
                                            <td>Rp {{ number_format($p->gross_salary, 0, ',', '.') }}</td>
                                            <td>
                                                <a href="{{ route('payrolls.send-whatsapp', $p) }}" class="btn btn-sm btn-success">Kirim WA</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center text-muted">Belum ada slip gaji.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="row mt-4 g-4">
        @if($user->role === 'finansial')
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Data Karyawan & Absensi</h5>
                        <div class="table-responsive" style="max-height:520px; overflow:auto;">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>No. Telp</th>
                                        <th>Jabatan</th>
                                        <th>No Rekening</th>
                                        <th>Periode Terakhir</th>
                                        <th>Hadir</th>
                                        <th>Alfa</th>
                                        <th>Izin</th>
                                        <th>Cuti</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($employees as $employee)
                                        @php
                                            $latest = $employee->attendances->first();
                                        @endphp
                                        <tr>
                                            <td>{{ $employee->name }}</td>
                                            <td>{{ $employee->phone }}</td>
                                            <td>{{ $employee->position }}</td>
                                            <td>{{ $employee->account_number }}</td>
                                            <td>
                                                @if($latest)
                                                    <small class="text-muted">{{ $latest->month_year }}</small>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>@if($latest)<span class="badge bg-success">{{ $latest->present }}</span>@else - @endif</td>
                                            <td>@if($latest)<span class="badge bg-danger">{{ $latest->alpha }}</span>@else - @endif</td>
                                            <td>@if($latest)<span class="badge bg-warning text-dark">{{ $latest->permission }}</span>@else - @endif</td>
                                            <td>@if($latest)<span class="badge bg-secondary">{{ $latest->leave }}</span>@else - @endif</td>
                                        </tr>
                                    @empty
                                            <tr><td colspan="9" class="text-center text-muted">Belum ada data karyawan.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Data Karyawan</h5>
                        <div class="table-responsive custom-scrollbar" style="max-height:420px; overflow-y:auto; scrollbar-gutter: stable;">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>No. Telp</th>
                                        <th>Jabatan</th>
                                        <th>No Rekening</th>
                                        <th>Absensi (Terakhir)</th>
                                        @if($user->role === 'hr')
                                            <th>Aksi</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($employees as $employee)
                                        @php $latest = $employee->attendances->first(); @endphp
                                        <tr>
                                            <td>{{ $employee->name }}</td>
                                            <td>{{ $employee->phone }}</td>
                                            <td>{{ $employee->position }}</td>
                                            <td>{{ $employee->account_number }}</td>
                                            <td>
                                                @if($latest)
                                                    <small class="text-muted">{{ $latest->month_year }}</small><br>
                                                    <span class="badge bg-success">Hadir: {{ $latest->present ?? 0 }}</span>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            @if($user->role === 'hr')
                                                <td>
                                                    <form method="POST" action="{{ route('employees.destroy', $employee->id) }}" onsubmit="return confirm('Yakin hapus karyawan ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                                    </form>
                                                </td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="text-center text-muted">Belum ada data karyawan.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Data Absensi</h5>
                        <div class="table-responsive custom-scrollbar" style="max-height:420px; overflow-y:auto; scrollbar-gutter: stable;">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Periode</th>
                                        <th>Hadir</th>
                                        <th>Alfa</th>
                                        <th>Izin</th>
                                        <th>Cuti</th>
                                        @if($user->role === 'hr')
                                            <th>Aksi</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $hasAny = false; @endphp
                                    @foreach($employees as $employee)
                                        @foreach($employee->attendances as $attendance)
                                            @php $hasAny = true; @endphp
                                            <tr>
                                                <td>{{ $employee->name }}</td>
                                                <td>{{ $attendance->month_year }}</td>
                                                <td><span class="badge bg-success">{{ $attendance->present }}</span></td>
                                                <td><span class="badge bg-danger">{{ $attendance->alpha }}</span></td>
                                                <td><span class="badge bg-warning text-dark">{{ $attendance->permission }}</span></td>
                                                <td><span class="badge bg-secondary">{{ $attendance->leave }}</span></td>
                                                @if($user->role === 'hr')
                                                    <td>
                                                        <form method="POST" action="{{ route('attendances.destroy', $attendance->id) }}" onsubmit="return confirm('Yakin hapus data absensi ini?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-sm btn-danger">Hapus</button>
                                                        </form>
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    @endforeach
                                    @unless($hasAny)
                                        <tr><td colspan="7" class="text-center text-muted">Belum ada data absensi.</td></tr>
                                    @endunless
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
    </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Auto-fill periode dari absensi terbaru saat karyawan dipilih
    document.getElementById('employee_select')?.addEventListener('change', async function() {
        const employeeId = this.value;
        const periodInput = document.getElementById('month_year_input');
        
        if (!employeeId) {
            periodInput.value = '';
            return;
        }
        
        try {
            const response = await fetch(`/employees/${employeeId}/latest-attendance`);
            const data = await response.json();
            
            if (data.month_year) {
                periodInput.value = data.month_year;
            } else {
                periodInput.value = '';
            }
        } catch (error) {
            console.error('Error fetching attendance:', error);
            periodInput.value = '';
        }
    });

    // Helper removed: payroll creation triggered from the form above now only
</script>
</body>
</html>
