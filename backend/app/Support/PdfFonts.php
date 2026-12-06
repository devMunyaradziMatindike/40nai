<?php

namespace App\Support;

use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\Dompdf;

class PdfFonts
{
    private static bool $registered = false;

    /** Register Gill Sans with DomPDF (once per request). */
    public static function ensureGillSans(): void
    {
        if (self::$registered) {
            return;
        }

        /** @var Dompdf $dompdf */
        $dompdf = Pdf::getDomPDF();
        $metrics = $dompdf->getFontMetrics();

        $faces = [
            ['weight' => 'normal', 'style' => 'normal', 'file' => 'GillSans-Regular.ttf'],
            ['weight' => 'bold', 'style' => 'normal', 'file' => 'GillSans-Bold.ttf'],
            ['weight' => 'normal', 'style' => 'italic', 'file' => 'GillSans-Italic.ttf'],
            ['weight' => 'bold', 'style' => 'italic', 'file' => 'GillSans-BoldItalic.ttf'],
        ];

        foreach ($faces as $face) {
            $path = storage_path('fonts/'.$face['file']);
            if (! is_file($path)) {
                continue;
            }

            $metrics->registerFont(
                [
                    'family' => 'Gill Sans',
                    'weight' => $face['weight'],
                    'style' => $face['style'],
                ],
                'file://'.$path,
            );
        }

        self::$registered = true;
    }
}
