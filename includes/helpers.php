<?php
// Small helper functions used by many pages (included at the end of includes/db.php).
// They only format data for the page; all database work stays in the pages themselves.

// 1. Short way to escape text before printing it into HTML.
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// 1b. Print aria-current="page" when the page being shown is one of $pages (menu highlighting).
function navCurrent($pages, $currentPage)
{
    return in_array($currentPage, (array) $pages) ? 'aria-current="page"' : '';
}

// 2. Every category has its own wristband colour, used as the CSS class "band-<colour>".
// The four sample categories have fixed colours; new categories cycle through the extra ones.
function categoryInk($name, $id = 0)
{
    $fixed = ['academic' => 'violet', 'music' => 'orange', 'social' => 'teal', 'sport' => 'lime'];
    $key = strtolower(trim($name));
    if (isset($fixed[$key])) {
        return $fixed[$key];
    }
    // New categories use the colours the sample categories don't, so they don't look the same.
    $extra = ['pink', 'sky', 'amber'];
    return $extra[$id % count($extra)];
}

// 3. Catalogue number for an event, e.g. 14 -> "No. 014".
function eventNumber($id)
{
    return 'No. ' . str_pad($id, 3, '0', STR_PAD_LEFT);
}

// 4. How full an event is, as a whole percentage from 0 to 100.
function fillPercent($booked, $capacity)
{
    if ($capacity <= 0) {
        return 100;
    }
    return (int) min(100, round($booked / $capacity * 100));
}

// 5. A short label for how many places are left.
function placesLabel($left, $capacity)
{
    if ($left <= 0) {
        return 'Fully booked';
    }
    if ($left <= max(5, $capacity * 0.15)) {
        return 'Only ' . $left . ' left';
    }
    return $left . ' of ' . $capacity . ' left';
}

// 6. "Today", "Tomorrow", "In 5 days" or "3 days ago" for an event date.
function relativeDay($date)
{
    $days = (int) round((strtotime($date) - strtotime(date('Y-m-d'))) / 86400);
    if ($days == 0) return 'Today';
    if ($days == 1) return 'Tomorrow';
    if ($days == -1) return 'Yesterday';
    if ($days > 1) return 'In ' . $days . ' days';
    return abs($days) . ' days ago';
}

// 7. Print an icon from the SVG sprite in includes/icons.php.
function icon($name, $class = '')
{
    return '<svg class="icon ' . $class . '" aria-hidden="true" focusable="false"><use href="#i-' . $name . '"></use></svg>';
}

// 8. Star rating drawn with the star icon (filled and empty), with a text label for screen readers.
function stars($rating)
{
    $rating = (int) round($rating);
    $html = '<span class="stars" role="img" aria-label="' . $rating . ' out of 5 stars">';
    for ($i = 1; $i <= 5; $i++) {
        $html .= icon('star', $i <= $rating ? 'on' : 'off');
    }
    return $html . '</span>';
}

// 9. Initials for an avatar, e.g. "Tahmid Ankur" -> "TA".
function initials($name)
{
    $letters = '';
    foreach (preg_split('/\s+/', trim($name)) as $part) {
        if ($part != '' && strlen($letters) < 2) {
            $letters .= strtoupper($part[0]);
        }
    }
    return $letters == '' ? '?' : $letters;
}

// 10. A Code 128 (set B) barcode as an inline SVG, used on the printable ticket.
// Each character becomes 3 bars and 3 spaces; the pattern table is the official Code 128 table.
function barcodeSvg($text)
{
    $patterns = [
        '212222','222122','222221','121223','121322','131222','122213','122312','132212','221213',
        '221312','231212','112232','122132','122231','113222','123122','123221','223211','221132',
        '221231','213212','223112','312131','311222','321122','321221','312212','322112','322211',
        '212123','212321','232121','111323','131123','131321','112313','132113','132311','211313',
        '231113','231311','112133','112331','132131','113123','113321','133121','313121','211331',
        '231131','213113','213311','213131','311123','311321','331121','312113','312311','332111',
        '314111','221411','431111','111224','111422','121124','121421','141122','141221','112214',
        '112412','122114','122411','142112','142211','241211','221114','413111','241112','134111',
        '111242','121142','121241','114212','124112','124211','411212','421112','421211','212141',
        '214121','412121','111143','111341','131141','114113','114311','411113','411311','113141',
        '114131','311141','411131','211412','211214','211232',
    ];
    $codes = [104];                       // 104 = "Start B"
    foreach (str_split($text) as $char) {
        $codes[] = ord($char) - 32;
    }
    $checksum = 104;
    for ($i = 1; $i < count($codes); $i++) {
        $checksum += $codes[$i] * $i;
    }
    $codes[] = $checksum % 103;
    $bars = '';
    foreach ($codes as $code) {
        $bars .= $patterns[$code];
    }
    $bars .= '2331112';                   // "Stop" pattern

    // Draw the bars: odd positions are black bars, even positions are white spaces.
    $x = 10;
    $rects = '';
    foreach (str_split($bars) as $index => $width) {
        if ($index % 2 == 0) {
            $rects .= '<rect x="' . $x . '" y="0" width="' . $width . '" height="60"/>';
        }
        $x += $width;
    }
    $total = $x + 10;
    return '<svg class="barcode" viewBox="0 0 ' . $total . ' 60" preserveAspectRatio="none" role="img" aria-label="Barcode for ' . e($text) . '">' . $rects . '</svg>';
}
