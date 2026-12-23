<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Slip Gaji</title>
    <style>
        body {
            font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            color: #0f172a;
            margin: 0;
            padding: 24px;
            background: #f8fafc;
        }
        .box {
            border: 1px solid #e2e8f0;
            padding: 24px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
        }
        h2 {
            margin-top: 0;
            color: #0f172a;
        }
        p {
            margin: 8px 0;
            font-size: 14px;
        }
        .label {
            font-weight: 700;
        }
    </style>
</head>
<body>
<div class="box">
    <h2>Slip Gaji</h2>
    <p><span class="label">Nama:</span> {{ $payroll->employee->name }}</p>
    <p><span class="label">Periode:</span> {{ $payroll->month_year }}</p>
    <p><span class="label">Gaji Pokok:</span> Rp {{ number_format($payroll->base_salary, 0, ',', '.') }}</p>
    <p><span class="label">Tunjangan:</span> Rp {{ number_format($payroll->allowance, 0, ',', '.') }}</p>
    <p><span class="label">Potongan:</span> Rp {{ number_format($payroll->deduction, 0, ',', '.') }}</p>
    <p><span class="label">Gaji Bersih:</span> Rp {{ number_format($payroll->gross_salary, 0, ',', '.') }}</p>
</div>
</body>
</html>
