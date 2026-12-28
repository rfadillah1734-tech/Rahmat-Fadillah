<?php

namespace App\Support;

use App\Models\TeachingMaterial;
use Illuminate\Support\Facades\Storage;

class SampleFileGenerator
{
    public static function ensure(
        string $path,
        string $title,
        string $author,
        string $description = '',
        ?string $disk = null,
    ): int {
        $storage = Storage::disk($disk ?? TeachingMaterial::fileDisk());

        if (! $storage->exists($path)) {
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            $content = match ($ext) {
                'pdf' => self::makePdf($title, $author, $description),
                'docx' => self::makeDocx($title, $author, $description),
                'pptx' => self::makePptx($title, $author, $description),
                default => self::makePdf($title, $author, $description),
            };

            $storage->put($path, $content);
        }

        return (int) $storage->size($path);
    }

    private static function makePdf(string $title, string $author, string $description): string
    {
        $escape = static function (string $text): string {
            $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
            $ascii = preg_replace('/[^\x20-\x7E]/', ' ', $ascii) ?? $ascii;

            return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $ascii);
        };

        $lines = [
            'Universitas Pendidikan - Repositori Perangkat Ajar',
            '',
            $title,
            'Penulis: '.$author,
            '',
        ];

        foreach (explode("\n", wordwrap($description ?: 'Berkas contoh perangkat ajar.', 76, "\n")) as $line) {
            $lines[] = $line;
        }

        $streamParts = ['BT', '/F1 12 Tf', '50 760 Td', '18 TL'];
        foreach ($lines as $i => $line) {
            $prefix = $i === 0 ? '' : 'T* ';
            $streamParts[] = $prefix.'('.$escape($line).') Tj';
        }
        $streamParts[] = 'ET';
        $stream = implode("\n", $streamParts);

        $objects = [
            '1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj',
            '2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj',
            '3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >> endobj',
            '4 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj',
            '5 0 obj << /Length '.strlen($stream)." >>\nstream\n".$stream."\nendstream\nendobj",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $obj) {
            $offsets[] = strlen($pdf);
            $pdf .= $obj."\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= 'trailer << /Size '.(count($objects) + 1)." /Root 1 0 R >>\n";
        $pdf .= "startxref\n{$xrefOffset}\n%%EOF\n";

        return $pdf;
    }

    private static function makeDocx(string $title, string $author, string $description): string
    {
        $x = static fn (string $s): string => htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
            .'</Types>';

        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
            .'</Relationships>';

        $document = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            .'<w:body>'
            .'<w:p><w:r><w:t>Universitas Pendidikan - Repositori Perangkat Ajar</w:t></w:r></w:p>'
            .'<w:p><w:r><w:rPr><w:b/></w:rPr><w:t>'.$x($title).'</w:t></w:r></w:p>'
            .'<w:p><w:r><w:t>Penulis: '.$x($author).'</w:t></w:r></w:p>'
            .'<w:p><w:r><w:t>'.$x($description ?: 'Berkas contoh perangkat ajar.').'</w:t></w:r></w:p>'
            .'<w:sectPr/>'
            .'</w:body>'
            .'</w:document>';

        return self::makeZip([
            '[Content_Types].xml' => $contentTypes,
            '_rels/.rels' => $rels,
            'word/document.xml' => $document,
        ]);
    }

    private static function makePptx(string $title, string $author, string $description): string
    {
        $x = static fn (string $s): string => htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/ppt/presentation.xml" ContentType="application/vnd.openxmlformats-officedocument.presentationml.presentation.main+xml"/>'
            .'<Override PartName="/ppt/slides/slide1.xml" ContentType="application/vnd.openxmlformats-officedocument.presentationml.slide+xml"/>'
            .'</Types>';

        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="ppt/presentation.xml"/>'
            .'</Relationships>';

        $presRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/slide" Target="slides/slide1.xml"/>'
            .'</Relationships>';

        $presentation = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<p:presentation xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" '
            .'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" '
            .'xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main">'
            .'<p:sldIdLst><p:sldId id="256" r:id="rId1"/></p:sldIdLst>'
            .'<p:sldSz cx="9144000" cy="6858000" type="screen4x3"/>'
            .'<p:notesSz cx="6858000" cy="9144000"/>'
            .'</p:presentation>';

        $slide = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<p:sld xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" '
            .'xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main">'
            .'<p:cSld><p:spTree>'
            .'<p:nvGrpSpPr><p:cNvPr id="1" name=""/><p:cNvGrpSpPr/><p:nvPr/></p:nvGrpSpPr>'
            .'<p:grpSpPr/>'
            .'<p:sp>'
            .'<p:nvSpPr><p:cNvPr id="2" name="Title"/><p:cNvSpPr/><p:nvPr/></p:nvSpPr>'
            .'<p:spPr><a:xfrm><a:off x="609600" y="914400"/><a:ext cx="7924800" cy="4572000"/></a:xfrm></p:spPr>'
            .'<p:txBody><a:bodyPr/><a:lstStyle/>'
            .'<a:p><a:r><a:t>'.$x($title).'</a:t></a:r></a:p>'
            .'<a:p><a:r><a:t>Penulis: '.$x($author).'</a:t></a:r></a:p>'
            .'<a:p><a:r><a:t>'.$x($description ?: 'Berkas contoh media pembelajaran.').'</a:t></a:r></a:p>'
            .'</p:txBody>'
            .'</p:sp>'
            .'</p:spTree></p:cSld>'
            .'</p:sld>';

        return self::makeZip([
            '[Content_Types].xml' => $contentTypes,
            '_rels/.rels' => $rels,
            'ppt/presentation.xml' => $presentation,
            'ppt/_rels/presentation.xml.rels' => $presRels,
            'ppt/slides/slide1.xml' => $slide,
        ]);
    }

    /**
     * Build a valid uncompressed ZIP archive (STORE method) using pure PHP.
     *
     * @param  array<string, string>  $files
     */
    private static function makeZip(array $files): string
    {
        $data = '';
        $central = '';
        $offset = 0;

        foreach ($files as $name => $content) {
            $nameLen = strlen($name);
            $size = strlen($content);
            $crc = crc32($content) & 0xFFFFFFFF;

            $localHeader = pack(
                'VvvvvvVVVvv',
                0x04034B50, // local file header signature
                20,         // version needed
                0,          // general purpose flag
                0,          // compression method (STORE)
                0,          // mod time
                0,          // mod date
                $crc,
                $size,
                $size,
                $nameLen,
                0,          // extra len
            );

            $data .= $localHeader.$name.$content;

            $central .= pack(
                'VvvvvvvVVVvvvvvVV',
                0x02014B50, // central file header signature
                20,         // version made by
                20,         // version needed
                0,          // flag
                0,          // method
                0,          // mod time
                0,          // mod date
                $crc,
                $size,
                $size,
                $nameLen,
                0,          // extra len
                0,          // comment len
                0,          // disk number
                0,          // internal attrs
                0,          // external attrs
                $offset,    // local header offset
            ).$name;

            $offset += strlen($localHeader) + $nameLen + $size;
        }

        $count = count($files);
        $end = pack(
            'VvvvvVVv',
            0x06054B50,
            0,
            0,
            $count,
            $count,
            strlen($central),
            strlen($data),
            0,
        );

        return $data.$central.$end;
    }
}
