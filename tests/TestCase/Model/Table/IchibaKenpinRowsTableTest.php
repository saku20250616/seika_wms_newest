<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\IchibaKenpinRowsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\IchibaKenpinRowsTable Test Case
 */
class IchibaKenpinRowsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\IchibaKenpinRowsTable
     */
    public $IchibaKenpinRows;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.ichiba_kenpin_rows',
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
        $config = TableRegistry::exists('IchibaKenpinRows') ? [] : ['className' => 'App\Model\Table\IchibaKenpinRowsTable'];
        $this->IchibaKenpinRows = TableRegistry::get('IchibaKenpinRows', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->IchibaKenpinRows);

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
