<?php
/**
 * Tests for NotaryNihari
 */

use PHPUnit\Framework\TestCase;
use Notarynihari\Notarynihari;

class NotarynihariTest extends TestCase {
    private Notarynihari $instance;

    protected function setUp(): void {
        $this->instance = new Notarynihari(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Notarynihari::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
