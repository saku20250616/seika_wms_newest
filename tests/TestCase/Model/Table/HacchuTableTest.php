<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\HacchuTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\HacchuTable Test Case
 */
class HacchuTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\HacchuTable
     */
    public $Hacchu;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.hacchu',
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
        $config = TableRegistry::exists('Hacchu') ? [] : ['className' => 'App\Model\Table\HacchuTable'];
        $this->Hacchu = TableRegistry::get('Hacchu', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->Hacchu);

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

    public function testAutoIncrementHacchuNo()
    {
        $hacchu_date = date("Y-m-d");

        $records = [
            [
                'hacchu_date' => $hacchu_date,
                'hacchu_no' => '',
                'vendor_id' => 1,
                'nyuka_date' => '2017-01-15',
                'staff_id' => 1,
                'status' => 1,
                'bikou' => 'Lorem ipsum dolor sit amet',
            ],
            [
                'hacchu_date' => $hacchu_date,
                'hacchu_no' => '',
                'vendor_id' => 1,
                'nyuka_date' => '2017-01-20',
                'staff_id' => 1,
                'status' => 1,
                'bikou' => 'Lorem ipsum dolor sit amet',
            ],
        ];

        $entities = $this->Hacchu->newEntities($records);

        $expect = 1;

        foreach($entities as $entity) {
            $this->Hacchu->save($entity);
            $this->assertEquals($entity->hacchu_no, $expect++);
        }
    }
}
