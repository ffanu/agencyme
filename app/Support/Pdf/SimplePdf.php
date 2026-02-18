<?php

namespace App\Support\Pdf;

use App\Models\Invoice;
use App\Models\Proposal;
use App\Support\Money;

final class SimplePdf
{
    public static function invoice(Invoice $invoice, string $companyName, string $companyAddress): string
    {
        $invoice->loadMissing(['client', 'project', 'lines']);

        $doc = new SimplePdfDocument();

        $doc->text(56, 760, 14, $companyName, true);
        $doc->multiline(56, 744, 10, $companyAddress);

        $doc->text(420, 760, 20, 'INVOICE', true);
        $doc->text(420, 736, 12, $invoice->number, true);

        $doc->line(56, 716, 556, 716, 0.5);

        $doc->text(56, 695, 11, 'Bill To', true);
        $doc->text(56, 678, 10, $invoice->client->name, false);
        if ($invoice->client->contact_email) {
            $doc->text(56, 664, 10, $invoice->client->contact_email, false);
        }

        $doc->text(420, 695, 10, 'Issued: '.($invoice->issued_date?->toDateString() ?: 'N/A'), false);
        $doc->text(420, 681, 10, 'Due: '.($invoice->due_date?->toDateString() ?: 'N/A'), false);
        if ($invoice->project) {
            $doc->text(420, 667, 10, 'Project: '.$invoice->project->name, false);
        }

        $y = 635;
        $doc->text(56, $y, 10, 'Description', true);
        $doc->text(380, $y, 10, 'Qty', true);
        $doc->text(430, $y, 10, 'Unit', true);
        $doc->text(500, $y, 10, 'Total', true);
        $doc->line(56, $y - 6, 556, $y - 6, 0.5);

        $y -= 22;
        foreach ($invoice->lines as $line) {
            $desc = self::truncate((string) $line->description, 70);
            $doc->text(56, $y, 10, $desc, false);
            $doc->text(380, $y, 10, (string) $line->quantity, false);
            $doc->text(430, $y, 10, Money::formatUsd((int) $line->unit_price_cents), false);
            $doc->text(500, $y, 10, Money::formatUsd((int) $line->line_total_cents), false);
            $y -= 16;
            if ($y < 220) {
                break;
            }
        }

        $doc->line(56, $y + 6, 556, $y + 6, 0.5);

        $y -= 14;
        $doc->text(420, $y, 10, 'Subtotal: '.Money::formatUsd((int) $invoice->subtotal_cents), false);
        $y -= 14;
        $doc->text(420, $y, 10, 'Tax: '.Money::formatUsd((int) $invoice->tax_cents), false);
        $y -= 16;
        $doc->text(420, $y, 12, 'Total: '.Money::formatUsd((int) $invoice->total_cents), true);

        $y -= 28;
        if ($invoice->notes) {
            $doc->text(56, $y, 11, 'Notes', true);
            $doc->multiline(56, $y - 16, 10, (string) $invoice->notes);
        }

        return $doc->render();
    }

    public static function proposal(Proposal $proposal, string $companyName, string $companyAddress): string
    {
        $proposal->loadMissing(['client', 'project', 'lines']);

        $doc = new SimplePdfDocument();

        $doc->text(56, 760, 14, $companyName, true);
        $doc->multiline(56, 744, 10, $companyAddress);

        $doc->text(420, 760, 20, 'PROPOSAL', true);
        $doc->text(420, 736, 12, $proposal->number, true);

        $doc->line(56, 716, 556, 716, 0.5);

        $doc->text(56, 695, 11, 'Prepared For', true);
        $doc->text(56, 678, 10, $proposal->client->name, false);
        if ($proposal->client->contact_email) {
            $doc->text(56, 664, 10, $proposal->client->contact_email, false);
        }

        $doc->text(420, 695, 10, 'Issued: '.($proposal->issued_date?->toDateString() ?: 'N/A'), false);
        $doc->text(420, 681, 10, 'Valid Until: '.($proposal->valid_until?->toDateString() ?: 'N/A'), false);
        if ($proposal->project) {
            $doc->text(420, 667, 10, 'Project: '.$proposal->project->name, false);
        }

        $y = 635;
        $doc->text(56, $y, 10, 'Description', true);
        $doc->text(380, $y, 10, 'Qty', true);
        $doc->text(430, $y, 10, 'Unit', true);
        $doc->text(500, $y, 10, 'Total', true);
        $doc->line(56, $y - 6, 556, $y - 6, 0.5);

        $y -= 22;
        foreach ($proposal->lines as $line) {
            $desc = self::truncate((string) $line->description, 70);
            $doc->text(56, $y, 10, $desc, false);
            $doc->text(380, $y, 10, (string) $line->quantity, false);
            $doc->text(430, $y, 10, Money::formatUsd((int) $line->unit_price_cents), false);
            $doc->text(500, $y, 10, Money::formatUsd((int) $line->line_total_cents), false);
            $y -= 16;
            if ($y < 220) {
                break;
            }
        }

        $doc->line(56, $y + 6, 556, $y + 6, 0.5);

        $y -= 14;
        $doc->text(420, $y, 10, 'Subtotal: '.Money::formatUsd((int) $proposal->subtotal_cents), false);
        $y -= 14;
        $doc->text(420, $y, 10, 'Tax: '.Money::formatUsd((int) $proposal->tax_cents), false);
        $y -= 16;
        $doc->text(420, $y, 12, 'Total: '.Money::formatUsd((int) $proposal->total_cents), true);

        $y -= 28;
        if ($proposal->notes) {
            $doc->text(56, $y, 11, 'Notes', true);
            $doc->multiline(56, $y - 16, 10, (string) $proposal->notes);
        }

        return $doc->render();
    }

