New quote request: {{ $buyer }}

Name: {{ $request['name'] }}
@if ($request['company'])
Company: {{ $request['company'] }}
@endif
Email: {{ $request['email'] }}
@if ($request['phone'])
Phone: {{ $request['phone'] }}
@endif
@if ($request['service_interest'])
Interested in: {{ $request['service_interest'] }}
@endif
@if ($items->isNotEmpty())

Quote list ({{ $items->count() }} {{ \Illuminate\Support\Str::plural('product', $items->count()) }})
@foreach ($items as $item)
- {{ $item['qty'] }} x {{ $item['name'] }} ({{ $item['sku'] }})
@endforeach
@endif
@if ($request['message'])

Message
{{ $request['message'] }}
@endif

Received {{ $receivedAt->format('j M Y, H:i') }} CAT from the quote form on {{ $site }}.
Reply to this email to answer {{ $request['name'] }} directly.
