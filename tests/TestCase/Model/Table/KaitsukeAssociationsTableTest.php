<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\KaitsukeAssociationsTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\KaitsukeAssociationsTable Test Case
 */
class KaitsukeAssociationsTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\KaitsukeAssociationsTable
     */
    public $KaitsukeAssociations;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
        'app.kaitsuke_associations',
        'app.keppin_rows',
        'app.centers',
        'app.deliveries',
        'app.origins',
        'app.origin_areas',
        'app.vendors',
        'app.products',
        'app.categories',
        'app.groups',
        'app.product_types',
        'app.keppin_allocations',
        'app.syukka_shizi_rows',
        'app.staffs',
        'app.stores',
        'app.allocations',
        'app.locations',
        'app.from_locations',
        'app.syukka_rows',
        'app.mochikaeri_rows',
        'app.hacchu_rows',
        'app.nyuka_yotei_rows',
        'app.nyuka_rows',
        'app.nyuka_yotei_uchiwake_rows',
        'app.mochikaeri_yotei_rows',
        'app.furiwake_rows',
        'app.furiwake_allocations'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $config = TableRegistry::exists('KaitsukeAssociations') ? [] : ['className' => 'App\Model\Table\KaitsukeAssociationsTable'];
        $this->KaitsukeAssociations = TableRegistry::get('KaitsukeAssociations', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->KaitsukeAssociations);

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
