<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Documento;
use setasign\Fpdi\Fpdi;

class PdfController extends Controller
{
    public function index()
    {
        return view('pdf');
    }

    public function procesar(Request $request)
    {
        $request->validate([
            'pdf' => 'required|mimes:pdf'
        ]);

        // Crear registro
        $documento = Documento::create([
            'codigo' => ''
        ]);

        // Generar código
        $codigo = 'DOC-' .
            str_pad($documento->id, 6, '0', STR_PAD_LEFT);

        // Actualizar registro
        $documento->update([
            'codigo' => $codigo
        ]);

        // PDF subido
        $archivo = $request->file('pdf');

        $pdf = new Fpdi();

        $totalPaginas = $pdf->setSourceFile(
            $archivo->getPathname()
        );

        for ($i = 1; $i <= $totalPaginas; $i++) {

            $template = $pdf->importPage($i);

            $size = $pdf->getTemplateSize($template);

            $pdf->AddPage(
                $size['orientation'],
                [$size['width'], $size['height']]
            );

            $pdf->useTemplate($template);

            // Código
            $pdf->SetFont('Arial', 'B', 12);
            $pdf->SetTextColor(255, 0, 0);

            $pdf->SetXY(20, 20);

            $pdf->Write(
                0,
                'CODIGO: '.$codigo
            );
        }

        return response(
            $pdf->Output('S')
        )
        ->header(
            'Content-Type',
            'application/pdf'
        )
        ->header(
            'Content-Disposition',
            'attachment; filename="documento_'.$codigo.'.pdf"'
        );
    }
}