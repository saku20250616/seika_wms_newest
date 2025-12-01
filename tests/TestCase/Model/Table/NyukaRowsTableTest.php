<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\NyukaRowsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\NyukaRowsTable Test Case
 */
class NyukaRowsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\NyukaRowsTable
     */
    public $NyukaRows;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.nyuka_rows',
        'app.centers',
        'app.origins',
        'app.origin_areas',
        'app.org_origins',
        'app.nyuka_yotei_rows',
        'app.vendors',
        'app.products',
        'app.categories',
        'app.groups',
        'app.staffs',
        'app.stores',
        'app.locations'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = TableRegistry::exists('NyukaRows') ? [] : ['className' => 'App\Model\Table\NyukaRowsTable'];
        $this->NyukaRows = TableRegistry::get('NyukaRows', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->NyukaRows);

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
