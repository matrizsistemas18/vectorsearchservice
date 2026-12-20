<?php
/**
 * Tests for vectorsearchservice
 */

use PHPUnit\Framework\TestCase;
use Vectorsearchservice\Vectorsearchservice;

class VectorsearchserviceTest extends TestCase {
    private Vectorsearchservice $instance;

    protected function setUp(): void {
        $this->instance = new Vectorsearchservice(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Vectorsearchservice::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
