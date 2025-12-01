<?php
namespace App\Test\TestCase\Model\Behavior;

use App\Model\Behavior\DeleteCacheBehavior;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Behavior\DeleteCacheBehavior Test Case
 */
class DeleteCacheBehaviorTest extends TestCase
{

    /**
     * Test subject
     *
     * @var \App\Model\Behavior\DeleteCacheBehavior
     */
    public $DeleteCache;

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $this->DeleteCache = new DeleteCacheBehavior();
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown(): void
    {
        unset($this->DeleteCache);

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