    private static function truncate(string $value, int $max): string
    {
        $value = trim($value);
        if (strlen($value) <= $max) {
            return $value;
        }

        return rtrim(substr($value, 0, max($max - 3, 0))).'...';
    }
}

final class SimplePdfDocument
{
    private string $content = '';

    public function text(float $x, float $y, int $size, string $text, bool $bold = false): void
    {
        $font = $bold ? 'F2' : 'F1';
        $escaped = $this->escape($text);

        $this->content .= "BT /{$font} {$size} Tf 1 0 0 1 {$x} {$y} Tm ({$escaped}) Tj ET\n";
    }

    public function multiline(float $x, float $y, int $size, string $text, bool $bold = false): void
    {
        $lineHeight = $size + 4;
        $lines = preg_split("/\\r?\\n/", trim($text)) ?: [];

        $offset = 0;
        foreach ($lines as $line) {
            $line = trim((string) $line);
            if ($line === '') {
                continue;
            }

            foreach ($this->wrap($line, 85) as $wrapped) {
                $this->text($x, $y - $offset, $size, $wrapped, $bold);
                $offset += $lineHeight;
            }
        }
    }

    public function line(float $x1, float $y1, float $x2, float $y2, float $width = 1): void
    {
        $this->content .= sprintf("%.2f w %.2f %.2f m %.2f %.2f l S\n", $width, $x1, $y1, $x2, $y2);
    }

    public function render(): string
    {
        $content = rtrim($this->content)."\n";

        $objects = [
            1 => "<< /Type /Catalog /Pages 2 0 R >>",
            2 => "<< /Type /Pages /Kids [3 0 R] /Count 1 >>",
            3 => "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>",
            4 => "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>",
            5 => "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>",
            6 => "<< /Length ".strlen($content)." >>\nstream\n".$content."endstream",
        ];

        $pdf = "%PDF-1.4\n%SimplePDF\n";
        $offsets = [];

        foreach ($objects as $num => $obj) {
            $offsets[$num] = strlen($pdf);
            $pdf .= $num." 0 obj\n".$obj."\nendobj\n";
        }

        $xrefPos = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\n";
        $pdf .= "startxref\n".$xrefPos."\n%%EOF\n";

        return $pdf;
    }

    private function escape(string $text): string
    {
        $text = str_replace("\\", "\\\\", $text);
        $text = str_replace("(", "\\(", $text);
        $text = str_replace(")", "\\)", $text);

        return $text;
    }

    /**
     * @return array<int, string>
     */
    private function wrap(string $text, int $width): array
    {
        $text = trim($text);
        if ($text === '') {
            return [];
        }

        $words = preg_split('/\\s+/', $text) ?: [];
        $lines = [];
        $line = '';

        foreach ($words as $word) {
            $word = (string) $word;
            $candidate = $line === '' ? $word : $line.' '.$word;

            if (strlen($candidate) <= $width) {
                $line = $candidate;
                continue;
            }

            if ($line !== '') {
                $lines[] = $line;
            }
            $line = $word;
        }

        if ($line !== '') {
            $lines[] = $line;
        }

        return $lines;
    }
}
