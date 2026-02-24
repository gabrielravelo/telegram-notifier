<?php

namespace GabrielRavelo\TelegramNotifier\Tests;

use Orchestra\Testbench\TestCase;
use GabrielRavelo\TelegramNotifier\TelegramServiceProvider;
use GabrielRavelo\TelegramNotifier\Facades\TelegramFacade;
use Illuminate\Support\Facades\Http;

class TelegramTest extends TestCase
{
    // 1. Decimos a Orchestra que cargue nuestro Service Provider
    protected function getPackageProviders($app)
    {
        return [TelegramServiceProvider::class];
    }

    // 2. Definimos alias (opcional)
    protected function getPackageAliases($app)
    {
        return [
            'Telegram' => TelegramFacade::class,
        ];
    }

    // 3. Configuramos el entorno de prueba
    protected function getEnvironmentSetUp($app)
    {
        $app['config']->set('telegram.bot_token', 'test_token');
        $app['config']->set('telegram.chat_id', '123456');
    }

    /** @test */
    public function it_can_send_a_message()
    {
        // Fingimos la respuesta de la API de Telegram para no enviar un mensaje real
        Http::fake([
            'https://api.telegram.org/*' => Http::response(['ok' => true], 200),
        ]);

        $status = TelegramFacade::send('Mensaje de prueba');

        $this->assertTrue($status);
    }
}