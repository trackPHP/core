<?php

declare(strict_types=1);

namespace TrackPHP\Support;

/**
 * HTML-escape for safe text nodes and attributes.
 */
function safeEscape(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false);
}
