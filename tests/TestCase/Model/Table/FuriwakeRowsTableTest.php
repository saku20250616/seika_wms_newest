<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\FuriwakeRowsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\FuriwakeRowsTable Test Case
 */
class FuriwakeRowsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\FuriwakeRowsTable
     */
    public $FuriwakeRows;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.furiwake_rows',
        'app.centers',
        'app.deliveries',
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
        $config = TableRegistry::exists('FuriwakeRows') ? [] : ['className' => 'App\Model\Table\FuriwakeRowsTable'];
        $this->FuriwakeRows = TableRegistry::get('FuriwakeRows', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->FuriwakeRows);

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
