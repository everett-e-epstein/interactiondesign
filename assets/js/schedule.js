

$(document).ready(function () {
    $('.accordion-toggle').on('click', function(event){
    	event.preventDefault();
    	// create accordion variables
    	var accordion = $(this);
    	var accordionContent = accordion.nextAll(':lt(4)');
    	
    	// toggle accordion link open class
    	accordion.toggleClass("open");
    	// toggle accordion content
		accordionContent.slideToggle(100);
    	
	});

	$('.reading-content').show();

	$('.reading-toggle').on('click', function(event){
    	event.preventDefault();
    	// create accordion variables
    	var accordion2 = $(this);
    	var accordionContent2 = accordion2.nextAll(':lt(1)');
    	


    	// toggle accordion link open class
    	accordion2.toggleClass("open");
    	// toggle accordion content
		accordionContent2.slideToggle(200);
		
    });

	
});

