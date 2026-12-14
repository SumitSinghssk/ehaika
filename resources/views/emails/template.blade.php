@extends('emails.layout')

@php
    $accent = $design['accent'] ?: '#1e40af';
@endphp

@section('title', $heading ?: $subject)

@section('preheader', \Illuminate\Support\Str::limit(trim(($heading ? $heading . '. ' : '') . ($bodyText ?? '')), 120))

@section('content')
    @if ($heading)
        <h1 style="margin: 0 0 16px; font-size: 22px; line-height: 1.3; font-weight: 650; letter-spacing: -0.01em; color: #0f172a">{{ $heading }}</h1>
    @endif

    <div style="font-size: 15px; line-height: 1.65; color: #334155">{!! $body !!}</div>

    @if (! empty($quote))
        <p style="margin: 22px 0 8px; font-size: 13px; font-weight: 600; color: #475569">{{ $quote['label'] }}</p>
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin: 0 0 24px">
            <tr>
                <td
                    style="
                        padding: 14px 18px;
                        border-left: 3px solid #cbd5e1;
                        background: #f8fafc;
                        border-radius: 0 6px 6px 0;
                        font-size: 14px;
                        line-height: 1.65;
                        color: #1e293b;
                    "
                >
                    {!! nl2br(e($quote['text'])) !!}
                </td>
            </tr>
        </table>
    @endif

    @if ($button && $url)
        <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin: 26px 0 18px">
            <tr>
                <td bgcolor="{{ $accent }}" style="border-radius: 6px; background: {{ $accent }}">
                    <a
                        href="{{ $url }}"
                        style="display: inline-block; padding: 13px 26px; font-size: 15px; font-weight: 600; line-height: 1.2; color: #ffffff; text-decoration: none; border-radius: 6px"
                    >
                        {{ $button }}
                    </a>
                </td>
            </tr>
        </table>
        <p style="margin: 0 0 24px; font-size: 12.5px; line-height: 1.6; color: #64748b">
            Button not working? Paste this link into your browser:
            <br />
            <a href="{{ $url }}" style="color: {{ $accent }}; word-break: break-all">{{ $url }}</a>
        </p>
    @endif

    @if ($details)
        <table
            role="presentation"
            width="100%"
            cellpadding="0"
            cellspacing="0"
            border="0"
            style="margin: 24px 0 0; font-size: 14px; border-top: 1px solid #e5e7eb"
        >
            @foreach ($details as $label => $value)
                <tr>
                    <td style="padding: 11px 0; color: #64748b; border-bottom: 1px solid #e5e7eb">{{ $label }}</td>
                    <td style="padding: 11px 0 11px 16px; color: #0f172a; font-weight: 500; text-align: right; border-bottom: 1px solid #e5e7eb">{{ $value }}</td>
                </tr>
            @endforeach
        </table>
    @endif

    @if ($noteText !== '')
        <div
            style="margin: 24px 0 0; font-size: 13px; line-height: 1.6; color: {{ $warn ? '#991b1b' : '#64748b' }}{{ $warn ? '; background: #fef2f2; border-radius: 6px; padding: 12px 14px' : '' }}"
        >
            {!! $note !!}
        </div>
    @endif
@endsection
