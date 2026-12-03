$(document).ready(function() {
	let lang = 'en';
	let input_val;
	let input_check;
	//NEXT BUTTONS
	$('.next-btn-degrees').on('click', function(){
		if($('#degrees_row').hasClass('display-flex')) {
			if($('input[name="degrees[]"]:checked').length == 0) {
				$('#alertModal').modal('show');
			}
			else {
				if($('input[name="degrees[]"]:checked').length == 1 && $('input[name="degrees[]"]:checked').val() == '1') {
					$('#chance_form').submit();
				}
				else if($('input[name="degrees[]"]:checked').length == 1 && $('input[name="degrees[]"]:checked').val() == '2') {
					$('#chance_form').submit();
				}
				else if($('input[name="degrees[]"]:checked').length == 2) {
					if($('#degree1').prop('checked') == true && $('#degree2').prop('checked') == true) {
						$('#chance_form').submit();
					}
					else {
						$('h1 b').replaceWith('<b>Click on your average marks</b>');
						$('#degrees_row').removeClass('display-flex').addClass('display-none');
						$('#avg_mark_row').removeClass('display-none').addClass('display-flex');
						$('.progress-bar').css('width', '25%');
						$('.next-div-degrees').css('display', 'none');
						$('.next-div-marks').css('display', 'block');
						$('.prev-div-degrees').css('display', 'none');
						$('.prev-div-marks').css('display', 'block');
					}
				}
				else {
					$('h1 b').replaceWith('<b>Click on your average marks</b>');
					$('#degrees_row').removeClass('display-flex').addClass('display-none');
					$('#avg_mark_row').removeClass('display-none').addClass('display-flex');
					$('.progress-bar').css('width', '25%');
					$('.next-div-degrees').css('display', 'none');
					$('.next-div-marks').css('display', 'block');
					$('.prev-div-degrees').css('display', 'none');
					$('.prev-div-marks').css('display', 'block');
				}
			}
		}
	});
	$('.next-btn-marks').on('click', function(){
		if($('#avg_mark_row').hasClass('display-flex')) {
			if($('input[name="avg_mark"]:checked').length == 0) {
				$('#alertModal').modal('show');
			}
			else {
				$('h1 b').replaceWith('<b>Select your specialty</b>');
				$('#avg_mark_row').removeClass('display-flex').addClass('display-none');
				$('#specialty_row').removeClass('display-none').addClass('display-flex');
				$('.progress-bar').css('width', '37.5%');
				$('.next-div-marks').css('display', 'none');
				$('.next-div-specialty').css('display', 'block');
				$('.prev-div-marks').css('display', 'none');
				$('.prev-div-specialty').css('display', 'block');
			}
		}
	});
	$('.next-btn-specialty').on('click', function(){
		if($('#specialty_row').hasClass('display-flex')) {
			if($('input[name="specialty"]:checked').length == 0) {
				$('#alertModal').modal('show');
			}
			else {
				$('h1 b').replaceWith('<b>What are your language Skills?</b>');
				$('#specialty_row').removeClass('display-flex').addClass('display-none');
				$('#language_row').removeClass('display-none').addClass('display-flex');
				$('.progress-bar').css('width', '50%');
				$('.next-div-specialty').css('display', 'none');
				$('.next-div-language').css('display', 'block');
				$('.prev-div-specialty').css('display', 'none');
				$('.prev-div-language').css('display', 'block');
			}
		}
	});
	$('.next-btn-language').on('click', function(){
		if($('#language_row').hasClass('display-flex')) {
			if($('input[name="language[]"]:checked').length == 0) {
				$('#alertModal').modal('show');
			}
			else if($('input[name="language[]"]:checked').length > 0 && $('input[name="language[]"]:checked').val() != '3') {
				if($('#english_select').val() === null && typeof $('#german_select').val() == 'undefined') {
					$('#alertModal').modal('show');
				}
				else if($('#german_select').val() === null && typeof $('#english_select').val() == 'undefined') {
					$('#alertModal').modal('show');
				}
				else if($('#english_select').val() === null && $('#german_select').val() === null) {
					$('#alertModal').modal('show');
				}
				else if($('#german_select').val() !== null && $('#english_select').val() === null) {
					$('#alertModal').modal('show');
				}
				else if($('#english_select').val() !== null && $('#german_select').val() === null) {
					$('#alertModal').modal('show');
				}
				else if($('#german_select').val() !== null && $('#english_select').val() !== null){
					if($('#english_select').val() == 'A1' || $('#english_select').val() == 'A2' || $('#german_select').val() == 'A1' || $('#german_select').val() == 'A2') {
						$('#chance_form').submit();
					}
					else {
						$('h1 b').replaceWith('<b>Do you have professional experience in the following?</b>');
						$('#language_row').removeClass('display-flex').addClass('display-none');
						$('#experience_row').removeClass('display-none').addClass('display-flex');
						$('.progress-bar').css('width', '62.5%');
						$('.next-div-language').css('display', 'none');
						$('.next-div-experience').css('display', 'block');
						$('.prev-div-language').css('display', 'none');
						$('.prev-div-experience').css('display', 'block');
					}
				}
			}
			else if($('input[name="language[]"]:checked').length > 0 && $('input[name="language[]"]:checked').val() == '3'){
				$('#chance_form').submit();
			}
		}
	});
	$('.next-btn-experience').on('click', function(){
		if($('#experience_row').hasClass('display-flex')) {
			if($('input[name="experience[]"]:checked').length == 0) {
				$('#alertModal').modal('show');
			}
			else if($('input[name="experience[]"]:checked').length > 0) {
				if($('input[name="experience[]"]:checked').val() == 'No' && $('input[name="experience_years[]"]').val().length == 0) {
					$('h1 b').replaceWith('<b>Do you have references from professors or lecturers?</b>');
					$('#experience_row').removeClass('display-flex').addClass('display-none');
					$('#references_row').removeClass('display-none').addClass('display-flex');
					$('.progress-bar').css('width', '75%');
					$('.next-div-experience').css('display', 'none');
					$('.next-div-references').css('display', 'block');
					$('.prev-div-experience').css('display', 'none');
					$('.prev-div-references').css('display', 'block');
				}
				else {
					if($('#higher_education:checked').val() == '1' && $('#higher_experience').val() == '') {
						$('#alertModal').modal('show');
					}
					else if($('#further_education:checked').val() == '2' && $('#further_experience').val() == '') {
						$('#alertModal').modal('show');
					}
					else {
						$('h1 b').replaceWith('<b>Do you have references from professors or lecturers?</b>');
						$('#experience_row').removeClass('display-flex').addClass('display-none');
						$('#references_row').removeClass('display-none').addClass('display-flex');
						$('.progress-bar').css('width', '75%');
						$('.next-div-experience').css('display', 'none');
						$('.next-div-references').css('display', 'block');
						$('.prev-div-experience').css('display', 'none');
						$('.prev-div-references').css('display', 'block');
					}
				}
			}
		}
	});
	$('.next-btn-references').on('click', function() {
		if($('#references_row').hasClass('display-flex')) {
			if($('input[name="references"]:checked').length == 0) {
				$('#alertModal').modal('show');
			}
			else {
				if($('input[name="references"]:checked').val() == 'Yes'){
					if($('input[name="references"]:checked').next().val().length == 0) {
						$('#alertModal').modal('show');
					}
					else {
						$('h1 b').replaceWith('<b>Do you have scientific publications?</b>');
						$('#references_row').removeClass('display-flex').addClass('display-none');
						$('#publications_row').removeClass('display-none').addClass('display-flex');
						$('.progress-bar').css('width', '87.5%');
						$('.next-div-references').css('display', 'none');
						$('.next-div-publications').css('display', 'block');
						$('.prev-div-references').css('display', 'none');
						$('.prev-div-publications').css('display', 'block');
					}
				}
				else {
					$('h1 b').replaceWith('<b>Do you have scientific publications?</b>');
					$('#references_row').removeClass('display-flex').addClass('display-none');
					$('#publications_row').removeClass('display-none').addClass('display-flex');
					$('.progress-bar').css('width', '87.5%');
					$('.next-div-references').css('display', 'none');
					$('.next-div-publications').css('display', 'block');
					$('.prev-div-references').css('display', 'none');
					$('.prev-div-publications').css('display', 'block');
				}	
			}
		}
	});
	$('.next-btn-publications').on('click', function() {
		if($('#publications_row').hasClass('display-flex')) {
			if($('input[name="publications"]:checked').length == 0) {
				$('#alertModal').modal('show');
			}
			else if($('input[name="publications"]:checked').length > 0) {
				if($('input[name="publications"]:checked').val() == 'Yes' && $('input[name="publication_names[]"]:checked').length == 0) {
					$('#alertModal').modal('show');
				}
				else if($('input[name="publication_names[]"]:checked').length > 0) {
					if($('#peer_paper:checked').val() == '1' && $('#peer_count').val() == '') {
						$('#alertModal').modal('show');
					}
					else if($('#regular_paper:checked').val() == '2' && $('#regular_count').val() == '') {
						$('#alertModal').modal('show');
					}
					else if($('#conference_paper:checked').val() == '3' && $('#conference_count').val() == '') {
						$('#alertModal').modal('show');
					}
					else {
						$('h1 b').replaceWith('<b>Have you been actively involved in scientific conferences/ workshops?</b>');
						$('#publications_row').removeClass('display-flex').addClass('display-none');
						$('#workshops_row').removeClass('display-none').addClass('display-flex');
						$('.progress-bar').css('width', '100%');
						$('.next-div-publications').css('display', 'none');
						$('.next-div-workshops').css('display', 'block');
						$('.prev-div-publications').css('display', 'none');
						$('.prev-div-workshops').css('display', 'block');
					}
				}
				else if($('input[name="publications"]:checked').val() == 'No' && $('input[name="publication_names[]"]:checked').length == 0) {
					$('h1 b').replaceWith('<b>Have you been actively involved in scientific conferences/ workshops?</b>');
					$('#publications_row').removeClass('display-flex').addClass('display-none');
					$('#workshops_row').removeClass('display-none').addClass('display-flex');
					$('.progress-bar').css('width', '100%');
					$('.next-div-publications').css('display', 'none');
					$('.next-div-workshops').css('display', 'block');
					$('.prev-div-publications').css('display', 'none');
					$('.prev-div-workshops').css('display', 'block');
				}
			}
		}
	});
	//PREV BUTTONS
	$('.prev-btn-marks').on('click', function(){
		$('h1 b').replaceWith('<b>Check on your degrees?</b>');
		$('#degrees_row').removeClass('display-none').addClass('display-flex');
		$('#avg_mark_row').removeClass('display-flex').addClass('display-none');
		$('.prev-div-marks').css('display', 'none');
		$('.prev-div-degrees').css('display', 'block');
		$('.next-div-marks').css('display', 'none');
		$('.next-div-degrees').css('display', 'block');
		$('.progress-bar').css('width', '12.5%');
	});
	$('.prev-btn-specialty').on('click', function(){
		$('h1 b').replaceWith('<b>Check on your average mark</b>');
		$('#avg_mark_row').removeClass('display-none').addClass('display-flex');
		$('#specialty_row').removeClass('display-flex').addClass('display-none');
		$('.prev-div-specialty').css('display', 'none');
		$('.prev-div-marks').css('display', 'block');
		$('.next-div-specialty').css('display', 'none');
		$('.next-div-marks').css('display', 'block');
		$('.progress-bar').css('width', '25%');
	});
	$('.prev-btn-language').on('click', function(){
		$('h1 b').replaceWith('<b>Select your specialty</b>');
		$('#specialty_row').removeClass('display-none').addClass('display-flex');
		$('#language_row').removeClass('display-flex').addClass('display-none');
		$('.prev-div-language').css('display', 'none');
		$('.prev-div-specialty').css('display', 'block');
		$('.next-div-language').css('display', 'none');
		$('.next-div-specialty').css('display', 'block');
		$('.progress-bar').css('width', '37.5%');
	});
	$('.prev-btn-experience').on('click', function(){
		$('h1 b').replaceWith('<b>What are your language Skills?</b>');
		$('#language_row').removeClass('display-none').addClass('display-flex');
		$('#experience_row').removeClass('display-flex').addClass('display-none');
		$('.prev-div-experience').css('display', 'none');
		$('.prev-div-language').css('display', 'block');
		$('.next-div-experience').css('display', 'none');
		$('.next-div-language').css('display', 'block');
		$('.progress-bar').css('width', '50%');
	});
	$('.prev-btn-references').on('click', function(){
		$('h1 b').replaceWith('<b>Do you have professional experience in the following?</b>');
		$('#experience_row').removeClass('display-none').addClass('display-flex');
		$('#references_row').removeClass('display-flex').addClass('display-none');
		$('.prev-div-references').css('display', 'none');
		$('.prev-div-experience').css('display', 'block');
		$('.next-div-references').css('display', 'none');
		$('.next-div-experience').css('display', 'block');
		$('.progress-bar').css('width', '62.5%');
	});
	$('.prev-btn-publications').on('click', function(){
		$('h1 b').replaceWith('<b>Do you have references from professors or lecturers?</b>');
		$('#references_row').removeClass('display-none').addClass('display-flex');
		$('#publications_row').removeClass('display-flex').addClass('display-none');
		$('.prev-div-publications').css('display', 'none');
		$('.prev-div-references').css('display', 'block');
		$('.next-div-publications').css('display', 'none');
		$('.next-div-references').css('display', 'block');
		$('.progress-bar').css('width', '75%');
	});
	$('.prev-btn-workshops').on('click', function(){
		$('h1 b').replaceWith('<b>Do you have scientific publications?</b>');
		$('#publications_row').removeClass('display-none').addClass('display-flex');
		$('#workshops_row').removeClass('display-flex').addClass('display-none');
		$('.prev-div-workshops').css('display', 'none');
		$('.prev-div-publications').css('display', 'block');
		$('.next-div-workshops').css('display', 'none');
		$('.next-div-publications').css('display', 'block');
		$('.progress-bar').css('width', '87.5%');
	});
	//CHECK/UNCHECK CHECKBOXES
	$('#avg_mark_row input').on('click', function(){
		$('#avg_mark_row input').not(this).prop('checked', false);
	});
	$('#specialty_row input[type="checkbox"]').on('click', function(){
		$('#specialty_row input[type="checkbox"]').not(this).prop('checked', false);
		if($('input[name="specialty"]:checked').length > 0) {
			$('input[name="specialty_comment"]').prop('disabled', false);
		}
		else {
			$('input[name="specialty_comment"]').prop('disabled', true);
		}
	});
	$('#experience_row input[type="checkbox"]').on('click', function(){
		input_val = $(this).val();
		input_check = $(this).prop('checked');
		if(input_check == true && input_val == '1') {
			$('#higher_experience').prop('disabled', false);
			$('#no_education').prop('checked', false);
		}
		else if(input_check == true && input_val == '2') {
			$('#further_experience').prop('disabled', false);
			$('#no_education').prop('checked', false);
		}
		else if(input_check == false && input_val != 'No') {
			$(this).next().prop('disabled', true).val('');
		}
		else if(input_check == true && input_val == 'No') {
			$('#experience_row input[type="checkbox"]').not(this).prop('checked', false);
			$('input[name="experience_years[]"]').prop('disabled', true).val('');
		}
	});
	$('#references_row input[type="checkbox"]').on('click', function(){
		input_val = $(this).val();
		input_check = $(this).prop('checked');
		if(input_check == true && input_val == 'Yes') {
			$('#references_row input[type="checkbox"]').not(this).prop('checked', false);
			$('#references_row input[name="references_count"]').prop('disabled', false);
		}
		else if(input_check == true && input_val == 'No') {
			$('#references_row input[type="checkbox"]').not(this).prop('checked', false);
			$('#references_row input[name="references_count"]').prop('disabled', true).val('');
		}
		else {
			$('#references_row input[name="references_count"]').prop('disabled', true).val('');
		}
	});
	$('#publications_row input[name="publications"]').on('click', function(){
		input_val = $(this).val();
		input_check = $(this).prop('checked');
		$('#publications_row input[name="publications"]').not(this).prop('checked', false);
		if(input_check == true && input_val == 'Yes') {
			$('input[name="publication_names[]"]').prop('disabled', false);
			$('.publication-check').css('background-color', '#fff');
		}
		else if(input_check == true && input_val == 'No') {
			$('input[name="publication_names[]"]').prop('checked', false).prop('disabled', true);
			$('input[name="publication_counts[]"]').prop('disabled', true).val('');
			$('.publication-check').css('background-color', '#cccccc75');
		}
		else {
			$('input[name="publication_names[]"]').prop('checked', false).prop('disabled', true);
			$('input[name="publication_counts[]"]').prop('disabled', true).val('');
			$('.publication-check').css('background-color', '#cccccc75');
		}
	});
	$('#publications_row input[name="publication_names[]"]').on('click', function(){
		input_val = $(this).val();
		input_check = $(this).prop('checked');
		input_count = $(this).parent().next().find('input[name="publication_counts[]"]');
		if(input_check == true) {
			input_count.prop('disabled', false);
		}
		else {
			input_count.prop('disabled', true).val('');
		}
	});
	$('#workshops_row input[type="checkbox"]').on('click', function(){
		input_val = $(this).val();
		input_check = $(this).prop('checked');
		if(input_check == true && input_val == 'Yes') {
			$('#workshops_row input[type="checkbox"]').not(this).prop('checked', false);
			$('#workshops_row input[name="workshops_count"]').prop('disabled', false);
		}
		else if(input_check == true && input_val == 'No') {
			$('#workshops_row input[type="checkbox"]').not(this).prop('checked', false);
			$('#workshops_row input[name="workshops_count"]').prop('disabled', true).val('');
		}
		else {
			$('#workshops_row input[name="workshops_count"]').prop('disabled', true).val('');
		}
	});
	//LANGUAGE CHECKBOXES
	$('input[name="language[]"]').on('click', function(){
		input_check = $(this).prop('checked');
		input_val = $(this).val();
		if(lang == 'en') {
			if(input_check == true && input_val == '1') {
				$('<select id="english_select" name="lang_level[]" required><option selected disabled value="">Level</option><option value="A1">A1</option><option value="A2">A2</option><option value="B1">B1</option><option value="B1">B2</option><option value="C1">C1</option><option value="C2">C2</option></select>').insertAfter(this);
				$('input[name="language[]"]:eq(2)').prop('checked', false);
			}
			else if(input_check == true && input_val == '2') {
				$('<select id="german_select" name="lang_level[]" required><option selected disabled value="">Level</option><option value="A1">A1</option><option value="A2">A2</option><option value="B1">B1</option><option value="B1">B2</option><option value="C1">C1</option><option value="C2">C2</option></select>').insertAfter(this);
				$('input[name="language[]"]:eq(2)').prop('checked', false);
			}
			else if(input_check == false && input_val != '3') {
				$(this).next().remove();
			}
			else if(input_check == true && input_val == '3') {
				$('input[name="language[]"]').not(this).prop('checked', false);
				$('select[name="lang_level[]"]').remove();
			}
		}
		else {
			if(input_check == true && input_val == '1') {
				$('<select id="english_select" name="lang_level[]" required><option selected disabled value="">Sprachlevel</option><option value="A1">A1</option><option value="A2">A2</option><option value="B1">B1</option><option value="B1">B2</option><option value="C1">C1</option><option value="C2">C2</option></select>').insertAfter(this);
				$('input[name="language[]"]:eq(2)').prop('checked', false);
			}
			else if(input_check == true && input_val == '2') {
				$('<select id="german_select" name="lang_level[]" required><option selected disabled value="">Sprachlevel</option><option value="A1">A1</option><option value="A2">A2</option><option value="B1">B1</option><option value="B1">B2</option><option value="C1">C1</option><option value="C2">C2</option></select>').insertAfter(this);
				$('input[name="language[]"]:eq(2)').prop('checked', false);
			}
			else if(input_check == false && input_val != '3') {
				$(this).next().remove();
			}
			else if(input_check == true && input_val == '3') {
				$('input[name="language[]"]').not(this).prop('checked', false);
				$('select[name="lang_level[]"]').remove();
			}
		}
	});
	//PREVENT CHECKMARK WHEN CLICKING ON LABEL
	$('.checkbox-container').on('click', function(e){
		if(e.target.nodeName == 'LABEL') {
			e.preventDefault();
		}
	});
	//NO NEGATIVE NUMBERS, + or e/E
	$('input[type="number"]').on('keyup', function(e){
		if($(this).val() < 0 || e.keyCode == 187 || e.keyCode == 69) {
			$(this).val(0);
		}
	});
});