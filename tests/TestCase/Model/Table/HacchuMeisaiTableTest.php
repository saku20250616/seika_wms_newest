<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\HacchuMeisaiTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\HacchuMeisaiTable Test Case
 */
class HacchuMeisaiTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\HacchuMeisaiTable
     */
    public $HacchuMeisai;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.hacchu_meisai',
        'app.hacchus',
        'app.centers',
        'app.products',
        'app.categories',
        'app.groups',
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
        $config = TableRegistry::exists('HacchuMeisai') ? [] : ['className' => 'App\Model\Table\HacchuMeisaiTable'];
        $this->HacchuMeisai = TableRegistry::get('HacchuMeisai', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->HacchuMeisai);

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
