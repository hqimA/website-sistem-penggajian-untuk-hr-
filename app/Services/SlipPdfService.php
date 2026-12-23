<?php

namespace App\Services;

use App\Models\Payroll;
use Barryvdh\DomPDF\Facade\Pdf;

class SlipPdfService
{
    /**
     * Membuat file PDF slip gaji dari view slip dan menyimpannya ke folder public.
     */
    public function generate(Payroll $payroll): string
    {
        $identifier = $payroll->getKey() ?: $payroll->id ?: uniqid('slip-gaji-', true);
        $filename = 'slip-gaji-'.$identifier.'.pdf';
        $path = public_path($filename);

        $pdf = Pdf::loadView('slip', ['payroll' => $payroll]);
        $pdf->save($path);

        return $path;
    }
}
