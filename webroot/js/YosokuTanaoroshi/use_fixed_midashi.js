window.onload = function()
{
    FixedMidashi.create();
    changeRole1();
    changeRole2();
};

function changeRole1(){
	var objPost = new Object();
	
	objPost.center_id = $('#center_id').val();
	objPost.date = $('#date1').val();
	objPost.group_id = $('#group_id1').val();
	objPost.product_code = $('#product_code1').val();
	objPost.store_cd_start = $('#store_cd_start1').val();
	objPost.store_cd_end = $('#store_cd_end1').val();
	
	// AjaxによるPOST送信
	$.ajax({
		type: 'POST',
		async: true,
		cache: false,
		dataType: 'text',
		url: './ajaxLoad/',
		data: {'objPost':objPost}
	})
	.done(function(data){
		var objResult = data;	// PHPからJSON形式で受け取る
		$('#data_table1').html(data);
		FixedMidashi.create();
	})
	.fail(function(XMLHttpRequest, textStatus, errorThrown) {
		alert("Ajax Error\n\n StatusCode : "+XMLHttpRequest.status+"\n ReadyState : "+XMLHttpRequest.readyState+"\n Status : "+textStatus+"\n Message : "+errorThrown);
	});
}

function changeRole2(btnNum){
	var objPost = new Object();
	
	objPost.center_id = $('#center_id').val();
	objPost.date = $('#date2').val();
	objPost.shukka = $('#shukka2').val();
	objPost.group_id = $('#group_id2').val();
	objPost.product_code = $('#product_code2').val();
	
	// AjaxによるPOST送信
	$.ajax({
		type: 'POST',
		async: true,
		cache: false,
		dataType: 'text',
		url: './ajaxLoad2/',
		data: {'objPost':objPost}
	})
	.done(function(data){
		var objResult = data;	// PHPからJSON形式で受け取る
		$('#data_table2').html(data);
		FixedMidashi.create();
	})
	.fail(function(XMLHttpRequest, textStatus, errorThrown) {
		alert("Ajax Error\n\n StatusCode : "+XMLHttpRequest.status+"\n ReadyState : "+XMLHttpRequest.readyState+"\n Status : "+textStatus+"\n Message : "+errorThrown);
	});
}
function printData1(){
	
	var date = $('#date2').val();
	var shukka = $('#shukka2').val();
	var product_code = $('#product_code2').val();
	
	$('#date').val(date);
	$('#shukka').val(shukka);
	$('#product_code').val(product_code);
	
	
	// ファイルアップロード
	var form = $("#fileForm");
	form.attr('action', '../PdfUpload/');

	// ターゲットウィンドウを設定する
	// form.attr('target', 'formResponse');
	
	var left_position = Number((window.screen.width-600)/2);
	var top_position = Number((window.screen.height-500)/2);
	var ret = window.open("about:blank","WindowName","width=600,height=500,left="+left_position+",top="+top_position+",resizable=yes,scrollbars=yes");
	
	form.attr('target', 'WindowName');
	form.submit();
}