<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Корень приложения редиректит на список задач,
     * а гостя уже оттуда middleware auth уводит на /login.
     *
     * @return void
     */
    public function test_the_application_redirects_root_to_tasks()
    {
        $response = $this->get('/');

        $response->assertRedirect('/tasks');
    }
}
