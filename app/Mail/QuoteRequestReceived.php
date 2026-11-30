<?php

namespace App\Mail;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

/**
 * A quote request from the contact page, sent to the sales inbox. Reply-To is
 * the buyer, so sales can answer straight from the email.
 */
class QuoteRequestReceived extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array{name: string, company: ?string, email: string, phone: ?string, service_interest: ?string, message: ?string, items: ?array}  $request
     */
    public function __construct(public array $request)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->request['email'], $this->request['name'])],
            subject: 'Quote request from '.$this->buyer(),
        );
    }

    public function content(): Content
    {
        $r = $this->request;
        $catalogue = Product::all()->keyBy('sku');
        $items = collect($r['items'] ?? [])->map(function (array $item) use ($catalogue) {
            $product = $catalogue->get($item['sku']);

            return $item + ['url' => $product ? route('products.show', $product) : null];
        });

        $phoneDigits = preg_replace('/\D+/', '', (string) $r['phone']);
        // wa.me needs a full international number, so only offer it when the buyer gave one.
        $international = Str::startsWith(trim((string) $r['phone']), ['+', '00']);

        return new Content(
            html: 'mail.quote-request',
            text: 'mail.quote-request-text',
            with: [
                'buyer' => $this->buyer(),
                'firstName' => Str::of($r['name'])->trim()->explode(' ')->first(),
                'items' => $items,
                'totalQty' => $items->sum('qty'),
                'replyUrl' => 'mailto:'.$r['email'].'?subject='.rawurlencode('Re: Quote request from '.$this->buyer()),
                'telUrl' => $phoneDigits ? 'tel:'.($international ? '+'.ltrim($phoneDigits, '0') : $phoneDigits) : null,
                'whatsappUrl' => $phoneDigits && $international ? 'https://wa.me/'.ltrim($phoneDigits, '0') : null,
                'receivedAt' => now('Africa/Lubumbashi'),
                'site' => preg_replace('#^https?://#', '', rtrim(config('app.url'), '/')),
            ],
        );
    }

    private function buyer(): string
    {
        return $this->request['company'] ?: $this->request['name'];
    }
}
