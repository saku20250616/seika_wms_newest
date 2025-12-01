<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\MochikaeriRowsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\MochikaeriRowsTable Test Case
 */
class MochikaeriRowsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\MochikaeriRowsTable
     */
    public $MochikaeriRows;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.mochikaeri_rows',
        'app.centers',
        'app.origins',
        'app.origin_areas',
        'app.deliveries',
        'app.syukka_shizi_rows',
        'app.staffs',
        'app.stores',
        'app.vendors',
        'app.allocations',
        'app.locations',
        'app.from_locations',
        'app.products',
        'app.categories',
        'app.groups',
        'app.product_types',
        'app.syukka_rows'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = TableRegistry::exists('MochikaeriRows') ? [] : ['className' => 'App\Model\Table\MochikaeriRowsTable'];
        $this->MochikaeriRows = TableRegistry::get('MochikaeriRows', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->MochikaeriRows);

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
