<?php

declare(strict_types=1);

namespace Tests\Unit\infrastructure\Http\Controllers;

use App\Infrastructure\Http\Controllers\IndexController;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(IndexController::class)]
class IndexControllerTest extends TestCase
{
    public function testIndexReturnsViewWithTasks(): void
    {
        #todo
    }
}
