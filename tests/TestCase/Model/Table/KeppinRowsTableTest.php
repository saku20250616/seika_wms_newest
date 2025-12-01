<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\KeppinRowsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\KeppinRowsTable Test Case
 */
class KeppinRowsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\KeppinRowsTable
     */
    public $KeppinRows;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.keppin_rows',
        'app.centers',
        'app.deliveries',
        'app.origins',
        'app.origin_areas',
        'app.furiwake_rows',
        'app.products',
        'app.categories',
        'app.groups',
        'app.product_types',
        'app.furiwake_allocations',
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
        $config = TableRegistry::exists('KeppinRows') ? [] : ['className' => 'App\Model\Table\KeppinRowsTable'];
        $this->KeppinRows = TableRegistry::get('KeppinRows', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->KeppinRows);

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
