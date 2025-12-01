<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\NouhinRowsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\NouhinRowsTable Test Case
 */
class NouhinRowsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\NouhinRowsTable
     */
    public $NouhinRows;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.nouhin_rows',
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
        $config = TableRegistry::exists('NouhinRows') ? [] : ['className' => 'App\Model\Table\NouhinRowsTable'];
        $this->NouhinRows = TableRegistry::get('NouhinRows', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->NouhinRows);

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
