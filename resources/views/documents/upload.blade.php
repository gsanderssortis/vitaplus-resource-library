
@extends('layouts.layout')

@section('title')
	Document Upload
@stop

@section('footer')
    <div class="progress" style="display:none;">
	    <div class="progress-container">
		    <div class="progress-content-container">
			    <div class="progress-content">
				    <div class="upload-response"></div>
				    <div class="progress-status">
					    <p>Please wait while your file is being uploaded...</p>
						<div class="progress-bar" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width:0%">
							0%
						</div>
				    </div>
				    <div class="progress-done" style="display:none;">
					    <p>&nbsp;</p>
					    <p class="rtecenter"><a href="/document/upload" id="upload-link" class="btn btn-primary">Continue</a></p>
				    </div>
			    </div>
		    </div>
	    </div>
    </div>
	<script language="javascript" src="http://malsup.github.io/min/jquery.form.min.js"></script>
	<script language="javascript">
		var fileCount = 0;
		function addFile() {
			$("#fileContainer").append('<div id="file'+fileCount+'"></div>');
			$("#file"+fileCount).load('/document/upload/section',function() {
				$("#file"+fileCount).html(function() {
					var filesection = $("#file"+fileCount).html();
					filesection = '<h3><strong>File '+(++fileCount)+'</strong></h3>'+filesection.replace(/(\[\])/g,'['+fileCount+']');
					return filesection;
				});
				$("#file"+(fileCount-1)+" .datepicker").datepicker();
			});
		}
		function addFirstFile() {
			if(fileCount==0) {
				$("#fileContainer").show();
				$("#fileAdd").show();
				addFile();
			}
		}
		$(document).ready(function() { 
			var progressbar = $('.progress-bar');
			$("#submit").click(function(){
				var submit = true;
				for(var i=1;i<100;i++) {
					if($('input[name="document['+i+'][title]"]').length>0) {
						if($('select[name="document['+i+'][category]"]').val()=='') { submit=false; AlertDialog('File '+i+' category is required.', 'Required Field'); break; }
						if($('select[name="document['+i+'][subcategory]"]').val()=='') { submit=false; AlertDialog('File '+i+' subcategory is required.', 'Required Field'); break; }
						if($('input[name="document['+i+'][title]"]').val()=='') { submit=false; AlertDialog('File '+i+' title is required.', 'Required Field'); break; }
						if($('input[name="document['+i+'][author_date]"]').val()=='') { submit=false; AlertDialog('File '+i+' date authored is required.', 'Required Field'); break; }
						if($('input[name="document['+i+'][file]"]').val()=='') { submit=false; AlertDialog('File '+i+' file is required.', 'Required Field'); break; }
						if($('input[name="document['+i+'][author_email]"]').val()=='') { submit=false; AlertDialog('File '+i+' author e-mail is required.', 'Required Field'); break; }
						if($('input[name="document['+i+'][author_email_confirmation]"]').val()!=$('input[name="document['+i+'][author_email_confirmation]"]').val()) { submit=false; AlertDialog('File '+i+' author e-mail does not match is required.', 'Required Field'); break; }
					} else { break; }
				}
				if(submit) {
					$(".form-horizontal").ajaxForm({
						target: '.upload-response',
						beforeSend: function() {
							$(".progress").css("display","block");
							progressbar.width('0%');
							progressbar.text('0%');
						},
						uploadProgress: function (event, position, total, percentComplete) {
							progressbar.width(percentComplete + '%');
							progressbar.text(percentComplete + '%');
						},
						success: function(responseText, statusText) {
							console.log(responseText);
							console.log(statusText);
							$(".progress-status").hide();
							$(".progress-done").show();
                                                        var documentId = $(".upload-id").val();
                                                        $("#upload-link").attr("href", "/index-files/"+documentId);
						}
					}).submit();
				}
			});
			addFirstFile();
		}); 
	</script>
@stop

@section('content')
	<p class="red-note">All fields except tertiary category are required.</p>
    <form id="document_form" name="document_form" class="form-horizontal" role="form" method="POST" action="{{ url('/document/create') }}" enctype="multipart/form-data">
        {{ csrf_field() }}
        
        <div class="form-group">
            <label for="upload_type" class="col col-sm-3 col-sm-offset-2 control-label">Upload Type</label>
            <div class="col col-sm-3">
                <select id="upload_type" class="form-control" name="upload_type" onchange="window.location='/'+this.value+'/upload';">
                    <option value="document" selected="selected">Document</option>
                    <option value="education">Education</option>
                </select>
			</div>
        </div>
        <hr>
        <div id="fileContainer" style="display:none;">
        </div>
        <div id="fileAdd">
	        <div class="form-group">
	            <div class="col-sm-12 rteright">
					<a href="javascript:addFile()" class="btn btn-default">Add Another File</a>
	            </div>
	        </div>
	        <div class="form-group">
	            <div class="col-sm-12 rteright">
	                <button id="submit" type="button" class="btn btn-primary">
	                    Upload
	                </button>
	            </div>
	        </div>
        </div>
    </form>
@stop
