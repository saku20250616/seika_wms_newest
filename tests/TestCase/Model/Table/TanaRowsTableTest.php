<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\TanaRowsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\TanaRowsTable Test Case
 */
class TanaRowsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\TanaRowsTable
     */
    public $TanaRows;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.tana_rows',
        'app.tanas',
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
        $config = TableRegistry::exists('TanaRows') ? [] : ['className' => 'App\Model\Table\TanaRowsTable'];
        $this->TanaRows = TableRegistry::get('TanaRows', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->TanaRows);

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
