<?php

namespace Tests\Unit;

use App\Modules\Tasks\Service\EstimateParser;
use PHPUnit\Framework\TestCase;

class UtilityTest extends TestCase
{

    public function testEstimateParser(): void
    {
        $parser = new EstimateParser();

        $this->assertEquals(56, $parser->toMinutes('56м'));
        $this->assertEquals(12 * 60 + 56, $parser->toMinutes('12ч 56м'));
        $this->assertEquals(12 * 60 + 56, $parser->toMinutes('12ч56м'));
        $this->assertEquals(3 * 24 * 60 + 12 * 60 + 56, $parser->toMinutes('3д12ч56м'));

        $this->assertEquals('12ч 56м', $parser->toString((12 * 60 + 56) * 60));
        $this->assertEquals('3д 12ч 56м', $parser->toString((3 * 24 * 60 + 12 * 60 + 56) * 60));
    }
}
