<?php
namespace App\Test\TestCase\Controller\Component;

use App\Controller\Component\StockServiceComponent;
use Cake\Chronos\Date;
use Cake\Controller\ComponentRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Controller\Component\StockServiceComponent Test Case
 */
class StockServiceComponentTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Controller\Component\StockServiceComponent
     */
    public $StockService;


    public $fixtures = [
        'app.locations',
        'app.origin_areas',
        'app.origins',
        'app.products',
        'app.vendors',
        'app.nyuka_yotei_rows',
        'app.tana_rows',
        'app.syukka_shizi_rows',
        'app.syukka_shizi_allocations'
    ];

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $registry = new ComponentRegistry();
        $this->StockService = new StockServiceComponent($registry);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->StockService);

        parent::tearDown();
    }

//    /**
//     * Test initial setup
//     *
//     * @return void
//     */
//    public function testInitialization()
//    {
//        $this->markTestIncomplete('Not implemented yet.');
//    }

    public function testFindTanaStockCount()
    {
        $centerId = 1;
        $locationCd = '1001002';
        $stockDate = date('Y-m-d');

        $results = $this->StockService->findTanaStock($centerId, $locationCd, $stockDate);
        $this->assertCount(1, $results);
    }

    public function testFindTanaStockResults()
    {
        $centerId = 1;
        $locationCd = '1001002';
        $stockDate = date('Y-m-d');

        $tanaRow = $this->StockService->findTanaStock($centerId, $locationCd, $stockDate)->first();
        $this->assertEquals($centerId, $tanaRow->center_id);
        $this->assertEquals($locationCd, $tanaRow->location_cd);
        $this->assertEquals(Date::parse($stockDate)->addDay(-1), $tanaRow->date);

        $this->assertCount(2, $tanaRow->syukka_shizi_rows);
    }

    public function testFindNyukaYoteiStockCount()
    {
        $centerId = 1;
        $locationCd = '1001002';
        $stockDate = date('Y-m-d');

        $results = $this->StockService->findNyukaYoteiStock($centerId, $locationCd, $stockDate);
        $this->assertCount(1, $results);
    }

    public function testFindNyukaYoteiStockResults()
    {
        $centerId = 1;
        $locationCd = '1001002';
        $stockDate = date('Y-m-d');

        $nyukaYoteiRow = $this->StockService->findNyukaYoteiStock($centerId, $locationCd, $stockDate)->first();
        $this->assertEquals($centerId, $nyukaYoteiRow->center_id);
        $this->assertEquals($locationCd, $nyukaYoteiRow->location_cd);
        $this->assertEquals(Date::parse($stockDate), $nyukaYoteiRow->nyuka_yotei_date);

        $this->assertCount(1, $nyukaYoteiRow->syukka_shizi_rows);
    }

    public function testGenerateStockGroupedSyukkaShiziRows()
    {
        $centerId = 1;
        $locationCd = '1001002';
        $stockDate = date('Y-m-d');

        $tanaStockResults = $this->StockService->findTanaStock($centerId, $locationCd, $stockDate);

        $stockGroupedSyukkaShiziRows = $this->StockService->generateStockGroupedSyukkaShiziRows($tanaStockResults, $stockDate);

        $results = json_decode(json_encode($stockGroupedSyukkaShiziRows));
        pr($results);
    }

}
