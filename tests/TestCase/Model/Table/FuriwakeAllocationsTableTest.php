<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\FuriwakeAllocationsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\FuriwakeAllocationsTable Test Case
 */
class FuriwakeAllocationsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\FuriwakeAllocationsTable
     */
    public $FuriwakeAllocations;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.furiwake_allocations',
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
        $config = TableRegistry::exists('FuriwakeAllocations') ? [] : ['className' => 'App\Model\Table\FuriwakeAllocationsTable'];
        $this->FuriwakeAllocations = TableRegistry::get('FuriwakeAllocations', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->FuriwakeAllocations);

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
