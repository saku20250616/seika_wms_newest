<?php
namespace App\Test\TestCase\Controller\Component;

use App\Controller\Component\HacchuServiceComponent;
use Cake\Controller\ComponentRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Controller\Component\HacchuServiceComponent Test Case
 */
class HacchuServiceComponentTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Controller\Component\HacchuServiceComponent
     */
    public $HacchuService;

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $registry = new ComponentRegistry();
        $this->HacchuService = new HacchuServiceComponent($registry);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->HacchuService);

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
