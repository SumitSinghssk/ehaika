{{--
    Shared layout for every email the site sends.

    Reads like a signed record: a letterhead (logo left, date right, hairline
    rule), a quiet white sheet, and a footer that says who sent it and why.
    Table-based with inline styles so it holds up in Gmail, Outlook and Apple Mail.
--}}
@php
    use App\Support\SiteContact;

    $emailDesign = $design ?? \App\Support\EmailTemplates::design();
    $accent = $emailDesign['accent'] ?: '#1e40af';
    $emailLogo = $logo ?? ($emailDesign['show_logo'] ? \App\Helpers\Settings::logoLight() : null);
    $emailLogo ??= $emailDesign['show_logo'] ? asset('images/site/ethaika-logo-dark.png') : null;
    $siteUrl = url('/');
    $siteHost = preg_replace('~^https?://(www\.)?~', '', rtrim($siteUrl, '/'));
    $address = rescue(fn () => SiteContact::addresses()->first()['text'] ?? null, null, report: false);
    $contactEmail = rescue(fn () => SiteContact::emails()->first(), null, report: false);
    $sentOn = rescue(fn () => local_date(now()), now()->format('j F Y'), report: false);
    $preheader = trim(strip_tags($__env->yieldContent('preheader')));

    $font = "-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif";
@endphp

<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="x-apple-disable-message-reformatting" />
        <meta name="color-scheme" content="light" />
        <meta name="supported-color-schemes" content="light" />
        <title>@yield('title')</title>
        <style>
            @media (max-width: 620px) {
                .sheet-pad { padding: 28px 22px !important; }
                .outer-pad { padding: 20px 10px !important; }
                .head-date { display: none !important; }
            }
            a { color: {{ $accent }}; }
        </style>
    </head>
    <body style="margin: 0; padding: 0; background: #f3f4f6; -webkit-text-size-adjust: 100%">
        {{-- Inbox preview line --}}
        @if ($preheader !== '')
            <div style="display: none; max-height: 0; overflow: hidden; mso-hide: all; font-size: 1px; line-height: 1px; color: #f3f4f6">
                {{ $preheader }}&#8204;&nbsp;&#8204;&nbsp;&#8204;&nbsp;&#8204;&nbsp;&#8204;&nbsp;&#8204;&nbsp;&#8204;&nbsp;&#8204;&nbsp;
            </div>
        @endif

        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f3f4f6" style="background: #f3f4f6">
            <tr>
                <td align="center" class="outer-pad" style="padding: 40px 16px">
                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width: 600px">
                        {{-- Letterhead --}}
                        <tr>
                            <td style="padding: 0 4px 18px">
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                    <tr>
                                        <td valign="middle" style="font-family: {{ $font }}">
                                            @if ($emailLogo)
                                                <a href="{{ $siteUrl }}" style="text-decoration: none">
                                                    <img src="{{ $emailLogo }}" alt="{{ $appName }}" height="46" style="display: block; height: 46px; width: auto; max-width: 180px; border: 0" />
                                                </a>
                                            @else
                                                <a href="{{ $siteUrl }}" style="font-size: 19px; font-weight: 700; letter-spacing: -0.02em; color: #0f172a; text-decoration: none">{{ $appName }}</a>
                                            @endif
                                        </td>
                                        <td valign="middle" align="right" class="head-date" style="font-family: {{ $font }}; font-size: 13px; color: #64748b; white-space: nowrap">
                                            {{ $sentOn }}
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td style="height: 2px; line-height: 2px; font-size: 0; background: {{ $accent }}" bgcolor="{{ $accent }}">&nbsp;</td>
                        </tr>

                        {{-- Sheet --}}
                        <tr>
                            <td
                                class="sheet-pad"
                                bgcolor="#ffffff"
                                style="background: #ffffff; padding: 40px 44px 36px; border: 1px solid #e5e7eb; border-top: 0; border-radius: 0 0 10px 10px; font-family: {{ $font }}; font-size: 15px; line-height: 1.65; color: #334155"
                            >
                                @yield('content')
                            </td>
                        </tr>

                        {{-- Footer --}}
                        <tr>
                            <td style="padding: 26px 4px 0; font-family: {{ $font }}; font-size: 12.5px; line-height: 1.6; color: #6b7280">
                                <p style="margin: 0 0 6px; font-weight: 600; color: #374151">{{ $appName }}</p>
                                @if ($address)
                                    <p style="margin: 0 0 6px">{!! nl2br(e($address)) !!}</p>
                                @endif
                                <p style="margin: 0 0 14px">
                                    <a href="{{ $siteUrl }}" style="color: #374151; text-decoration: underline">{{ $siteHost }}</a>
                                    @if ($contactEmail)
                                        &nbsp;&nbsp;|&nbsp;&nbsp;
                                        <a href="mailto:{{ $contactEmail }}" style="color: #374151; text-decoration: underline">{{ $contactEmail }}</a>
                                    @endif
                                </p>
                                <p style="margin: 0; color: #9ca3af">
                                    @hasSection('footer')
                                        @yield('footer')
                                    @else
                                        {{ $emailDesign['footer'] }}
                                    @endif
                                </p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </body>
</html>
