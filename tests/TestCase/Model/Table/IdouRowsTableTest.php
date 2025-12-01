<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\IdouRowsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\IdouRowsTable Test Case
 */
class IdouRowsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\IdouRowsTable
     */
    public $IdouRows;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.idou_rows',
        'app.from_centers',
        'app.to_centers',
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
        $config = TableRegistry::exists('IdouRows') ? [] : ['className' => 'App\Model\Table\IdouRowsTable'];
        $this->IdouRows = TableRegistry::get('IdouRows', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->IdouRows);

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
