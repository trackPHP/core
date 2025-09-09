<?php
declare(strict_types=1);

namespace TrackPHP\Tests\Support;

use PHPUnit\Framework\TestCase;

use function TrackPHP\Support\safeEscape;

final class HelpersTest extends TestCase
{
    public function testEscapesHtmlSpecialChars(): void
    {
        $this->assertSame('&lt;b&gt;', safeEscape('<b>'));
        $this->assertSame('&amp;', safeEscape('&'));
        $this->assertSame('&quot;', safeEscape('"'));
        $this->assertSame('&#039;', safeEscape("'"));
    }

    public function testPassesThroughSafeStrings(): void
    {
        $this->assertSame('Hello', safeEscape('Hello'));
    }

    public function testCastsNonStringValues(): void
    {
        $this->assertSame('123', safeEscape(123));
        $this->assertSame('1', safeEscape(true));
        $this->assertSame('', safeEscape(null));
    }

    public function testHandlesUnicodeSafely(): void
    {
        // Should not corrupt UTF-8 characters
        $this->assertSame('€uro', safeEscape('€uro'));
    }
}
