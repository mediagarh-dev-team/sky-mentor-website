<?php
/* ============================================================
   Downloads the enquiries as a CSV or Excel (.xlsx) file.

     export.php?format=csv
     export.php?format=xlsx
     export.php?format=xlsx&q=jaipur     only the rows that search matches

   Unlike the admin list there is no 500 row cap: the file holds
   every matching enquiry.

   The .xlsx is built by hand (a few XML parts in a zip) so nothing
   has to be installed on the hosting account.
   ============================================================ */

require __DIR__ . '/config.php';
security_headers();
require_login();

$format = (($_GET['format'] ?? '') === 'xlsx') ? 'xlsx' : 'csv';
$search = trim((string) ($_GET['q'] ?? ''));

// Database column => heading in the file, with a column width for Excel.
$COLUMNS = [
    'id'               => ['ID', 8],
    'created_at'       => ['Received', 20],
    'name'             => ['Name', 24],
    'phone'            => ['Phone', 14],
    'email'            => ['Email', 30],
    'city'             => ['City', 16],
    'course'           => ['Program', 28],
    'education'        => ['Education', 16],
    'looking_for'      => ['Looking for', 34],
    'timeline'         => ['Timeline', 22],
    'investment_ready' => ['50-65L ready', 13],
    'financing'        => ['Financing', 22],
    'parental_support' => ['Parental support', 22],
    'source'           => ['Form', 14],
    'utm_source'       => ['Campaign source', 18],
    'utm_medium'       => ['Campaign medium', 18],
    'utm_campaign'     => ['Campaign name', 24],
    'referrer'         => ['Referrer', 30],
    'page_url'         => ['Page', 40],
    'odoo_lead_id'     => ['Odoo lead ID', 13],
];

try {
    ensure_schema();
    list($where, $params) = enquiry_search_where($search);
    $stmt = db()->prepare(
        'SELECT * FROM enquiries' . $where . ' ORDER BY created_at DESC, id DESC'
    );
    $stmt->execute($params);
    $rows = $stmt->fetchAll();
} catch (Throwable $ex) {
    error_log('[SMA admin export] ' . $ex->getMessage());
    $qs = http_build_query([
        'm' => 'Could not export the enquiries. Please try again.',
        't' => 'err',
        'q' => $search,
    ]);
    header('Location: index.php?' . $qs);
    exit;
}

/**
 * One CSV line. Every field is quoted, so commas, quotes and line
 * breaks inside an answer cannot break the row apart.
 */
function csv_line(array $fields) {
    $out = [];
    foreach ($fields as $v) {
        $v = (string) $v;
        // A cell starting with = + - or @ is run as a formula when the file
        // is opened in Excel. Visitors type these values, so defuse them.
        if ($v !== '' && strpos("=+-@\t\r", $v[0]) !== false) {
            $v = "'" . $v;
        }
        $out[] = '"' . str_replace('"', '""', $v) . '"';
    }
    return implode(',', $out) . "\r\n";
}

/**
 * Spreadsheet column letters: 0 => A, 25 => Z, 26 => AA.
 */
function xlsx_col($i) {
    $s = '';
    for ($i++; $i > 0; $i = intdiv($i - 1, 26)) {
        $s = chr(65 + ($i - 1) % 26) . $s;
    }
    return $s;
}

/**
 * Text made safe for an XML part: control characters that XML forbids
 * are dropped, the rest is escaped.
 */
