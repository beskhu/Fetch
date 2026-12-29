<?php

/*
 * This file is part of the Fetch package.
 *
 * (c) Robert Hafner <tedivm@tedivm.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Fetch;

/**
 * This library is a wrapper around the Imap library functions included in php.
 *
 * @package Fetch
 * @author  Robert Hafner <tedivm@tedivm.com>
 * @author  Sergey Linnik <linniksa@gmail.com>
 */
final class MIME
{
    /**
     * @param string $text
     * @param string $targetCharset
     *
     * @return string
     */
    public static function decode($text, $targetCharset = 'utf-8')
    {
        if (null === $text) {
            return null;
        }

        $result = '';

        foreach (imap_mime_header_decode($text) as $word) {
            $charset = self::resolveCharset($word->text, $word->charset);
            $result .= iconv($charset, $targetCharset, $word->text);
        }

        return $result;
    }

    /**
     * Accept UTF-8 bytes under missing or ASCII labels, regardless of case.
     * Windows-1252 is a best-effort fallback for legacy Western mail.
     * Preserve other explicit charsets, even for ambiguous byte sequences.
     */
    public static function resolveCharset($bytes, $declared)
    {
        $label = trim((string) $declared);
        if (!in_array(strtolower($label), array('', 'default', 'ascii', 'us-ascii'), true)) {
            return $label;
        }

        return preg_match('//u', $bytes) === 1 ? 'UTF-8' : 'Windows-1252';
    }
}
