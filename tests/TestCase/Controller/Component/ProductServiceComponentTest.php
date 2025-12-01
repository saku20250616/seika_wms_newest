<?php
namespace App\Test\TestCase\Controller\Component;

use App\Controller\Component\ProductServiceComponent;
use Cake\Controller\ComponentRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Controller\Component\ProductServiceComponent Test Case
 */
class ProductServiceComponentTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Controller\Component\ProductServiceComponent
     */
    public $ProductService;

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $registry = new ComponentRegistry();
        $this->ProductService = new ProductServiceComponent($registry);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->ProductService);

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