function xlsx_text($v) {
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', (string) $v);
    return htmlspecialchars($v, ENT_QUOTES | ENT_XML1 | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * The worksheet XML: a bold, frozen, filterable heading row and one row
 * per enquiry. Values are written as text so a phone number keeps every
 * digit and nothing is ever read as a formula; only the id is a number.
 */
function xlsx_sheet(array $columns, array $rows) {
    $lastCol = xlsx_col(count($columns) - 1);

    $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
         . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
         . '<sheetViews><sheetView workbookViewId="0">'
         . '<pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/>'
         . '</sheetView></sheetViews><cols>';

    $n = 0;
    foreach ($columns as $def) {
        $n++;
        $xml .= '<col min="' . $n . '" max="' . $n . '" width="' . (int) $def[1] . '" customWidth="1"/>';
    }
    $xml .= '</cols><sheetData><row r="1">';

    $c = 0;
    foreach ($columns as $def) {
        $xml .= '<c r="' . xlsx_col($c++) . '1" s="1" t="inlineStr"><is><t>'
              . xlsx_text($def[0]) . '</t></is></c>';
    }
    $xml .= '</row>';

    $r = 1;
    foreach ($rows as $row) {
        $r++;
        $xml .= '<row r="' . $r . '">';
        $c = 0;
        foreach ($columns as $key => $def) {
            $ref = xlsx_col($c++) . $r;
            $v   = (string) ($row[$key] ?? '');
            if ($v === '') continue;
            if ($key === 'id') {
                $xml .= '<c r="' . $ref . '"><v>' . (int) $v . '</v></c>';
            } else {
                $xml .= '<c r="' . $ref . '" t="inlineStr"><is><t xml:space="preserve">'
                      . xlsx_text($v) . '</t></is></c>';
            }
        }
        $xml .= '</row>';
    }

    return $xml . '</sheetData><autoFilter ref="A1:' . $lastCol . $r . '"/></worksheet>';
}

/**
 * Pack files into a zip archive, which is all an .xlsx is. Written out
 * by hand so the export does not depend on the ZipArchive extension.
 */
function zip_pack(array $files) {
    $body = '';
    $dir  = '';
    foreach ($files as $name => $data) {
        $method = 0;                    // stored
        $packed = $data;
        if (function_exists('gzdeflate')) {
            $method = 8;                // deflated
            $packed = gzdeflate($data);
        }
        $offset = strlen($body);
        // version needed, flags, method, time, date, crc, sizes, name and extra length
        $head = pack('vvvvvVVVvv', 20, 0, $method, 0, 0x21,
                     crc32($data), strlen($packed), strlen($data), strlen($name), 0);

        $body .= "PK\x03\x04" . $head . $name . $packed;
        $dir  .= "PK\x01\x02" . pack('v', 20) . $head
               . pack('vvvVV', 0, 0, 0, 0, $offset) . $name;
    }
    $count = count($files);
    return $body . $dir . "PK\x05\x06"
         . pack('vvvvVVv', 0, 0, $count, $count, strlen($dir), strlen($body), 0);
}

/**
 * A complete single-sheet workbook as a binary string.
 */
function xlsx_build(array $columns, array $rows) {
    $ns = 'http://schemas.openxmlformats.org';
    $head = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';

    return zip_pack([
        '[Content_Types].xml' => $head
            . '<Types xmlns="' . $ns . '/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>',

        '_rels/.rels' => $head
            . '<Relationships xmlns="' . $ns . '/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="' . $ns . '/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>',

        'xl/workbook.xml' => $head
            . '<workbook xmlns="' . $ns . '/spreadsheetml/2006/main" xmlns:r="' . $ns . '/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Enquiries" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>',

        'xl/_rels/workbook.xml.rels' => $head
            . '<Relationships xmlns="' . $ns . '/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="' . $ns . '/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="' . $ns . '/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>',

        // Style 0 is the default cell, style 1 the bold heading row.
        'xl/styles.xml' => $head
            . '<styleSheet xmlns="' . $ns . '/spreadsheetml/2006/main">'
            . '<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><name val="Calibri"/></font></fonts>'
            . '<fills count="2"><fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill></fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2"><xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/></cellXfs>'
            . '</styleSheet>',

        'xl/worksheets/sheet1.xml' => xlsx_sheet($columns, $rows),
    ]);
}

/* ---------- build the file ---------- */
if ($format === 'xlsx') {
    $file = xlsx_build($COLUMNS, $rows);
    $type = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
} else {
    // The BOM tells Excel the file is UTF-8, so names in Hindi stay readable.
    $file = "\xEF\xBB\xBF" . csv_line(array_column($COLUMNS, 0));
    foreach ($rows as $row) {
        $line = [];
        foreach ($COLUMNS as $key => $def) {
            $line[] = $row[$key] ?? '';
        }
        $file .= csv_line($line);
    }
    $type = 'text/csv; charset=utf-8';
}

$filename = 'sky-mentors-enquiries-' . date('Y-m-d') . '.' . $format;

// The file is full of personal details: never let a proxy or the
// browser keep a copy.
header('Content-Type: ' . $type);
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . strlen($file));
header('Cache-Control: no-store, private');
header('Pragma: no-cache');

echo $file;
