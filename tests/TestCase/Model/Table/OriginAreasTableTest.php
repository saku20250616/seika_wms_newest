<?php
namespace App\Test\TestCase\Model\Table;

use App\Model\Table\OriginAreasTable;
use Cake\ORM\TableRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\OriginAreasTable Test Case
 */
class OriginAreasTableTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Table\OriginAreasTable
     */
    public $OriginAreas;

    /**
     * Fixtures
     *
     * @var array
     */
    public $fixtures = [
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
        $config = TableRegistry::exists('OriginAreas') ? [] : ['className' => 'App\Model\Table\OriginAreasTable'];
        $this->OriginAreas = TableRegistry::get('OriginAreas', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->OriginAreas);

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
}
