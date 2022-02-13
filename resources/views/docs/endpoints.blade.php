@foreach ($endpoints as $group => $group_endpoints)
    <h1 id='{{ $group }}'>{{ $group }}</h1>
    @foreach ($group_endpoints as $endpoint)

        @if( !isset($endpoint['security']) || count(array_intersect(current(current($endpoint['security'])), $scopes)) > 0 )

            {{-- Init array for the try it form --}}
            @php $try_it_form = []; @endphp

            <h2 id='{{ $endpoint['operationId'] }}'>{{ $endpoint['summary'] }}</h2>

            @if (isset($endpoint['requestBody']['content']) && isset(current($endpoint['requestBody']['content'])['examples']))
                <blockquote>
                    <p>
                        Request example: <br>
                        {{ strtoupper($endpoint['method']) }} {{ $url . $endpoint['path'] }}
                    </p>
                </blockquote>
                @foreach (current($endpoint['requestBody']['content'])['examples'] as $example_name => $example_data)
                    <pre>
                        <code class="highlight curl">
                            @if (isset($example_data['value']))
                            @include('docs/code_examples/laravel_example', [
                                'url' => $url . $endpoint['path'], 'method' => $endpoint['method'], 'data' => $example_data['value']
                            ])
                            @endif
                        </code>
                    </pre>
                @endforeach
            @endif

            <blockquote>
                <p>
                    Success response: <br>
                    Code: 200 - {{ $endpoint['responses']['200']['description'] }}
                </p>
            </blockquote>
            <pre>
                <code class="highlight curl">
                @if (isset(current(current($endpoint['responses']['200']['content'])['examples'])['value']))
                    {{ json_encode(current(current($endpoint['responses']['200']['content'])['examples'])['value'], JSON_PRETTY_PRINT) }}
                @endif
                </code>
            </pre>

            @if (isset($endpoint['description']))
            <p>{{ $endpoint['description'] }}</p>
            @endif
            <p><code class="prettyprint">{{ strtoupper($endpoint['method']) }} {{ $url . $endpoint['path'] }}</code></p>

            <h3 id="{{ $endpoint['operationId'] }}-parameters">Query Parameters</h3>
            <table>
                <thead>
                <tr>
                    <td>Parameter</td>
                    <td>Required</td>
                    <td>Description</td>
                </tr>
                </thead>
                <tbody>
                @if (isset($endpoint['parameters']))
                    @foreach ($endpoint['parameters'] as $i => $param)

                        <tr>
                            <td>{{ $param['name'] }}</td>
                            <td>
                                @if (isset($param['required']))
                                    Yes
                                @else
                                    No
                                @endif
                            </td>
                            <td>{{ $param['description'] ?? '' }}</td>
                        </tr>
                    @endforeach
                @endif
                @if (isset($endpoint['requestBody']))
                @foreach (current($endpoint['requestBody']['content'])['schema']['properties'] as $property_name => $property)

                    {{-- Set property to form array --}}
                    @php $try_it_form[$property_name] = ['text']; @endphp

                    <tr>
                        <td>{{ $property_name }}</td>
                        <td>
                        @if (isset(current($endpoint['requestBody']['content'])['schema']['required']) && in_array($property_name, current($endpoint['requestBody']['content'])['schema']['required']))
                            yes
                        @else
                            No
                        @endif
                        </td>
                        <td>{{ $property['description'] ?? '' }}
                            @if (isset($property['enum']))
                                Options:
                                <ul>
                                    @foreach ($property['enum'] as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </td>
                    </tr>
                    @if (isset($property['items']) && count($property['items']) > 0)

                        {{-- Remove parent item for the form, i the form has the children --}}
                        @php unset($try_it_form[$property_name]); @endphp

                        @foreach ($property['items']['properties'] as $item_property_name => $item_property)

                            {{-- Set sub property to form array --}}
                            @php $try_it_form[$property_name . '[0][' . $item_property_name . ']'] = ['text']; @endphp

                            <tr>
                                <td>{{ $property_name . '[0][' . $item_property_name . ']' }}</td>
                                <td>
                                    @if (isset($property['items']['required']) && in_array($item_property_name, $property['items']['required']))
                                        yes
                                    @else
                                        No
                                    @endif
                                </td>
                                <td>{{ $item_property['description'] ?? '' }}
                                    @if (isset($item_property['enum']))
                                        Options:
                                        <ul>
                                            @foreach ($item_property['enum'] as $item)
                                                <li>{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    @endif
                @endforeach
                @endif
                </tbody>
            </table>

            <h3 id="{{ $endpoint['operationId'] }}-error">Errors code</h3>
            <table>
                <thead>
                <tr>
                    <td width="25%">Code</td>
                    <td width="75%">Description</td>
                </tr>
                </thead>
                <tbody>
                @foreach ($endpoint['responses'] as $code => $response)

                    @if ($code != '200')
                        <tr>
                            <td>{{ $code }}</td>
                            <td>{{ $response['description'] }}</td>
                        </tr>
                    @endif

                @endforeach
                </tbody>
            </table>

            {{-- Adding access token to form if it is neccessary --}}
            @php
                if (isset($endpoint['security'])) {
                    $try_it_form = array_merge(['access_token' => ['text']], $try_it_form);
                }
            @endphp

            @include('docs/test_form', array(
                'action' => $url . $endpoint['path'],
                'method' => strtolower($endpoint['method']),
                'id' => $endpoint['operationId'] . '-form',
                'form' => $try_it_form,
            ))

        @endif

    @endforeach
    <div class="horizontal-line"></div>
@endforeach
