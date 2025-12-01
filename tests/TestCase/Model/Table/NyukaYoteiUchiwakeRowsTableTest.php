<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\NyukaYoteiUchiwakeRowsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\NyukaYoteiUchiwakeRowsTable Test Case
 */
class NyukaYoteiUchiwakeRowsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\NyukaYoteiUchiwakeRowsTable
     */
    public $NyukaYoteiUchiwakeRows;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.nyuka_yotei_uchiwake_rows',
        'app.nyuka_yotei_rows',
        'app.centers',
        'app.vendors',
        'app.products',
        'app.categories',
        'app.groups',
        'app.product_types',
        'app.origins',
        'app.origin_areas',
        'app.staffs',
        'app.stores',
        'app.locations',
        'app.nyuka_rows',
        'app.syukka_shizi_rows',
        'app.allocations',
        'app.deliveries',
        'app.from_locations',
        'app.syukka_rows',
        'app.mochikaeri_rows'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = TableRegistry::exists('NyukaYoteiUchiwakeRows') ? [] : ['className' => 'App\Model\Table\NyukaYoteiUchiwakeRowsTable'];
        $this->NyukaYoteiUchiwakeRows = TableRegistry::get('NyukaYoteiUchiwakeRows', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->NyukaYoteiUchiwakeRows);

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
