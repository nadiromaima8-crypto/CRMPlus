<?php

namespace App\Services;

use App\Models\Client;
use Illuminate\Http\Response;

class ClientReportPdfService
{
    public function download(Client $client): Response
    {
        $client->load(['deals', 'user', 'relatedNotes.author']);

        $html = view('exports.client-report-pdf', compact('client'))->render();
        $pdf = $this->renderPdf($html);

        $filename = 'client-report-'.str($client->fullName())->slug().'.pdf';

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    private function renderPdf(string $html): string
    {
        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)->output();
        }

        return $this->basicPdfFromHtml($html);
    }

    private function basicPdfFromHtml(string $html): string
    {
        $text = html_entity_decode(strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>', '</div>', '</h1>', '</h2>', '</h3>', '</li>'], "\n", $html)));
        $text = preg_replace("/\n{3,}/", "\n\n", trim($text)) ?? '';
        $lines = explode("\n", wordwrap($text, 90, "\n", true));

        $content = "BT /F1 10 Tf 50 780 Td\n";
        $y = 780;

        foreach ($lines as $line) {
            $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $line);
            $content .= "({$escaped}) Tj\n";
            $y -= 14;

            if ($y < 50) {
                break;
            }

            $content .= "0 -14 Td\n";
        }

        $content .= 'ET';

        $objects = [];
        $objects[] = "1 0 obj<< /Type /Catalog /Pages 2 0 R >>endobj\n";
        $objects[] = "2 0 obj<< /Type /Pages /Kids [3 0 R] /Count 1 >>endobj\n";
        $objects[] = "3 0 obj<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>endobj\n";
        $objects[] = '4 0 obj<< /Length '.strlen($content)." >>stream\n{$content}\nendstream endobj\n";
        $objects[] = "5 0 obj<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>endobj\n";

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1)." 0 obj\n".$object;
        }

        $xrefPos = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";

        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefPos}\n%%EOF";

        return $pdf;
    }
}
