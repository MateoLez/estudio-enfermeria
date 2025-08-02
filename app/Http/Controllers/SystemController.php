<?php
namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SystemController extends Controller
{
    public function generatePDF(Request $request)
    {
        try {
            dd($request);
            $pdf = Pdf::loadView('pdfs.medicalHistory/report', compact('medicalHistory'))->setWarnings(false);
            return $pdf->download('historia-clinica.pdf');
        } catch (\Exception $exception) {
            Log::error("(MedicalHistoryController - generatePDF) ERROR => " . $exception->getMessage());
        }
    }
}
