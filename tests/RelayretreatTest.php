<?php
/**
 * Tests for relayretreat
 */

use PHPUnit\Framework\TestCase;
use Relayretreat\Relayretreat;

class RelayretreatTest extends TestCase {
    private Relayretreat $instance;

    protected function setUp(): void {
        $this->instance = new Relayretreat(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Relayretreat::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
