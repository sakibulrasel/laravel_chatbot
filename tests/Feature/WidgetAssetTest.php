<?php

namespace SakibulHaque\LaravelChatbot\Tests\Feature;

use SakibulHaque\LaravelChatbot\Tests\TestCase;

class WidgetAssetTest extends TestCase
{
    public function test_widget_view_references_published_assets(): void
    {
        $response = $this->get('/chatbot/widget');

        $response->assertOk()
            ->assertSee('vendor/chatbot/chatbot-widget.css', false)
            ->assertSee('vendor/chatbot/chatbot-widget.js', false)
            ->assertSee('data-laravel-chatbot-widget', false);
    }
}
