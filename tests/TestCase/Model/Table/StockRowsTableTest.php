<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\StockRowsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\StockRowsTable Test Case
 */
class StockRowsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\StockRowsTable
     */
    public $StockRows;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.stock_rows',
        'app.centers',
        'app.origins',
        'app.origin_areas',
        'app.reasons'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = TableRegistry::exists('StockRows') ? [] : ['className' => 'App\Model\Table\StockRowsTable'];
        $this->StockRows = TableRegistry::get('StockRows', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->StockRows);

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
