$(function(){
	$('.try-btn').bind('click', function () {
		var id = $(this).attr('id').replace('-try', '');

		if ($(this).hasClass('collapsed')) {
			$(this).removeClass('collapsed');
			$('#' + id + '-container').removeClass('collapsed');
		} else {
			$(this).addClass('collapsed');
			$('#' + id + '-container').addClass('collapsed');
		}
	});

	$(document).scroll(function () {
		$('.focus-sub').removeClass('focus-sub');
		if ($('.tocify-header .tocify-subheader .tocify-item.tocify-focus').closest('.tocify-header').length) {
			$('.tocify-header .tocify-subheader .tocify-item.tocify-focus')
				.closest('.tocify-header')
				.find('.tocify-item').first()
				.addClass('focus-sub');
		}
	});

	$('.content pre').each(function () {
		var tmp = $.trim($(this).html());
		$(this).html(tmp);
	});

	$('code.highlight').each(function () {
		var tmp = $.trim($(this).html());
		$(this).html(tmp);
	});

	//function to submit any test form with right method and url
	$('form.test-form').submit(function(){
		var method = $(this).attr('method').toLowerCase();
		var action = $(this).attr('action');
		var id = $(this).attr('id');

		hideFields($(this));
		var data = $(this).serialize();
		unhideFields($(this));

		var headers = {};
		if ($(this).find("[name='access_token']").length > 0) {
			var token = $(this).find("[name='access_token']").val();
			headers = {Authorization: "Bearer "+token};
		}

		//now we can update only some fields
		if (method == 'patch') {
			data = data.replace(/[^&]+=\.?(?:&|$)/g, '');
		}
		//populate url parameters
		if ($(this).find('.additional-parameters').length > 0) {
			$(this).find('.additional').each(function(){
				var url_param = $(this).data('parameter');
				var url_param_value = $(this).val();
				action = action.replace(url_param, url_param_value);
			});
		}

		$('#'+id+' .loader').show();

		if ($(this).attr('enctype') == 'multipart/form-data') {
			hideFields($(this));
			var formData = new FormData(this);
			unhideFields($(this));
			formData.delete('access_token');
			action += '?access_token=' + token;
			$.ajax({
				url: action,  //Server script to process data
				type: method,
                headers: headers,
				xhr: function() {  // Custom XMLHttpRequest
					var myXhr = $.ajaxSettings.xhr();
					return myXhr;
				},
				//Ajax events
				complete: function(xhr, status) {
					var status_text = xhr.status + ': ' + xhr.statusText;
					var body = xhr.responseText;
					$('#'+id+'-response-status').html(status_text);
					$('#'+id+'-response-status').attr('class', '');
					$('#'+id+'-response-status').addClass(status);
					$('#'+id+'-response-body').html(JSON.stringify(JSON.parse(body),undefined,2));
					$('#'+id+' .loader').hide();
				},
				// Form data
				data: formData,
				//Options to tell jQuery not to process data or worry about content-type.
				cache: false,
				contentType: false,
				processData: false
			});
		} else {
			$.ajax({
				type : method,
				data: data,
				url : action,
                headers: headers,
				complete : function(xhr, status) {
					var status_text = xhr.status + ': ' + xhr.statusText;
					var body = xhr.responseText;
					$('#'+id+'-response-status').html(status_text);
					$('#'+id+'-response-status').attr('class', '');
					$('#'+id+'-response-status').addClass(status);
					$('#'+id+'-response-body').html(JSON.stringify(JSON.parse(body),undefined,2));
					$('#'+id+' .loader').hide();
				}
			});
		}

		return false;
	});

	function hideFields(form) {
		form.find('input').each(function (){
			if (!$(this).val()) {
				$(this).attr('disabled', true);
			}
		});
	}

	function unhideFields(form) {
		form.find('input').each(function (){
			if (!$(this).val()) {
				$(this).attr('disabled', false);
			}
		});
	}
});
