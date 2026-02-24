<?php

namespace GabrielRavelo\TelegramNotifier;

use Illuminate\Support\Facades\Http;

class Telegram
{
    protected $token;
    protected $chat_id;

    public function __construct()
    {
        $this->token = config('telegram.bot_token');
        $this->chat_id = config('telegram.chat_id');
    }

    public function send($message)
    {
        if (!$this->token || !$this->chat_id) {
            return false;
        }

        $url = "https://api.telegram.org/bot{$this->token}/sendMessage";

        $response = Http::post($url, [
            'chat_id' => $this->chat_id,
            'text' => $message,
            'parse_mode' => 'HTML',
        ]);

        return $response->successful();
    }
}
