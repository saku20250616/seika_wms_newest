<?php
namespace App\Test\TestCase\Controller\Component;

use App\Controller\Component\PrintNidashihyoServiceComponent;
use Cake\Controller\ComponentRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Controller\Component\PrintNidashihyoServiceComponent Test Case
 */
class PrintNidashihyoServiceComponentTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Controller\Component\PrintNidashihyoServiceComponent
     */
    public $PrintNidashihyoServiceComponent;

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $registry = new ComponentRegistry();
        $this->PrintNidashihyoServiceComponent = new PrintNidashihyoServiceComponent($registry);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->PrintNidashihyoServiceComponent);

        parent::tearDown();
    }

    /**
     * Test initial setup
     *
     * @return void
     */
    public function testInitialization()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
