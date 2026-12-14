<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class SupportSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_support_request_is_saved_and_sent_using_the_smtp_mailer(): void
    {
        config(['support.email' => 'support@example.test']);

        $message = Mockery::mock(Message::class);
        $message->shouldReceive('to')->once()->with('support@example.test')->andReturnSelf();
        $message->shouldReceive('replyTo')->once()->with('sender@example.test')->andReturnSelf();
        $message->shouldReceive('subject')->once()->with('Website support request')->andReturnSelf();

        $mailer = Mockery::mock();
        $mailer->shouldReceive('raw')->once()->withArgs(function ($body, $callback) use ($message) {
            $callback($message);

            return $body === "Email: sender@example.test\nPhone: +628123456789\n\nPump repair request";
        });

        Mail::shouldReceive('mailer')->once()->with('smtp')->andReturn($mailer);

        $response = $this->post(route('support.send'), [
            'email' => 'sender@example.test',
            'phone' => '+628123456789',
            'message' => 'Pump repair request',
        ]);

        $response->assertRedirect(route('home').'#support');
        $response->assertSessionHas('status', 'Your message has been received.');
        $this->assertDatabaseHas('support_messages', [
            'email' => 'sender@example.test',
            'phone' => '+628123456789',
            'message' => 'Pump repair request',
        ]);
    }

    public function test_support_request_is_saved_when_support_email_is_missing(): void
    {
        config(['support.email' => null]);

        Mail::shouldReceive('mailer')->never();

        $response = $this->post(route('support.send'), [
            'email' => 'sender@example.test',
            'phone' => '+628123456789',
            'message' => 'Pump repair request',
        ]);

        $response->assertSessionHas('status', 'Your message has been saved, but email delivery failed.');
        $this->assertDatabaseHas('support_messages', [
            'email' => 'sender@example.test',
            'phone' => '+628123456789',
        ]);
    }

    public function test_support_request_is_saved_when_smtp_fails(): void
    {
        config(['support.email' => 'support@example.test']);

        Mail::shouldReceive('mailer')
            ->once()
            ->with('smtp')
            ->andThrow(new RuntimeException('SMTP unavailable'));

        $response = $this->post(route('support.send'), [
            'email' => 'sender@example.test',
            'phone' => '+628123456789',
            'message' => 'Pump repair request',
        ]);

        $response->assertSessionHas('status', 'Your message has been saved, but email delivery failed.');
        $this->assertDatabaseHas('support_messages', [
            'email' => 'sender@example.test',
            'phone' => '+628123456789',
        ]);
    }
}
