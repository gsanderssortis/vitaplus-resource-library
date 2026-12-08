(function($) {
	window.checkEmail = function(id,email,el) {
		$.ajaxSetup({
		    headers: {
		        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		    }
		});
        $.ajax({
            url: "/ajax/member/"+id+"/"+email,
            type: 'POST',
            dataType: 'html',
            success: function(data) {
                if(data=='false') {
	                $("#"+el).parent().find(".alert").remove();
	                $("#"+el).parent().addClass("has-error").append('<div class="alert-danger alert">The e-mail address does not match.</div>');
                } else {
	                $("#"+el).parent().removeClass("has-error").addClass("has-success").find(".alert").remove();
                }
            }
        });
	}
	window.uniqueEmail = function(email,el) {
		$.ajaxSetup({
		    headers: {
		        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		    }
		});
        $.ajax({
            url: "/ajax/email/"+email,
            type: 'POST',
            dataType: 'html',
            success: function(data) {
                if(data=='false') {
	                $("#"+el).parent().find(".alert").remove();
	                $("#"+el).parent().addClass("has-error").append('<div class="alert-danger alert">The e-mail address has already been used.</div>');
                } else {
	                $("#"+el).parent().removeClass("has-error").addClass("has-success").find(".alert").remove();
                }
            }
        });
	}
	window.documentSearch = function(partial) {
		$.ajaxSetup({
		    headers: {
		        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		    }
		});
        $.ajax({
            url: "/ajax/document/search/"+partial,
            type: 'POST',
            dataType: 'JSON',
            success: function(data) {
                if(data!='false') {
	                var output='';
	                for(var i = 0,len = data.length; i < len; i++) {
		                output+='<div class="row listing '+((i%2==0)?'even':'odd')+'">';
		                output+='<div class="col col-xs-2"><a href="#" class="associate-document btn btn-primary btn-sm" data-id="'+data[i]['id']+'"><i class="fa fa-plus"></i></a></div>';
		                output+='<div class="col col-xs-6">'+data[i]['title']+'</div>';
		                output+='<div class="col col-xs-2">'+data[i]['author_date']+'</div>';
		                output+='<div class="col col-xs-2">'+data[i]['doc_type']+'</div>';
		                output+='</div>';
		            }
		            $("#documentResult").html(output);
		            $(".associate-document").on('click',function(e) {
			            e.preventDefault();
			            if($("input[name=associatedDocuments]").val().indexOf($(this).data('id')+",")==-1) {
				            $("input[name=associatedDocuments]").val($("input[name=associatedDocuments]").val()+$(this).data('id')+",");
				            var str='<div class="row listing '+(($('#associatedDocuments').children().length%2==0)?'odd':'even')+'">';
			                str+='<div class="col col-xs-2"><a href="#" class="disassociate-document btn btn-danger btn-sm" data-id="'+$(this).data('id')+'"><i class="fa fa-trash"></i></a></div>';
				            $.each($(this).parent().parent().children("div:not(:first-child)"),function() {
					            str+=$(this).outerHtml();
				            });
				            str+='</div>';
				            $(this).parent().parent().remove();
				            
				            $('#associatedDocuments').append(str);
				            $(".disassociate-document").on('click',function(e) {
					            e.preventDefault();
					            $("input[name=associatedDocuments]").val($("input[name=associatedDocuments]").val().replace($(this).data('id')+",",""));
					            $(this).parent().parent().remove();
					        });
					    }
		            });
                }
            }
        });
	}
	window.AjaxConfirmDialog = function(msg, title, url, redirect, record, reload=true, el=null, showstatus=false, statusel=null) {
		$.ajaxSetup({
		    headers: {
		        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		    }
		});

	    $("#dialog-confirm").html(msg);
	
	    // Define the Dialog and its properties.
	    $("#dialog-confirm").dialog({
	        resizable: false,
	        show: {
		        effect: "fade",
		        duration: 300
	        },
	        hide: {
		        effect: "fade",
		        duration: 300
	        },
	        open: function(event,ui) {
		        $(".ui-widget-overlay").addClass('custom-overlay');
		        $(".ui-dialog-titlebar-close", ui.dialog | ui).hide();
	        },
	        close: function(event,ui) {
		        $(".ui-widget-overlay").removeClass('custom-overlay');
	        },
	        modal: true,
	        title: title,
	        height: 250,
	        width: 400,
	        buttons: {
	            "Yes": function () {
	                $(this).dialog('close');
	                if(record!='') {
		                $.ajax({
			                url: url,
			                data: {record : record},
			                type: 'POST',
			                dataType: 'html',
			                success: function(data) {
				                if($redirect!='')
					                window.location = redirect;
			                }
		                });
	                } else {
		                $.ajax({
			                url: url,
			                type: 'POST',
			                dataType: 'html',
			                success: function(data) {
				                if(reload) {
					                window.location = redirect;
					            } else {
						            if(el!==null) {
							            el.fadeOut(300,function() { el.remove(); });
							        } else if(showstatus) {
								        statusel.removeClass('hide').text(data).slideDown(300,function() {
									        statusel.fadeTo(2000, 500).slideUp(500, function(){
											    statusel.slideUp(500);
											});
								        });
							        }
					            }
			                }
		                });
	                }
	            },
	            "No": function () {
	                $(this).dialog('close');
	            }
	        }
	    });
	}
	window.SubmitConfirmDialog = function(msg, title, formEl) {
	    $("#dialog-confirm").html(msg);
	
	    // Define the Dialog and its properties.
	    $("#dialog-confirm").dialog({
	        resizable: false,
	        show: {
		        effect: "fade",
		        duration: 300
	        },
	        hide: {
		        effect: "fade",
		        duration: 300
	        },
	        open: function(event,ui) {
		        $(".ui-widget-overlay").addClass('custom-overlay');
		        $(".ui-dialog-titlebar-close", ui.dialog | ui).hide();
	        },
	        close: function(event,ui) {
		        $(".ui-widget-overlay").removeClass('custom-overlay');
	        },
	        modal: true,
	        title: title,
	        height: 250,
	        width: 400,
	        buttons: {
	            "Yes": function () {
	                $(this).dialog('close');
	            },
	            "No": function () {
	                $(this).dialog('close');
	                formEl.submit();
	            }
	        }
	    });
	}

	function ucfirst(string) {
	    return string.charAt(0).toUpperCase() + string.slice(1);
	}

	$(document).ready(function() {
		var documentSearchTimer;

		if($(".datepicker").length) {
			$(".datepicker").datepicker();
		}
	    $(".disassociate-document").on('click',function(e) {
	        e.preventDefault();
	        $("input[name=associatedDocuments]").val($("input[name=associatedDocuments]").val().replace($(this).data('id')+",",""));
	        $(this).parent().parent().remove();
	    });
		if($('#documentPartial').length>0) {
			var documentPartialElement = document.getElementById('documentPartial');
			documentPartialElement.addEventListener('keyup',function(event) {
				clearTimeout(documentSearchTimer);
				if(documentPartialElement.value.length > 3) {
					documentSearchTimer = setTimeout(function() { documentSearch(documentPartialElement.value); },450);
				}
			});
		}
		
		$('.edit-category').click(function(e) {
			e.preventDefault();
			
			$('#editcategory').prev('h2').text('Edit Category '+$(this).data('name')+' in '+ucfirst($(this).data('section')));
			$('#editcategory input[name=slug]').val($(this).data('slug'));
			$('#editcategory input[name=original]').val($(this).data('name'));
			$('#editcategory input[name=name]').val($(this).data('name')).focus();
			$('#editcategory select[name=section]').val($(this).data('section'));
			$('#editcategory select[name=subcategory]').val($(this).data('subcategory'));
		});
	});
	
	$(window).on('load',function(e) {
	});
})(jQuery);