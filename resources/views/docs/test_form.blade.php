<h3 id="{{ $id }}-try" class="try-btn collapsed">
    Try It Now
    {{ HTML::image('https://dummyimage.com/16x16/cccccc/000000.png&text=^', null, array()) }}
</h3>

<aside id="{{ $id }}-container" class="test-form-wrap collapsed">
    @if (isset($multipart) && $multipart)
    {{ Form::open(array('url' => $action, 'method' => $method, 'id' => $id, 'class' => 'test-form', 'enctype' => 'multipart/form-data')) }}
    @else
    {{ Form::open(array('url' => $action, 'method' => $method, 'id' => $id, 'class' => 'test-form')) }}
    @endif
        @if (isset($add_url_parameters))
            @foreach ($add_url_parameters as $param)
            <div class="form-line">
				<label class="label">|{{ $param }}|</label>
				<input type="text" value="" data-parameter="|{{ $param }}|" class="form-input additional" required/>
			</div>
            @endforeach
            <input type="hidden" value="1" class="additional-parameters"/>
        @endif
        @foreach ($form as $name => $field)
        	@php
        	$attributes = isset($field[1]) ? $field[1] : array();
        	$attributes['class'] = isset($attributes['class']) ? $attributes['class'].' form-input' : 'form-input';
        	$attributes['value'] = isset($attributes['value']) ? $attributes['value'] : null;
            $field = $field[0]
        	@endphp
        	<div class="form-line">
        		<label class="label">{{ $name }}:</label>
        		{{ Form::$field($name, $attributes['value'], $attributes) }}
        	</div>
        @endforeach
        <div class="form-line form-buttons">
            <input type="submit" name="submit" value="Submit">
            <input type="reset" name="clear" value="Clear">
        </div>
        <div class="loader">{{ HTML::image('https://dummyimage.com/24x24/cccccc/000000.png&text=...', null, array()) }}</div>
    {{ Form::close() }}
    <h4>Response</h4>
    <p>
        Status:&nbsp;<code id="{{ $id }}-response-status"></code>
    </p>
    <p>
        Body:<br/>
        <pre id="{{ $id }}-response-body" class="response-code"></pre>
    </p>
</aside>
