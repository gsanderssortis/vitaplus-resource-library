
/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./bootstrap');

//window.Vue = require('vue');

/**
 * Next, we will create a fresh Vue application instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
 */

//Vue.component('example-component', require('./components/ExampleComponent.vue'));

/*
const app = new Vue({
    el: '#app'
});
*/
(function (global) { 

    if(typeof (global) === "undefined") {
        throw new Error("window is undefined");
    }

    var _hash = "!";
    var noBackPlease = function () {
        global.location.href += "#";

        // making sure we have the fruit available for juice (^__^)
        global.setTimeout(function () {
            global.location.href += "!";
        }, 50);
    };

    global.onhashchange = function () {
        if (global.location.hash !== _hash) {
            global.location.hash = _hash;
        }
    };

    global.onload = function () {            
        noBackPlease();

        // disables backspace on page except on input fields and textarea..
        document.body.onkeydown = function (e) {
            var elm = e.target.nodeName.toLowerCase();
            if (e.which === 8 && (elm !== 'input' && elm  !== 'textarea')) {
                e.preventDefault();
            }
            // stopping event bubbling up the DOM tree..
            e.stopPropagation();
        };          
    }

})(window);


function checkSearchForm(form) {
	if(form.keyword.value=="") { alert("You must enter a search string."); return false; }
	return true;
}

function formConfirmation() {
	return confirm("Are you sure?");
}

(function($) {
	window.AlertDialog = function(msg, title) {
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
	            "OK": function () {
	                $(this).dialog('close');
	            },
	        }
	    });
	}
	window.getSubcategories = function(category,section,area='') {
		$.ajaxSetup({
		    headers: {
		        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		    }
		});
        $.ajax({
            url: "/ajax/subcategories/"+category+"/"+section+((area!='')?'/'+area:''),
            type: 'POST',
            dataType: 'html',
            success: function(data) {
                if(data!='false') {
		            $("#subcategories").html(data);
		            hidePage('page1');
                }
            }
        });
	}
	window.showPage = function(page,next) {
		$('.'+page).slideDown(300);
	}
	window.hidePage = function(page) {
		$('.'+page).slideUp(300);
	}
	window.getTertiaryCategories = function(category,subcategory) {
		$.ajaxSetup({
		    headers: {
		        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		    }
		});
        $.ajax({
            url: "/ajax/tertiarycategories/"+category+"/"+subcategory,
            type: 'POST',
            dataType: 'html',
            success: function(data) {
	            if(data.length>0) {
		            $("#tertiary").html(data);
		            hidePage('page1');
		        } else {
			        window.location='/category/list/'+category+"/"+subcategory;
		        }
            }
        });
	}
	$(document).ready(function() {
		$(".jump-link").on('click', function(e) {
		   var el = $(this).attr("href");
		   if($(el).length) {
			   eltop = (($(el).offset().top>40)?($(el).offset().top-40):0);
			} else {
				eltop = 0;
			}
		   e.preventDefault();
		   $('html, body').animate({
		       scrollTop: eltop+'px'
		     }, 400);
		});
	    $('.cancellink').on('click', function(e){
	    	e.preventDefault();
	    });
	});
	
	$(window).on('load',function() {
		if($(window).outerWidth()<640) {
			var wh = $(window).outerHeight();
			var h = $('#header-outer').outerHeight() + $('#page-title-outer').outerHeight() + $('#footer-outer').outerHeight();
			var ph = 0;
			if($('.page-container').length) {
				$('.page').each(function(i) {
					if($(this).outerHeight()>0)
						ph = $(this).outerHeight();
				});
			}
			if(ph>(wh-h)) {
				$('#body-outer').css('minHeight',(ph+$('#left-col').outerHeight()+$('#footer-outer').outerHeight())+"px");
			} else {
				$('#body-outer').css('minHeight',(wh-h)+"px");
			}
		}
		$('.page-container').height($('#content').innerHeight());
		$('.page').height($('.page-container').innerHeight());
	}).on('resize orientationchange',function() {
		if($(window).outerWidth()<640) {
			wh = $(window).outerHeight();
			h = $('#header-outer').outerHeight() + $('#page-title-outer').outerHeight() + $('#footer-outer').outerHeight();
			var ph = 0;
			if($('.page-container').length) {
				$('.page').each(function(i) {
					if($(this).outerHeight()>0)
						ph = $(this).outerHeight();
				});
			}
			if(ph>(wh-h)) {
				$('#body-outer').css('minHeight',(ph+$('#left-col').outerHeight()+$('#footer-outer').outerHeight())+"px");
			} else {
				$('#body-outer').css('minHeight',(wh-h)+"px");
			}
		} else { $('#body-outer').css('minHeight',"0px"); }
		//console.log($('#content').innerHeight());
		$('.page-container').height($('#content').innerHeight());
		$('.page').height($('.page-container').innerHeight());
	});
})(jQuery);