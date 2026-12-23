<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Payroll</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body style="min-height:100vh; margin:0; background: linear-gradient(135deg, #f8fbff 0%, #eef4ff 100%);">
<div class="container py-5">
    <div class="row justify-content-center align-items-center" style="min-height:70vh">
        <div class="col-lg-8">
            <div class="card p-0 overflow-hidden" style="border-radius:14px;">
                <div class="row g-0">
                    <div class="col-md-5 d-none d-md-block" style="background:linear-gradient(135deg,var(--primary),#0f4b7a);color:#fff;">
                        <div class="p-4 h-100 d-flex flex-column justify-content-center align-items-start">
                            <h3 class="fw-bold mb-2">Selamat Datang</h3>
                            <p class="mb-4" style="color:rgba(255,255,255,0.9)">Masuk untuk mengelola karyawan, absensi, dan penggajian dengan mudah.</p>
                            <div class="w-100">
                                <div class="badge bg-white text-dark mb-2">HR & Finansial</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="p-4 p-md-5">
                            <h4 class="mb-3">Login Sistem Penggajian</h4>

                            <div id="roleSelection" class="mb-3">
                                <label class="form-label fw-semibold">Pilih Role Anda</label>
                                <div class="d-flex gap-2 mt-2">
                                    <button type="button" class="btn btn-outline-primary flex-fill" onclick="selectRole('hr', this)"><i class="bi bi-person-badge me-2"></i> HR</button>
                                    <button type="button" class="btn btn-outline-success flex-fill" onclick="selectRole('finansial', this)"><i class="bi bi-calculator me-2"></i> Finansial</button>
                                </div>
                            </div>

                            <div id="loginForm" style="display:none;">
                                <form method="POST" action="/login">
                                    @csrf
                                    <input type="hidden" name="role" id="selectedRole">
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" required autofocus>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" name="password" class="form-control" required>
                                    </div>
                                    <div class="d-flex gap-2 mb-3">
                                        <button type="button" class="btn btn-sm btn-light" onclick="backToRoleSelection()">← Ubah Role</button>
                                        <button type="submit" class="btn btn-primary flex-fill">Masuk</button>
                                    </div>
                                </form>
                                @if($errors->any())
                                    <div class="alert alert-danger mt-2">{{ $errors->first() }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function selectRole(role, btn) {
        document.getElementById('selectedRole').value = role;
        document.getElementById('roleSelection').style.display = 'none';
        document.getElementById('loginForm').style.display = 'block';
        document.querySelector('input[name="email"]').focus();
    }
    function backToRoleSelection(){
        document.getElementById('roleSelection').style.display = 'block';
        document.getElementById('loginForm').style.display = 'none';
        document.getElementById('selectedRole').value = '';
    }
</script>
</body>
</html>
