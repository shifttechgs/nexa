@php
    // Email clients ignore stylesheets and most layout CSS, so everything is tables and inline styles.
    $font = "'Switzer', -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif";
    $display = "'Satoshi', 'Switzer', -apple-system, BlinkMacSystemFont, 'Segoe UI', Helvetica, Arial, sans-serif";
    $ink = '#0B2340';
    $muted = '#5B6B7F';
    $faint = '#8A96A6';
    $line = '#E3E7EC';
    $green = '#1E7A3C';
    $r = $request;

    $details = array_filter([
        'Name' => e($r['name']),
        'Company' => $r['company'] ? e($r['company']) : null,
        'Email' => '<a href="mailto:'.e($r['email']).'" style="color:'.$ink.';text-decoration:underline;text-decoration-color:#B8C1CC;">'.e($r['email']).'</a>',
        'Phone' => $r['phone'] ? ($telUrl ? '<a href="'.e($telUrl).'" style="color:'.$ink.';text-decoration:none;">'.e($r['phone']).'</a>' : e($r['phone'])) : null,
        'Interested in' => $r['service_interest'] ? e($r['service_interest']) : null,
    ]);

    $preheader = collect([
        $r['company'] ? $r['name'].', '.$r['company'] : $r['name'],
        $items->isNotEmpty() ? $items->count().' '.\Illuminate\Support\Str::plural('product', $items->count()) : null,
        $r['service_interest'],
    ])->filter()->implode(' · ');
@endphp
<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="color-scheme" content="light only">
    <meta name="supported-color-schemes" content="light only">
    <title>Quote request from {{ $buyer }}</title>
    <!--[if mso]><noscript><xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml></noscript><![endif]-->
    <style>
        body { margin: 0; padding: 0; -webkit-text-size-adjust: 100%; }
        a[x-apple-data-detectors] { color: inherit !important; text-decoration: none !important; }
        @media (max-width: 620px) {
            .outer { padding: 0 !important; }
            .card { width: 100% !important; max-width: 100% !important; }
            .px { padding-left: 24px !important; padding-right: 24px !important; }
            .h1 { font-size: 26px !important; line-height: 32px !important; }
            .dt, .dd { display: block !important; width: 100% !important; }
            .dt { padding-bottom: 2px !important; border-bottom: 0 !important; }
            .dd { padding-top: 0 !important; }
            .hide-sm { display: none !important; }
            .btn a { padding-left: 16px !important; padding-right: 16px !important; }
        }
    </style>
