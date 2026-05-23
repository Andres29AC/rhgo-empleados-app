<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\App;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    /**
     * Test locale switch route sets session locale.
     *
     * @return void
     */
    public function testLocaleSwitchRouteSetsSession()
    {
        $response = $this->get('/locale/en');

        $response->assertStatus(302);
        $response->assertSessionHas('locale', 'en');

        $response2 = $this->get('/locale/es');
        $response2->assertStatus(302);
        $response2->assertSessionHas('locale', 'es');
    }

    /**
     * Test middleware applies session locale.
     *
     * @return void
     */
    public function testMiddlewareAppliesSessionLocale()
    {
        // Visitar una página con la sesión cargada con inglés
        $this->withSession(['locale' => 'en'])
             ->get('/');

        $this->assertEquals('en', App::getLocale());

        // Visitar con español
        $this->withSession(['locale' => 'es'])
             ->get('/');

        $this->assertEquals('es', App::getLocale());
    }
}
