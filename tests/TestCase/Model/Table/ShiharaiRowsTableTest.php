<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ShiharaiRowsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ShiharaiRowsTable Test Case
 */
class ShiharaiRowsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\ShiharaiRowsTable
     */
    public $ShiharaiRows;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.shiharai_rows',
        'app.centers',
        'app.origins',
        'app.origin_areas',
        'app.staffs',
        'app.stores'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = TableRegistry::exists('ShiharaiRows') ? [] : ['className' => 'App\Model\Table\ShiharaiRowsTable'];
        $this->ShiharaiRows = TableRegistry::get('ShiharaiRows', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->ShiharaiRows);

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
