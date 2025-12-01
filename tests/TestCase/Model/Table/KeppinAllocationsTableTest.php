<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\KeppinAllocationsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\KeppinAllocationsTable Test Case
 */
class KeppinAllocationsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\KeppinAllocationsTable
     */
    public $KeppinAllocations;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.keppin_allocations',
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
        $config = TableRegistry::exists('KeppinAllocations') ? [] : ['className' => 'App\Model\Table\KeppinAllocationsTable'];
        $this->KeppinAllocations = TableRegistry::get('KeppinAllocations', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->KeppinAllocations);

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
