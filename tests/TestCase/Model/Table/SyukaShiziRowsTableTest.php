<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\SyukaShiziRowsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\SyukaShiziRowsTable Test Case
 */
class SyukaShiziRowsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\SyukaShiziRowsTable
     */
    public $SyukaShiziRows;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.syuka_shizi_rows',
        'app.centers',
        'app.staffs',
        'app.stores',
        'app.origins',
        'app.origin_areas'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = TableRegistry::exists('SyukaShiziRows') ? [] : ['className' => 'App\Model\Table\SyukaShiziRowsTable'];
        $this->SyukaShiziRows = TableRegistry::get('SyukaShiziRows', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->SyukaShiziRows);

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
