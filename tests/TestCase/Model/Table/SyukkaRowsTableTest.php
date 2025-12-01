<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\SyukkaRowsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\SyukkaRowsTable Test Case
 */
class SyukkaRowsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\SyukkaRowsTable
     */
    public $SyukkaRows;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.syukka_rows',
        'app.centers',
        'app.origins',
        'app.origin_areas',
        'app.deliveries',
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
        $config = TableRegistry::exists('SyukkaRows') ? [] : ['className' => 'App\Model\Table\SyukkaRowsTable'];
        $this->SyukkaRows = TableRegistry::get('SyukkaRows', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->SyukkaRows);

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
