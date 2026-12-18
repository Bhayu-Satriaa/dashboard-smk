<?php

namespace App\Support;

use XMLWriter;
use ZipArchive;

/**
 * Penulis XLSX streaming (inline string, 1 sheet) tanpa PhpSpreadsheet.
 * Dipakai untuk export data besar (mis. 99rb PTK) supaya hemat memori:
 * baris ditulis langsung ke XML sementara, lalu di-zip.
 */
class XlsxStream
{
    /**
     * @param  array<int, string>  $headers
     * @param  iterable<int, array<int, mixed>>  $rows
     * @return string path file .xlsx sementara
     */
    public static function write(array $headers, iterable $rows, string $sheetName = 'Data'): string
    {
        $base = tempnam(sys_get_temp_dir(), 'xlsx_');
        $sheetPath = $base . '.xml';

        $x = new XMLWriter();
        $x->openUri($sheetPath);
        $x->startDocument('1.0', 'UTF-8');
        $x->startElement('worksheet');
        $x->writeAttribute('xmlns', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        $x->startElement('sheetData');

        $rowNo = 1;
        $x->startElement('row');
        $x->writeAttribute('r', (string) $rowNo);
        foreach (array_values($headers) as $c => $h) {
            self::cell($x, self::col($c + 1) . $rowNo, $h, true);
        }
        $x->endElement();

        foreach ($rows as $row) {
            $rowNo++;
            if ($rowNo > 1048576) {
                break; // batas baris Excel
            }
            $x->startElement('row');
            $x->writeAttribute('r', (string) $rowNo);
            foreach (array_values($row) as $c => $v) {
                self::cell($x, self::col($c + 1) . $rowNo, $v, false);
            }
            $x->endElement();
        }

        $x->endElement(); // sheetData
        $x->endElement(); // worksheet
        $x->endDocument();
        $x->flush();

        $zip = new ZipArchive();
        if ($zip->open($base, ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Gagal membuat file xlsx.');
        }
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="' . htmlspecialchars($sheetName, ENT_XML1) . '" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>');
        $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts>'
            . '<fills count="2"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill></fills>'
            . '<borders count="1"><border/></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/></cellXfs>'
            . '</styleSheet>');
        $zip->addFile($sheetPath, 'xl/worksheets/sheet1.xml');
        $zip->close();
        @unlink($sheetPath);

        return $base;
    }

    private static function cell(XMLWriter $x, string $ref, mixed $v, bool $header): void
    {
        $x->startElement('c');
        $x->writeAttribute('r', $ref);
        if ($header) {
            $x->writeAttribute('s', '1');
        }
        if (is_int($v) || is_float($v)) {
            $x->writeElement('v', (string) $v);
        } else {
            $x->writeAttribute('t', 'inlineStr');
            $x->startElement('is');
            $x->startElement('t');
            $x->writeAttribute('xml:space', 'preserve');
            $text = $v === null ? '' : (string) $v;
            $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $text) ?? '';
            $x->text($text);
            $x->endElement();
            $x->endElement();
        }
        $x->endElement();
    }

    private static function col(int $n): string
    {
        $s = '';
        while ($n > 0) {
            $n--;
            $s = chr(65 + ($n % 26)) . $s;
            $n = intdiv($n, 26);
        }

        return $s;
    }
}
