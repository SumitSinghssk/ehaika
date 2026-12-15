{{-- Comparison table. $srLabels adds "Yes:/No:" screen-reader prefixes (home variant). --}}
@php
    use App\Support\Sections;

    $srLabels ??= false;
@endphp

@if ($d['show_compare'] && $d['compare_columns'] && $d['compare_rows'])
    <div class="cmp card will-rise mt-4 overflow-x-auto">
        <table class="w-full min-w-[860px] border-collapse text-left text-[0.9375rem]">
            <caption class="sr-only">{{ \App\Helpers\Settings::appName() }} compared with vendor tools, evaluation frameworks and observability tools</caption>
            <thead>
                <tr>
                    @foreach ($d['compare_columns'] as $col)
                        <th
                            scope="col"
                            @class(['px-6 py-5 font-semibold', 'bg-accent text-white' => $loop->last, 'bg-white sm:sticky sm:left-0 sm:z-10' => $loop->first, 'text-soft' => ! $loop->first && ! $loop->last])
                        >
                            {{ $col }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($d['compare_rows'] as $row)
                    <tr {!! \App\Support\Sections::card('compare_rows', $loop->index) !!} class="cmp-row border-line border-t">
                        <th scope="row" class="bg-white px-6 py-4 font-semibold sm:sticky sm:left-0 sm:z-10">{{ $row['name'] }}</th>
                        @foreach ($row['cells'] as $raw)
                            @php([$mark, $text] = Sections::cell($raw))
                            <td @class(['px-6 py-4 align-top', 'bg-accent-tint text-accent-ink font-semibold' => $loop->last, 'text-soft' => ! $loop->last])>
                                <span class="flex items-start gap-2">
                                    <span @class(['mt-[3px]', 'text-accent' => $mark === 'yes', 'text-fade' => $mark !== 'yes'])>
                                        {!! Sections::MARKS[$mark][0] !!}
                                    </span>
                                    @if ($srLabels)
                                        <span>
                                            <span class="sr-only">{{ Sections::MARKS[$mark][1] }}:</span>
                                            {{ $text }}
                                        </span>
                                    @else
                                        {{ $text }}
                                    @endif
                                </span>
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
