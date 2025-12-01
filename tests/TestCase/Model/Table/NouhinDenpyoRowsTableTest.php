<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\NouhinDenpyoRowsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\NouhinDenpyoRowsTable Test Case
 */
class NouhinDenpyoRowsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\NouhinDenpyoRowsTable
     */
    public $NouhinDenpyoRows;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.nouhin_denpyo_rows',
        'app.centers',
        'app.origins',
        'app.origin_areas',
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
        $config = TableRegistry::exists('NouhinDenpyoRows') ? [] : ['className' => 'App\Model\Table\NouhinDenpyoRowsTable'];
        $this->NouhinDenpyoRows = TableRegistry::get('NouhinDenpyoRows', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->NouhinDenpyoRows);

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
