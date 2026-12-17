<?php

namespace Tests;

use Illuminate\Support\Facades\Event;
use Overtrue\EasySms\EasySms;

/**
 * Class FeatureTest.
 */
class FeatureTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();

        Event::fake();

        config(['auth.providers.users.model' => User::class]);
    }

    public function test_resolves_easy_sms_by_class_and_alias(): void
    {
        config(['services.easy-sms' => ['timeout' => 5.0]]);

        $byClass = $this->app->make(EasySms::class);
        $byAlias = $this->app->make('easy-sms');

        $this->assertInstanceOf(EasySms::class, $byClass);
        $this->assertInstanceOf(EasySms::class, $byAlias);
        $this->assertSame(5.0, $byClass->getConfig()->get('timeout'));
        $this->assertSame(5.0, $byAlias->getConfig()->get('timeout'));
    }

    public function test_resolves_fresh_client_with_updated_configuration(): void
    {
        config(['services.easy-sms' => ['timeout' => 5.0]]);
        $first = $this->app->make('easy-sms');

        config(['services.easy-sms.timeout' => 10.0]);
        $second = $this->app->make('easy-sms');

        $this->assertNotSame($first, $second);
        $this->assertSame(5.0, $first->getConfig()->get('timeout'));
        $this->assertSame(10.0, $second->getConfig()->get('timeout'));
    }
}
