<?php
/**
 * Tests for NFTPoolKit
 */

use PHPUnit\Framework\TestCase;
use Nftpoolkit\Nftpoolkit;

class NftpoolkitTest extends TestCase {
    private Nftpoolkit $instance;

    protected function setUp(): void {
        $this->instance = new Nftpoolkit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Nftpoolkit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
