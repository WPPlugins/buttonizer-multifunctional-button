function check_day_closed(day) {
	var closedButton = document.getElementById("buttonizer_" + day + "_closed");

	if(closedButton.checked == true) {
		document.getElementById("buttonizer_" + day + "_opened_from").disabled = true;
		document.getElementById("buttonizer_" + day + "_closing_on").disabled = true;
	}else{
		document.getElementById("buttonizer_" + day + "_opened_from").disabled = false;
		document.getElementById("buttonizer_" + day + "_closing_on").disabled = false;
	}
}

function initialize_day_closed(day) {
	var dayButton = document.getElementById("buttonizer_"+ day +"_closed");

	dayButton.onchange = function(){
		check_day_closed(day);
	};

	check_day_closed(day);
}

function initOpeningTimes() {
    document.addEventListener('DOMContentLoaded', function() {
    	initialize_day_closed("monday");
    	initialize_day_closed("tuesday");
    	initialize_day_closed("wednesday");
    	initialize_day_closed("thursday");
    	initialize_day_closed("friday");
    	initialize_day_closed("saturday");
    	initialize_day_closed("sunday");
    }, false);
}
