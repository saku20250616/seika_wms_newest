<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\TanasTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\TanasTable Test Case
 */
class TanasTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\TanasTable
     */
    public $Tanas;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.tanas',
        'app.centers',
        'app.warehouses'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = TableRegistry::exists('Tanas') ? [] : ['className' => 'App\Model\Table\TanasTable'];
        $this->Tanas = TableRegistry::get('Tanas', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Tanas);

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
