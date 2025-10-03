<?php

namespace Tests\Feature;

use Tests\TestCase;

class ShowAllTasksTest extends TestCase
{

    public function testCanShowPage(): void
    {
        $response = $this->get(uri: '/');

        $response->assertStatus(status: 200);
    }
}
