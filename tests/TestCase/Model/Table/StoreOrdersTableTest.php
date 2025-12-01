<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\StoreOrdersTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\StoreOrdersTable Test Case
 */
class StoreOrdersTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\StoreOrdersTable
     */
    public $StoreOrders;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.StoreOrders',
        'app.Centers',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = TableRegistry::getTableLocator()->exists('StoreOrders') ? [] : ['className' => StoreOrdersTable::class];
        $this->StoreOrders = TableRegistry::getTableLocator()->get('StoreOrders', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->StoreOrders);

        parent::tearDown();
    }

    /**
     * Test initialize method
     *
     * @return void
     */
    public function testInitialize()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test validationDefault method
     *
     * @return void
     */
    public function testValidationDefault()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     */
    public function testBuildRules()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
