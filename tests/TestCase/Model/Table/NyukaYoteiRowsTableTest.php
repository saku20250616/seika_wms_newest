<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\NyukaYoteiRowsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\NyukaYoteiRowsTable Test Case
 */
class NyukaYoteiRowsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\NyukaYoteiRowsTable
     */
    public $NyukaYoteiRows;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.nyuka_yotei_rows',
        'app.nyuka_yotei',
        'app.staffs',
        'app.stores',
        'app.centers',
        'app.origins'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = TableRegistry::exists('NyukaYoteiRows') ? [] : ['className' => 'App\Model\Table\NyukaYoteiRowsTable'];
        $this->NyukaYoteiRows = TableRegistry::get('NyukaYoteiRows', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->NyukaYoteiRows);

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
