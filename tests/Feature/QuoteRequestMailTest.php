<?php

namespace Tests\Feature;

use App\Mail\QuoteRequestReceived;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class QuoteRequestMailTest extends TestCase
{
    public function test_quote_request_is_emailed_to_sales_with_reply_to_the_buyer(): void
    {
        Mail::fake();
        config(['services.quotes.to' => 'sales@example.test', 'services.quotes.cc' => ['tester@example.test']]);

        $this->post('/quote-requests', [
            'name' => 'Test Buyer',
            'company' => 'Kolwezi Copper',
            'email' => 'buyer@example.com',
            'service_interest' => 'Fuel & Energy',
            'message' => 'Diesel for the north pit.',
            'items' => [
                ['sku' => 'EXP-001', 'name' => 'Surface Bulk Emulsion', 'qty' => 20],
            ],
        ])->assertSessionHasNoErrors()->assertSessionHas('status', 'quote-request-sent');

        Mail::assertSent(QuoteRequestReceived::class, function (QuoteRequestReceived $mail) {
            $mail->assertHasReplyTo('buyer@example.com', 'Test Buyer');
            $mail->assertHasSubject('Quote request from Kolwezi Copper');
            $mail->assertSeeInHtml('Diesel for the north pit.');
            $mail->assertSeeInHtml('Surface Bulk Emulsion');
            $mail->assertSeeInHtml('EXP-001');

            return $mail->hasTo('sales@example.test') && $mail->hasCc('tester@example.test');
        });
    }

    public function test_honeypot_submissions_are_dropped_silently(): void
    {
        Mail::fake();

        $this->post('/quote-requests', [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'message' => 'Buy now',
            'website' => 'http://spam.example',
        ])->assertSessionHas('status', 'quote-request-sent');

        Mail::assertNothingSent();
    }

    public function test_a_mail_failure_is_reported_and_keeps_the_buyers_input(): void
    {
        Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP down'));

        $this->post('/quote-requests', [
            'name' => 'Test Buyer',
            'email' => 'buyer@example.com',
            'message' => 'Diesel for the north pit.',
        ])
            ->assertSessionHas('status', 'quote-request-failed')
            ->assertSessionHasInput('message', 'Diesel for the north pit.');
    }

    public function test_hidden_copies_go_to_the_bcc_list_only(): void
    {
        Mail::fake();
        config(['services.quotes.to' => 'sales@example.test', 'services.quotes.cc' => [], 'services.quotes.bcc' => ['watcher@example.test']]);

        $this->post('/quote-requests', ['name' => 'Test Buyer', 'email' => 'buyer@example.com', 'message' => 'Lime, 20 t.'])
            ->assertSessionHasNoErrors();

        Mail::assertSent(QuoteRequestReceived::class, fn (QuoteRequestReceived $mail) => $mail->hasBcc('watcher@example.test') && ! $mail->hasCc('watcher@example.test'));
    }

    public function test_each_outcome_shows_a_notification_after_the_redirect(): void
    {
        Mail::fake();

        $this->followingRedirects()
            ->post('/quote-requests', ['name' => 'Test Buyer', 'email' => 'buyer@example.com', 'message' => 'Lime, 20 t.'])
            ->assertSee('Request sent')
            ->assertSee('role="status"', false);

        $this->followingRedirects()
            ->post('/quote-requests', ['name' => '', 'email' => 'not-an-email', 'message' => ''])
            ->assertSee('A few details need fixing')
            ->assertSee('role="alert"', false);

        Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP down'));
        $this->followingRedirects()
            ->post('/quote-requests', ['name' => 'Test Buyer', 'email' => 'buyer@example.com', 'message' => 'Lime, 20 t.'])
            ->assertSee("Your request didn&#039;t send", false)
            ->assertSee('Lime, 20 t.');
    }

    public function test_send_button_shows_a_loader_while_sending(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('x-bind:disabled="sending"', false)
            ->assertSee("sending ? 'Sending…' : 'Send Request'", false)
            ->assertDontSee('A few details need fixing');
    }
}
