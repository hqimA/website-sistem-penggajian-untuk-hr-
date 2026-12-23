<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Absensi Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body class="role-hr" style="min-height: 100vh; margin: 0; background: linear-gradient(135deg, rgba(255,255,255,0.22), rgba(255,255,255,0.12)), url('{{ asset('human-resource-management-hr-team-building-and-recruitment-concept-on-blurred-background-photo.jpg') }}') center/cover no-repeat;">
<div class="app bg-transparent">
    @include('partials.sidebar')
    <main class="main">
        <div class="container-fluid py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Form Input Absensi -->
        <div class="col-md-4">
            <div class="card shadow-lg border-0 rounded-4" style="background: rgba(255,255,255,0.97); position: sticky; top: 20px;">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">Input Absensi</h5>
                    <form method="POST" action="{{ route('attendances.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Karyawan</label>
                            <select name="employee_id" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}">{{ $employee->name }}</option>
                                @endforeach
                            </select>
                            @error('employee_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Bulan/Tahun</label>
                            <input type="text" name="month_year" class="form-control" placeholder="2026-07" required>
                            @error('month_year')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Hari Hadir</label>
                            <input type="number" name="present" class="form-control" placeholder="0" min="0" value="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alfa</label>
                            <input type="number" name="alpha" class="form-control" placeholder="0" min="0" value="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Izin</label>
                            <input type="number" name="permission" class="form-control" placeholder="0" min="0" value="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Cuti</label>
                            <input type="number" name="leave" class="form-control" placeholder="0" min="0" value="0">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Simpan Absensi</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Absensi -->
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4" style="background: rgba(255,255,255,0.97);">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">Daftar Absensi</h5>
                    <div class="table-responsive" style="height: 420px; overflow-y:auto;">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                            <tr>
                                <th>Nama Karyawan</th>
                                <th>Bulan</th>
                                <th>Hadir</th>
                                <th>Alfa</th>
                                <th>Izin</th>
                                <th>Cuti</th>
                                <th>Aksi</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($attendances as $attendance)
                                <tr>
                                    <td>
                                        <strong>{{ $attendance->employee->name }}</strong>
                                    </td>
                                    <td>{{ $attendance->month_year }}</td>
                                    <td><span class="badge bg-success">{{ $attendance->present }}</span></td>
                                    <td><span class="badge bg-danger">{{ $attendance->alpha }}</span></td>
                                    <td><span class="badge bg-warning">{{ $attendance->permission }}</span></td>
                                    <td><span class="badge bg-secondary">{{ $attendance->leave }}</span></td>
                                    <td>
                                        <form method="POST" action="{{ route('attendances.destroy', $attendance->id) }}" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-3">Belum ada data absensi</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
