<?php

namespace App\Model\Email;

class MimeHeaderEncoder
{
    public const MIME_VERSION = '1.0';
    public const DEFAULT_CHARSET = 'UTF-8';

    public function encode(string $text, string $charset = self::DEFAULT_CHARSET): string
    {
        $text = str_replace(["\r", "\n"], '', $text);
        $text = mb_encode_mimeheader($text, $charset);
        return $text;
    }
}
