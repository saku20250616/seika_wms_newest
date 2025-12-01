<?php
namespace App\Test\TestCase\Model\Behavior;

use App\Model\Behavior\AutoNumberBehavior;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Behavior\AutoNumberBehavior Test Case
 */
class AutoNumberBehaviorTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Behavior\AutoNumberBehavior
     */
    public $AutoNumber;

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $this->AutoNumber = new AutoNumberBehavior();
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->AutoNumber);

        parent::tearDown();
    }

    /**
     * Test initial setup
     *
     * @return void
     */
    public function testInitialization()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