</head>
<body style="margin:0;padding:0;background:#F1F1F1;">
    <div style="display:none;max-height:0;overflow:hidden;mso-hide:all;font-size:1px;line-height:1px;color:#F1F1F1;">{{ $preheader }}&#8199;&#65279;&#847;&#8199;&#65279;&#847;&#8199;&#65279;&#847;&#8199;&#65279;&#847;&#8199;&#65279;&#847;</div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#F1F1F1;">
        <tr>
            <td class="outer" align="center" style="padding:32px 12px 40px;">
                <!--[if mso]><table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0"><tr><td><![endif]-->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" class="card" style="max-width:600px;background:#FFFFFF;border-top:4px solid {{ $ink }};">

                    {{-- Header --}}
                    <tr>
                        <td class="px" style="padding:28px 40px 24px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td valign="middle">
                                        <img src="{{ asset('images/nexa-logo-email.png') }}" width="120" height="62" alt="Nexa Mining and Engineering Services" style="display:block;border:0;width:120px;height:auto;">
                                    </td>
                                    <td valign="middle" align="right" style="font-family:{{ $font }};font-size:12px;line-height:18px;color:{{ $faint }};">
                                        {{ $receivedAt->format('j M Y') }}<br>{{ $receivedAt->format('H:i') }} CAT
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Headline --}}
                    <tr>
                        <td class="px" style="padding:12px 40px 0;border-top:1px solid {{ $line }};">
                            <p style="margin:20px 0 6px;font-family:{{ $font }};font-size:14px;line-height:20px;color:{{ $green }};font-weight:500;">New quote request</p>
                            <h1 class="h1" style="margin:0;font-family:{{ $display }};font-size:30px;line-height:36px;font-weight:700;letter-spacing:-0.5px;color:{{ $ink }};">{{ $buyer }}</h1>
                            @if ($r['company'])
                                <p style="margin:6px 0 0;font-family:{{ $font }};font-size:15px;line-height:22px;color:{{ $muted }};">{{ $r['name'] }}</p>
                            @endif
                        </td>
                    </tr>

                    {{-- Actions --}}
                    <tr>
                        <td class="px" style="padding:24px 40px 32px;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td class="btn" style="background:{{ $ink }};">
                                        <a href="{{ $replyUrl }}" style="display:inline-block;padding:13px 22px;font-family:{{ $font }};font-size:14px;line-height:18px;font-weight:500;color:#FFFFFF;text-decoration:none;">Reply<span class="hide-sm"> to {{ $firstName }}</span></a>
                                    </td>
                                    @if ($telUrl)
                                        <td width="8" style="width:8px;">&nbsp;</td>
                                        <td class="btn" style="border:1px solid #C9D0D8;">
                                            <a href="{{ $telUrl }}" style="display:inline-block;padding:12px 18px;font-family:{{ $font }};font-size:14px;line-height:18px;font-weight:500;color:{{ $ink }};text-decoration:none;">Call</a>
                                        </td>
                                    @endif
                                    @if ($whatsappUrl)
                                        <td width="8" style="width:8px;">&nbsp;</td>
                                        <td class="btn" style="border:1px solid #C9D0D8;">
                                            <a href="{{ $whatsappUrl }}" style="display:inline-block;padding:12px 18px;font-family:{{ $font }};font-size:14px;line-height:18px;font-weight:500;color:{{ $ink }};text-decoration:none;">WhatsApp</a>
                                        </td>
                                    @endif
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Contact details --}}
                    <tr>
                        <td class="px" style="padding:0 40px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid {{ $line }};">
                                @foreach ($details as $label => $value)
                                    <tr>
                                        <td class="dt" width="130" valign="top" style="width:130px;padding:13px 16px 13px 0;border-bottom:1px solid {{ $line }};font-family:{{ $font }};font-size:13px;line-height:20px;color:{{ $faint }};">{{ $label }}</td>
                                        <td class="dd" valign="top" style="padding:13px 0;border-bottom:1px solid {{ $line }};font-family:{{ $font }};font-size:15px;line-height:20px;color:{{ $ink }};">{!! $value !!}</td>
                                    </tr>
                                @endforeach
                            </table>
                        </td>
                    </tr>

                    {{-- Quote list --}}
                    @if ($items->isNotEmpty())
                        <tr>
                            <td class="px" style="padding:36px 40px 0;">
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                    <tr>
                                        <td style="padding-bottom:12px;font-family:{{ $display }};font-size:18px;line-height:24px;font-weight:700;color:{{ $ink }};">Quote list</td>
                                        <td align="right" style="padding-bottom:12px;font-family:{{ $font }};font-size:13px;line-height:24px;color:{{ $faint }};">{{ $items->count() }} {{ \Illuminate\Support\Str::plural('product', $items->count()) }}</td>
                                    </tr>
                                </table>
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid {{ $line }};">
                                    <tr>
                                        <td style="padding:10px 16px;background:#F8F8F8;border-bottom:1px solid {{ $line }};font-family:{{ $font }};font-size:12px;line-height:16px;color:{{ $faint }};">Product</td>
                                        <td align="right" style="padding:10px 16px;background:#F8F8F8;border-bottom:1px solid {{ $line }};font-family:{{ $font }};font-size:12px;line-height:16px;color:{{ $faint }};">Qty</td>
                                    </tr>
                                    @foreach ($items as $item)
                                        <tr>
                                            <td valign="top" style="padding:14px 16px;border-bottom:1px solid {{ $line }};font-family:{{ $font }};">
                                                @if ($item['url'])
                                                    <a href="{{ $item['url'] }}" style="font-size:15px;line-height:20px;color:{{ $ink }};text-decoration:none;font-weight:500;">{{ $item['name'] }}</a>
                                                @else
                                                    <span style="font-size:15px;line-height:20px;color:{{ $ink }};font-weight:500;">{{ $item['name'] }}</span>
                                                @endif
                                                <div style="margin-top:2px;font-family:'Geist Mono',SFMono-Regular,Menlo,Consolas,monospace;font-size:12px;line-height:16px;color:{{ $faint }};">{{ $item['sku'] }}</div>
                                            </td>
                                            <td valign="top" align="right" style="padding:14px 16px;border-bottom:1px solid {{ $line }};font-family:{{ $display }};font-size:17px;line-height:20px;font-weight:700;color:{{ $ink }};white-space:nowrap;">{{ number_format($item['qty']) }}</td>
                                        </tr>
                                    @endforeach
                                </table>
                            </td>
                        </tr>
                    @endif

                    {{-- Message --}}
                    @if ($r['message'])
                        <tr>
                            <td class="px" style="padding:36px 40px 0;">
                                <p style="margin:0 0 12px;font-family:{{ $display }};font-size:18px;line-height:24px;font-weight:700;color:{{ $ink }};">Message</p>
                                <p style="margin:0;font-family:{{ $font }};font-size:15px;line-height:24px;color:#22364F;">{!! nl2br(e($r['message'])) !!}</p>
                            </td>
                        </tr>
                    @endif

                    {{-- Footer --}}
                    <tr>
                        <td class="px" style="padding:40px 40px 32px;">
                            <p style="margin:0;padding-top:20px;border-top:1px solid {{ $line }};font-family:{{ $font }};font-size:12px;line-height:18px;color:{{ $faint }};">
                                Sent from the quote form on <a href="{{ config('app.url') }}" style="color:{{ $faint }};text-decoration:underline;">{{ $site }}</a>. Replying to this email goes straight to {{ $r['email'] }}.
                            </p>
                        </td>
                    </tr>
                </table>
                <!--[if mso]></td></tr></table><![endif]-->
            </td>
        </tr>
    </table>
</body>
</html>
