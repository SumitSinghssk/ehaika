@extends('emails.layout')

@section('title', $appName)

@section('preheader', \Illuminate\Support\Str::limit(trim($body), 120))

@section('content')
    <div style="font-size: 15px; line-height: 1.7; color: #1e293b">{!! nl2br(e($body)) !!}</div>

    @if ($original)
        <div style="margin-top: 30px; padding: 14px 18px; border-left: 3px solid #cbd5e1; background: #f8fafc; border-radius: 0 6px 6px 0">
            <p style="margin: 0 0 6px; font-size: 13px; font-weight: 600; color: #475569">Your message{{ $receivedAt ? ' on ' . $receivedAt : '' }}</p>
            <div style="font-size: 13px; line-height: 1.6; color: #475569">{!! nl2br(e($original)) !!}</div>
        </div>
    @endif
@endsection

@if (filled($footer))
    @section('footer', $footer)
@endif
