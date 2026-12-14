@php
    use App\Support\SiteContact;

    $emails = in_array('email', $show, true) ? SiteContact::emails() : collect();
    $phones = in_array('phone', $show, true) ? SiteContact::phones() : collect();
    $addresses = in_array('address', $show, true) ? SiteContact::addresses() : collect();
    $socials = in_array('social', $show, true) ? SiteContact::socials() : collect();
    $map = in_array('map', $show, true) ? SiteContact::addresses()->firstWhere('map') : null;
    $icon = [
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2.5" /><path d="m3.5 7 8.5 6 8.5-6" />',
        'phone' => '<path d="M5 4.5h3.2l1.6 4-2 1.3a10.5 10.5 0 0 0 6.4 6.4l1.3-2 4 1.6V19a1.5 1.5 0 0 1-1.6 1.5A15.5 15.5 0 0 1 3.5 6.1 1.5 1.5 0 0 1 5 4.5Z" />',
        'pin' => '<path d="M12 21s-6.5-5.6-6.5-11a6.5 6.5 0 0 1 13 0c0 5.4-6.5 11-6.5 11Z" /><circle cx="12" cy="10" r="2.4" />',
    ];
    $items = collect()
        ->concat($emails->map(fn ($e) => ['icon' => 'mail', 'label' => 'Email', 'value' => $e, 'href' => 'mailto:' . $e, 'external' => false]))
        ->concat($phones->map(fn ($p) => ['icon' => 'phone', 'label' => 'Phone', 'value' => $p['label'], 'href' => $p['href'], 'external' => false]))
        ->concat($addresses->map(fn ($a) => ['icon' => 'pin', 'label' => $a['label'] ?: 'Address', 'value' => $a['text'], 'href' => $a['directions'], 'external' => true]));
@endphp

@if ($items->isNotEmpty() || $socials->isNotEmpty() || $map)
    <div class="ps-contactinfo-mount" data-show="{{ implode(',', $show) }}">
        <div @class(['ps-contact-layout', 'ps-contact-layout--map' => $map && ($items->isNotEmpty() || $socials->isNotEmpty())])>
        @if ($items->isNotEmpty() || $socials->isNotEmpty())
        <div class="ps-contact-details">
        @if ($items->isNotEmpty())
            <ul class="ps-contact-grid">
                @foreach ($items as $item)
                    <li>
                        <a href="{{ $item['href'] }}" target="{{ $item['external'] ? '_blank' : '_self' }}" class="ps-contact-item">
                            <span class="ps-contact-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round">
                                    {!! $icon[$item['icon']] !!}
                                </svg>
                            </span>
                            <span class="ps-contact-text">
                                <span class="ps-contact-label">{{ $item['label'] }}</span>
                                <span class="ps-contact-value">{!! nl2br(e($item['value'])) !!}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif

        @if ($socials->isNotEmpty())
            <x-website.social-icons :socials="$socials" class="ps-contact-social" />
        @endif
        </div>
        @endif

        @if ($map)
            <figure class="ps-contact-map">
                <iframe
                    src="{{ $map['map'] }}"
                    title="Map: {{ $map['label'] ?: $map['text'] }}"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                ></iframe>
            </figure>
        @endif
        </div>
    </div>
@else
    <div class="ps-contactinfo-mount ps-contactinfo-empty" data-show="{{ implode(',', $show) }}"></div>
@endif
