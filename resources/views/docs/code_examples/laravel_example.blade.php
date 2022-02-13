<p>
$response = Http::{{ $method }}('{{ $url }}', [
@foreach ($data as $example_field => $example_value)
    @if (is_array($example_value))
    '{{ $example_field }}' => [
    @foreach ($example_value as $example_value_key => $example_value_item)
        {{ $example_value_key }} => [
        @if (is_array($example_value_item))
            @foreach ($example_value_item as $item_key => $item_key_value)
                '{{ $item_key }}' => {{ json_encode($item_key_value) }},
            @endforeach
        @endif
        ],
    @endforeach
    ],
    @else
    '{{ $example_field }}' => {{ json_encode($example_value) }},
    @endif
@endforeach
]);
</p>
