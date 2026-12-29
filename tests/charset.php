<?php
// Run with php tests/charset.php. No IMAP server or credentials required.
require dirname(__DIR__) . '/src/Fetch/MIME.php';
$cases = array(
    array('default', 'Été', 'Été'),
    array('ASCII', 'Forêt 🌲', 'Forêt 🌲'),
    array('ascii', 'Café', 'Café'),
    array(' Us-AsCiI ', '東京', '東京'),
    array(null, 'Plain text', 'Plain text'),
    array('', '', ''),
    array('default', "L\x92eau", 'L’eau'),
    array('US-ASCII', "\x80", '€'),
    array('iso-8859-1', "Fran\xe7ais", 'Français'),
    array('UTF-8', 'à', 'à'),
    array('ISO-8859-1', "\xc3\xa9", 'Ã©'),
);
foreach ($cases as $index => $case) {
    list($label, $bytes, $expected) = $case;
    $source = Fetch\MIME::resolveCharset($bytes, $label);
    if (iconv($source, 'UTF-8', $bytes) !== $expected) {
        throw new RuntimeException('Failed case ' . $index);
    }
}
echo count($cases) . " charset cases passed\n";
