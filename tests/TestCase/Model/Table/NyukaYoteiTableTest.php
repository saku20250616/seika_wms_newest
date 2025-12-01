<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\NyukaYoteiTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\NyukaYoteiTable Test Case
 */
class NyukaYoteiTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\NyukaYoteiTable
     */
    public $NyukaYotei;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.nyuka_yotei',
        'app.vendors',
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
        $config = TableRegistry::exists('NyukaYotei') ? [] : ['className' => 'App\Model\Table\NyukaYoteiTable'];
        $this->NyukaYotei = TableRegistry::get('NyukaYotei', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->NyukaYotei);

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
