<?php
namespace App\Test\TestCase\Controller\Component;

use App\Controller\Component\KeppinServiceComponent;
use Cake\Controller\ComponentRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Controller\Component\KeppinServiceComponent Test Case
 */
class KeppinServiceComponentTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Controller\Component\KeppinServiceComponent
     */
    public $KeppinService;

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $registry = new ComponentRegistry();
        $this->KeppinService = new KeppinServiceComponent($registry);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->KeppinService);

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
