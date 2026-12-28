<link href="<?php echo base_url(); ?>include/assets/css/bootstrap-select.min.css" rel="stylesheet" />
<style>
	/* A deleted record is dimmed and struck through so it stands apart from the active
	   ones, the status badges are inline-block so the line stops before them */
	tr.deleted_row td {
		opacity: 0.65;
		text-decoration: line-through;
	}
	/* sits between the two contributor fields, pushed down to line up with the inputs
	   rather than with the labels above them */
	.replace-arrow {
		color: rgb(111, 27, 40);
		margin-top: 38px;
	}
	/* btn-submit-active is a fixed 130px wide, which cuts this longer label in two */
	.replace_contributor {
		width: auto;
		white-space: nowrap;
	}
</style>
<!-- Main content -->
<div class="container-fluid">
	<div class="row">
		<div class="col-sm-12 col-md-12 col-lg-12">
			<nav>
				<ol class="breadcrumb mb-0 bg-transparent">
					<li class="breadcrumb-item"><a href="#">Users</a></li>
					<li class="breadcrumb-item active">Contributor Replacement</li>
				</ol>
			</nav>
		</div>
		<div class="col-sm-12 col-md-12 col-lg-12">
			<div class="card border-0">
				<div class="card-body">
					<div class="row">
						<div class="col-sm-12 col-md-6 col-lg-2">
							<div class="form-group my-3">
								<label for="" class="label-text">Country<span class="text-danger"> *</span></label>
								<select class="form-control" id="country_id" name="country_id">
									<option value="">Select Country</option>
									<?php foreach($lkp_country as $key => $cvalue){ ?>
										<option value="<?=$cvalue['country_id'];?>"><?=$cvalue['name'];?></option>
									<?php } ?>
								</select>
							</div>
						</div>
						<div class="col-sm-12 col-md-6 col-lg-2">
							<div class="form-group my-3">
								<label for="" class="label-text">UAI
									<?php $loginrole = $this->session->userdata('role');
									if($loginrole != 1){ ?>
										<span class="text-danger"> * </span>
									<?php } ?>
								</label>
								<select class="form-control" id="uai_id" name="uai_id">
									<option value="">Select UAI</option>
								</select>
							</div>
						</div>
						<div class="col-sm-12 col-md-6 col-lg-2">
							<div class="form-group my-3">
								<label for="" class="label-text">Sub Location</label>
								<select class="form-control" id="sub_location_id" name="sub_location_id">
									<option value="">Select Sub Location</option>
								</select>
							</div>
						</div>
						<div class="col-sm-12 col-md-6 col-lg-2">
							<div class="form-group my-3">
								<label for="" class="label-text">Cluster
									<?php if($loginrole != 1){ ?>
										<span class="text-danger"> * </span>
									<?php } ?>
								</label>
								<select class="form-control" id="cluster_id" name="cluster_id">
									<option value="">Select Cluster</option>
								</select>
							</div>
						</div>
						<div class="col-sm-12 col-md-6 col-lg-2">
							<div class="form-group my-3">
								<label for="" class="label-text">Contributor</label>
								<select class="form-control selectpicker" id="contributor_id" name="contributor_id" data-live-search="true" data-width="100%" data-hide-disabled="true">
									<option value="">Select Contributor</option>
								</select>
							</div>
						</div>
							
						<div class="col-sm-12 col-md-2 col-lg-2 text-center" style="display:grid;">							
							<button class="btn btn-submit-active text-white get_data" disabled style="margin-top: 46px; background-color:gray">Submit</button>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Location the selected contributor is currently mapped to -->
		<div class="col-sm-12 col-md-12 col-lg-12">
			<div class="card border-0" id="locationCard" style="display:none;">
				<div class="card-body">
					<h4 class="title">Current location</h4>
					<div id="location_info"></div>
				</div>
			</div>
		</div>
		<!-- Tasks assigned to the selected contributor -->
		<div class="col-sm-12 col-md-12 col-lg-12">
			<div class="card border-0" id="taskCard" style="display:none;">
				<div class="card-body">
					<h4 class="title">Task assigned</h4>
					<div class="table-responsive">
						<table class="table table-striped" style="width:100%">
							<thead class="bg-dataTable">
								<tr>
									<th>S.No.</th>
									<th nowrap>Task Name</th>
									<th nowrap>Task Type</th>
									<th>Country</th>
									<th>Cluster</th>
									<th>UAI</th>
									<th nowrap>Sub Location</th>
									<th>Market</th>
									<th nowrap>Start Date</th>
									<th nowrap>End Date</th>
								</tr>
							</thead>
							<tbody id="task_body"></tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
		<!-- Household profiles added by the selected contributor -->
		<div class="col-sm-12 col-md-12 col-lg-12">
			<div class="card border-0" id="respondentCard" style="display:none;">
				<div class="card-body">
					<h4 class="title">Households</h4>
					<div class="table-responsive">
						<table class="table table-striped" style="width:100%">
							<thead class="bg-dataTable">
								<tr>
									<th class="text-center"><input type="checkbox" class="check-all" data-target="household" checked></th>
									<th>No</th>
									<th>HHID</th>
									<th>Name</th>
									<th nowrap>Mobile Number</th>
									<th>UAI</th>
									<th nowrap>Sub Location</th>
									<th>Cluster</th>
									<th nowrap>Registered Date</th>
									<th nowrap>Verification Status</th>
									<th nowrap>Household Task</th>
								</tr>
							</thead>
							<tbody id="respondent_body"></tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
		<!-- Markets the selected contributor works on, reached through task assignments -->
		<div class="col-sm-12 col-md-12 col-lg-12">
			<div class="card border-0" id="marketCard" style="display:none;">
				<div class="card-body">
					<h4 class="title">Markets</h4>
					<div class="table-responsive">
						<table class="table table-striped" style="width:100%">
							<thead class="bg-dataTable">
								<tr>
									<th class="text-center"><input type="checkbox" class="check-all" data-target="market" checked></th>
									<th>No</th>
									<th>Market</th>
									<th nowrap>Market Task</th>
								</tr>
							</thead>
							<tbody id="market_body"></tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
		<!-- Transect pastures added by the selected contributor -->
		<div class="col-sm-12 col-md-12 col-lg-12">
			<div class="card border-0" id="pastureCard" style="display:none;">
				<div class="card-body">
					<h4 class="title">Transect pastures</h4>
					<div class="table-responsive">
						<table class="table table-striped" style="width:100%">
							<thead class="bg-dataTable">
								<tr>
									<th class="text-center"><input type="checkbox" class="check-all" data-target="pasture" checked></th>
									<th>No</th>
									<th>Pasture Type</th>
									<th>Pasture Name</th>
									<th>Pasture HHID</th>
									<th>UAI</th>
									<th nowrap>Sub Location</th>
									<th>Cluster</th>
									<th nowrap>Registered Date</th>
									<th nowrap>Verification Status</th>
									<th nowrap>Pasture Task</th>
								</tr>
							</thead>
							<tbody id="pasture_body"></tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
		<!-- Contributors mapped to the same location as the selected one -->
		<div class="col-sm-12 col-md-12 col-lg-12">
			<div class="card border-0" id="otherContributorCard" style="display:none;">
				<div class="card-body">
					<h4 class="title">Replace contributor</h4>
					<p>This maps all the existing data and assigned tasks to the new contributor</p>
					<p>Note: Only contributors who have completed their profiles will be listed as New Contributors..</p>
					<div class="row">
						<div class="col-sm-12 col-md-6 col-lg-4">
							<div class="form-group">
								<label for="" class="label-text">Current Contributor</label>
								<div class="form-control" id="current_contributor_name"></div>
							</div>
						</div>

						<!-- the arrow reads as the data moving from the current contributor to the new one -->
						<div class="col-sm-12 col-md-12 col-lg-1 text-center">
							<svg class="replace-arrow" width="36" height="24" viewBox="0 0 36 24" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Data moves to the new contributor">
								<title>Data moves to the new contributor</title>
								<path d="M2 12h30" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
								<path d="M24 4l8 8-8 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
							</svg>
						</div>

						<div class="col-sm-12 col-md-6 col-lg-4">
							<div class="form-group">
								<label for="" class="label-text">New Contributor</label>
								<select class="form-control selectpicker" id="replacement_contributor_id" name="replacement_contributor_id" data-live-search="true" data-width="100%" data-hide-disabled="true">
									<option value="">Select Contributor</option>
								</select>
							</div>
						</div>
					</div>
					<small class="text-muted" id="replacement_contributor_info"></small>
					<div id="replacement_confirm" style="display:none;">
						<div class="form-check">
							<input class="form-check-input" type="checkbox" id="deactivate_old_contributor" name="deactivate_old_contributor" value="1">
							<label class="form-check-label" for="deactivate_old_contributor">Deactivate the old contributor after replacement</label>
						</div>
						<div class="d-flex justify-content-end mt-3">
							<button type="button" class="btn btn-submit-active text-white replace_contributor" disabled style="background-color:gray">Replace Contributor</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- Drilldown of the survey records that make up a household or pasture task count -->
<div class="modal" id="TaskModal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title">
					<span id="task_modal_title"></span> &mdash;
					<span id="task_modal_subject"></span> <span id="task_modal_value"></span>
					(<span id="task_modal_total"></span> records)
				</h6>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>
			<div class="modal-body">
				<div class="table-responsive">
					<table class="table table-striped" style="width:100%">
						<thead class="bg-dataTable">
							<tr>
								<th>No</th>
								<th>Survey</th>
								<th class="text-center">Records</th>
								<th class="text-center">Submitted</th>
								<th class="text-center">Approved</th>
								<th class="text-center">Rejected</th>
							</tr>
						</thead>
						<tbody id="task_modal_body"></tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
<script src="<?php echo base_url(); ?>include/assets/js/bootstrap-select.min.js"></script>
<!-- filters dependency -->
<script>
	var loginrole = <?php echo $this->session->userdata('role')?>;

	$(function(){
		hidePlaceholderOption($('#contributor_id'));
		$('#contributor_id').selectpicker();

		hidePlaceholderOption($('#replacement_contributor_id'));
		$('#replacement_contributor_id').selectpicker();
	});

	// The replacement can only be submitted once a contributor has been picked from the list
	function toggleReplaceButton(){
		let enabled = !!$('#replacement_contributor_id').val();
		$('.replace_contributor').prop('disabled', !enabled);
		$('.replace_contributor').css('background-color', enabled ? "rgb(111, 27, 40)" : "rgb(147, 148, 150)");
	}

	$('#replacement_contributor_id').on('change', function(){
		toggleReplaceButton();
	});

	// Hand the ticked records, and everything not shown in the three tables, over to
	// the selected new contributor
	$('.replace_contributor').on('click', function(event){
		event.preventDefault();

		let contributor_id = $('#contributor_id').val(),
		replacement_id = $('#replacement_contributor_id').val();

		if(!contributor_id || !replacement_id){
			$.toast({
				heading: 'Error!',
				text: 'Please select the new contributor to replace with.',
				icon: 'error'
			});
			return false;
		}

		let households = checkedIds('household'),
		markets = checkedIds('market'),
		pastures = checkedIds('pasture'),
		rendered = renderedIdCount('household') + renderedIdCount('market') + renderedIdCount('pasture');

		// Something is listed but nothing is ticked, there would be nothing to move
		if(rendered > 0 && households.length === 0 && markets.length === 0 && pastures.length === 0){
			$.toast({
				heading: 'Error!',
				text: 'Select at least one household, market or pasture record to transfer.',
				icon: 'error'
			});
			return false;
		}

		let deactivate = $('#deactivate_old_contributor').is(':checked'),
		partial = (households.length < renderedIdCount('household'))
			|| (markets.length < renderedIdCount('market'))
			|| (pastures.length < renderedIdCount('pasture')),
		question = households.length + ' household(s), ' + markets.length + ' market(s) and '
			+ pastures.length + ' pasture(s) of ' + $('#current_contributor_name').text()
			+ ', along with the tasks and records not shown in the tables, will be moved to '
			+ $('#replacement_contributor_id option:selected').text() + '.';
		if(partial){
			question += ' The records left unticked stay with ' + $('#current_contributor_name').text() + '.';
		}
		if(deactivate){
			question += partial
				? ' The old contributor keeps the unticked records and is NOT de-activated.'
				: ' The old contributor will then be de-activated.';
		}

		swal({
			title: 'Replace contributor?',
			text: question,
			type: 'warning',
			showCancelButton: true,
			cancelButtonText: 'No, cancel',
			confirmButtonText: 'Yes, replace',
			closeOnConfirm: true,
			closeOnCancel: true
		},
		function(isConfirm){
			if(!isConfirm){
				return false;
			}

			$('.replace_contributor').prop('disabled', true).html('Please Wait...');
			$.ajax({
				url: '<?php echo base_url(); ?>users/replace_contributor',
				type: 'POST',
				dataType: 'json',
				data: {
					contributor_id: contributor_id,
					replacement_contributor_id: replacement_id,
					deactivate_old_contributor: deactivate ? 1 : 0,
					household_data_ids: households.join(','),
					market_ids: markets.join(','),
					pasture_data_ids: pastures.join(','),
					household_total: renderedIdCount('household'),
					market_total: renderedIdCount('market'),
					pasture_total: renderedIdCount('pasture')
				},
				complete: function(){
					$('.replace_contributor').html('Submit');
					toggleReplaceButton();
				},
				error: function(){
					$.toast({
						heading: 'Network Error!',
						text: 'Could not establish connection to server. Please refresh the page and try again.',
						icon: 'error'
					});
				},
				success: function(response){
					if(response.session_err == 1 || response.status == 0){
						$.toast({
							heading: 'Error!',
							text: response.msg,
							icon: 'error'
						});
						return false;
					}

					$.toast({
						heading: 'Success!',
						text: response.msg,
						icon: 'success',
						afterHidden: function(){
							// what the current contributor still holds has changed, reload the tables
							$('.get_data').trigger('click');
						}
					});
				}
			});
		});
	});

	// List the contributors that share the location of the selected one, the selected
	// contributor is already left out by the query that builds this list
	function setReplacementContributors(contributors){
		let select = $('#replacement_contributor_id');

		let HTML = `<option value="">Select Contributor</option>`;
		for (let i = 0; i < contributors.length; i++) {
			HTML += `<option value="${contributors[i]['user_id']}">${escapeHtml(contributors[i]['contributor_name'])}</option>`;
		}
		select.html(HTML);

		hidePlaceholderOption(select);
		select.selectpicker('refresh');

		$('#replacement_contributor_info').text(contributors.length === 0
			? 'No other contributor is mapped to this location.'
			: contributors.length + ' contributor(s) mapped to the same location.');

		// Nothing to confirm when there is no one to replace the contributor with, the
		// checkbox is cleared so a tick does not carry over to the next contributor
		$('#deactivate_old_contributor').prop('checked', false);
		$('#replacement_confirm').css('display', contributors.length === 0 ? 'none' : 'block');
		toggleReplaceButton();
	}

	// The endpoints send a "Select Contributor" placeholder. It stays as the empty value
	// the page checks for, but disabling it keeps the searchable list from offering it
	// as though it were a contributor, data-hide-disabled drops it from the list.
	function hidePlaceholderOption(select){
		select.find('option[value=""]').prop('disabled', true);
		select.val('');
	}

	// Put the contributor options in place, sorted by name, and refresh the searchable dropdown
	function setContributorOptions(html){
		let select = $('#contributor_id');
		select.html(html);

		let options = select.find('option').get();
		options.sort(function(a, b){
			// keep the placeholder on top so it stays the selected empty value
			if(a.value === '') return -1;
			if(b.value === '') return 1;
			return $(a).text().trim().toLowerCase().localeCompare($(b).text().trim().toLowerCase());
		});
		select.append(options);

		hidePlaceholderOption(select);
		select.selectpicker('refresh');
		toggleSubmitButton();
	}

	// Submit stays disabled until both a country and a contributor are selected
	function toggleSubmitButton(){
		let enabled = $('#country_id').val() != '' && $('#contributor_id').val() != '';
		$('.get_data').prop("disabled", !enabled);
		$('.get_data').css("background-color", enabled ? "rgb(111, 27, 40)" : "rgb(147, 148, 150)");
	}

	$('#contributor_id').on('change', function(){
		toggleSubmitButton();
	});

	// Escape a value before it is placed inside the table markup
	function escapeHtml(value){
		if(value === null || value === undefined || value === '') return 'N/A';
		return $('<div>').text(value).html();
	}

	// Escape a value before it is placed inside a double quoted attribute. An empty
	// value stays empty so the checkbox it builds is skipped when the ticks are read.
	function escAttr(value){
		if(value === null || value === undefined) return '';
		return String(value).replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
	}

	// Show the mapped location as labelled fields, a contributor can hold more than one
	function buildLocationInfo(locations){
		if(locations.length === 0){
			return `<h5 class="text-danger mb-0">No location mapped to this contributor</h5>`;
		}

		let HTML = '';
		for (let i = 0; i < locations.length; i++) {
			const location = locations[i];

			HTML += `<div class="row${i > 0 ? ' border-top pt-3 mt-3' : ''}">`;
			HTML += locationField('Country', location.country_name);
			HTML += locationField('Location Type', location.location_type);
			HTML += locationField('UAI', location.uai_name);
			HTML += locationField('Sub Location', location.sub_location_name);
			HTML += locationField('Cluster', location.cluster_name);
			HTML += `</div>`;
		}

		return HTML;
	}

	function locationField(label, value){
		return `<div class="col-sm-12 col-md-6 col-lg-2">`
			+ `<label class="label-text mb-1">${label}</label>`
			+ `<p class="mb-0">${escapeHtml(value)}</p>`
			+ `</div>`;
	}

	// Build the rows of a result table, values are read in the order of the given fields
	// A field listed in formatters builds its own cell instead of being escaped, and
	// rowClass marks the row itself, which is how a deleted record is dimmed.
	// checkbox, when given as { group: '<name>', valueField: '<field>' }, adds a
	// leading column of row checkboxes so only the ticked records are moved on replace.
	function buildTableRows(records, fields, formatters, rowClass, checkbox){
		let lead = checkbox ? 2 : 1;   // No column, plus the checkbox column when asked for
		if(records.length === 0){
			return `<tr><td class="nodata text-center" colspan="${fields.length + lead}"><h5 class="text-danger">No Data Found</h5></td></tr>`;
		}

		formatters = formatters || {};

		let HTML = '';
		for (let i = 0; i < records.length; i++) {
			HTML += `<tr class="${rowClass ? rowClass(records[i]) : ''}">`;
			if(checkbox){
				let value = escAttr(records[i][checkbox.valueField]);
				HTML += `<td class="text-center"><input type="checkbox" class="row-check row-check-${checkbox.group}" value="${value}" checked></td>`;
			}
			HTML += `<td>${i + 1}</td>`;
			for (let f = 0; f < fields.length; f++) {
				let field = fields[f];
				HTML += `<td>${formatters[field] ? formatters[field](records[i], i) : escapeHtml(records[i][field])}</td>`;
			}
			HTML += `</tr>`;
		}

		return HTML;
	}

	// The data_id / market_id values of the records ticked in a table
	function checkedIds(group){
		let ids = [];
		$('.row-check-' + group + ':checked').each(function(){
			let value = $(this).val();
			if(value !== ''){
				ids.push(value);
			}
		});
		return ids;
	}

	// How many records the table rendered, tells a table with nothing ticked apart
	// from one that simply has no records
	function renderedIdCount(group){
		return $('.row-check-' + group).length;
	}

	// A table header tick box turns every row of its table on or off
	$(document).on('change', '.check-all', function(){
		$('.row-check-' + $(this).data('target')).prop('checked', this.checked);
	});

	// The header tick box only stays ticked while every row under it is ticked
	$(document).on('change', '.row-check', function(){
		let group = (String($(this).attr('class')).match(/row-check-(\S+)/) || [])[1];
		if(!group){
			return;
		}
		let rows = $('.row-check-' + group);
		$('.check-all[data-target="' + group + '"]').prop('checked', rows.length > 0 && rows.length === rows.filter(':checked').length);
	});

	// Labels of the record status columns, an unknown value is shown as it is
	var verifiedStatusLabels = {
		1: { text: 'Submitted', badge: 'badge-warning' },
		2: { text: 'Approved', badge: 'badge-success' },
		3: { text: 'Rejected', badge: 'badge-danger' }
	};

	// Read a coded value through its label list and show it as a coloured badge
	function labelCell(labels, value){
		if(value === null || value === undefined || value === ''){
			return 'N/A';
		}
		let label = labels[value];
		if(!label){   // A code that is not mapped is shown as it is
			return escapeHtml(value);
		}
		return `<span class="badge ${label.badge}">${escapeHtml(label.text)}</span>`;
	}

	// Records of the current result, kept so the drilldown can read their breakdown.
	// A group holds the records themselves and how the popup should title them.
	var taskRecords = {
		household: { records: [], title: 'Household Task', subject: 'HHID', field: 'hhid' },
		pasture: { records: [], title: 'Pasture Task', subject: 'Pasture', field: 'pasture_name' },
		market: { records: [], title: 'Market Task', subject: 'Market', field: 'market_name' }
	};

	// The result cards only refresh on Submit, so the moment a filter changes the data
	// on screen no longer matches the filters. Everything below the filter card is
	// cleared until Submit is pressed again.
	function clearReplacementResults(){
		$('#locationCard, #taskCard, #respondentCard, #marketCard, #pastureCard, #otherContributorCard').css('display', 'none');
		$('#location_info, #task_body, #respondent_body, #market_body, #pasture_body').empty();
		$('#current_contributor_name').text('');
		$('#replacement_contributor_info').text('');
		$('#replacement_confirm').css('display', 'none');
		$('#deactivate_old_contributor').prop('checked', false);

		let replacement = $('#replacement_contributor_id');
		replacement.html('<option value="">Select Contributor</option>');
		hidePlaceholderOption(replacement);
		replacement.selectpicker('refresh');

		taskRecords.household.records = [];
		taskRecords.pasture.records = [];
		taskRecords.market.records = [];

		toggleReplaceButton();
	}

	// Any filter change drops the stale result cards
	$('#country_id, #uai_id, #sub_location_id, #cluster_id, #contributor_id').on('change', function(){
		clearReplacementResults();
	});

	// A task count opens a drilldown of the surveys it is made up of
	function taskCell(group, record, index){
		let total = record['task_total'] ? record['task_total'] : 0;
		if(total == 0){
			return '0';
		}
		return `<a href="javascript:void(0);" class="text-primary" onclick="openTaskPopup('${group}', ${index});">${total}</a>`;
	}

	// A zero stays plain so the badges only draw attention to counts that exist
	function countCell(count, badgeClass){
		count = count ? count : 0;

		return count > 0 ? `<span class="badge ${badgeClass}">${count}</span>` : `0`;
	}

	// Show how many records the household or pasture has in each survey
	function openTaskPopup(group, index){
		let holder = taskRecords[group];
		let record = holder ? holder.records[index] : null;
		if(!record){
			return false;
		}

		let breakdown = record['task_breakdown'] || [];
		let HTML = '';
		for (let i = 0; i < breakdown.length; i++) {
			HTML += `<tr>`;
			HTML += `<td>${i + 1}</td>`;
			HTML += `<td>${escapeHtml(breakdown[i]['survey_name'])}</td>`;
			HTML += `<td class="text-center">${escapeHtml(breakdown[i]['task_count'])}</td>`;
			HTML += `<td class="text-center">${countCell(breakdown[i]['submitted'], 'badge-warning')}</td>`;
			HTML += `<td class="text-center">${countCell(breakdown[i]['approved'], 'badge-success')}</td>`;
			HTML += `<td class="text-center">${countCell(breakdown[i]['rejected'], 'badge-danger')}</td>`;
			HTML += `</tr>`;
		}
		if(HTML == ''){
			HTML = `<tr><td class="nodata text-center" colspan="6"><h5 class="text-danger">No Data Found</h5></td></tr>`;
		}

		$('#task_modal_title').text(holder.title);
		$('#task_modal_subject').text(holder.subject);
		$('#task_modal_value').text(record[holder.field] ? record[holder.field] : 'N/A');
		$('#task_modal_total').text(record['task_total'] ? record['task_total'] : 0);
		$('#task_modal_body').html(HTML);
		$('#TaskModal').modal('show');
	}

	// Get the household profiles and transect pastures added by the selected contributor
	$('.get_data').on('click', function(event){
		event.preventDefault();

		let contributor_id = $('#contributor_id').val();

		if(!contributor_id || contributor_id == ''){
			$.toast({
				heading: 'Error!',
				text: 'Please select a contributor to get the registered details.',
				icon: 'error'
			});
			return false;
		}

		$('.get_data').prop('disabled', true).html('Please Wait...');
		$.ajax({
			url: '<?php echo base_url(); ?>users/get_replacement_details',
			type: 'POST',
			dataType: 'json',
			data: { contributor_id: contributor_id },
			complete: function(){
				$('.get_data').html('Submit');
				toggleSubmitButton();
			},
			error: function(){
				$.toast({
					heading: 'Network Error!',
					text: 'Could not establish connection to server. Please refresh the page and try again.',
					icon: 'error'
				});
			},
			success: function(response){
				// If session error exists
				if(response.session_err == 1){
					$.toast({
						heading: 'Session Error!',
						text: response.msg,
						icon: 'error'
					});
					return false;
				}

				if(response.status == 0){
					$.toast({
						heading: 'Error!',
						text: response.msg,
						icon: 'error'
					});
					return false;
				}

				let locations = response.locations || [];
				let respondents = response.respondents || [];
				let pastures = response.pastures || [];
				let markets = response.markets || [];
				let tasks = response.tasks || [];

				$('#location_info').html(buildLocationInfo(locations));
				$('#locationCard').css('display', 'block');

				// the name as it reads in the filter above, no need to fetch it again
				$('#current_contributor_name').text($('#contributor_id option:selected').text().trim());

				setReplacementContributors(response.other_contributors || []);
				$('#otherContributorCard').css('display', 'block');

				taskRecords.household.records = respondents;
				taskRecords.pasture.records = pastures;
				taskRecords.market.records = markets;

				$('#respondent_body').html(buildTableRows(respondents, ['hhid', 'respondent_name', 'mobile_number', 'uai_name', 'sub_location_name', 'cluster_name', 'added_datetime', 'pa_verified_status', 'task_total'], {
					pa_verified_status: function(record){ return labelCell(verifiedStatusLabels, record['pa_verified_status']); },
					task_total: function(record, index){ return taskCell('household', record, index); }
				}, function(record){ return record['status'] == 0 ? 'deleted_row' : ''; }, { group: 'household', valueField: 'data_id' }));
				$('#respondentCard').css('display', 'block');

				$('#pasture_body').html(buildTableRows(pastures, ['pasture_type', 'pasture_name', 'pasture_hhid', 'uai_name', 'sub_location_name', 'cluster_name', 'added_datetime', 'pa_verified_status', 'task_total'], {
					pa_verified_status: function(record){ return labelCell(verifiedStatusLabels, record['pa_verified_status']); },
					task_total: function(record, index){ return taskCell('pasture', record, index); }
				}, null, { group: 'pasture', valueField: 'data_id' }));
				$('#pastureCard').css('display', 'block');

				$('#market_body').html(buildTableRows(markets, ['market_name', 'task_total'], {
					task_total: function(record, index){ return taskCell('market', record, index); }
				}, null, { group: 'market', valueField: 'market_id' }));
				$('#marketCard').css('display', 'block');

				$('#task_body').html(buildTableRows(tasks, ['task_name', 'task_type', 'country_name', 'cluster_name', 'uai_name', 'sub_location_name', 'market_name', 'start_date', 'end_date']));
				$('#taskCard').css('display', 'block');
			}
		});
	});

	$('.reset').on('click', function(){
		location.reload();
	});

	$('#country_id').on('change', function(){
		var country_id = $(this).val();
		if(country_id != '')
		{
			$.ajax('<?=base_url()?>reports/getClusterByCountry', {
				type: 'POST',  // http method
				data: { country_id: country_id },  // data to submit
				success: function (data) {
					$('#cluster_id').html(data);
				}
			});

			$.ajax('<?=base_url()?>reports/getUaiByCountry', {
				type: 'POST',  // http method
				data: { country_id: country_id },  // data to submit
				success: function (data) {
					$('#uai_id').html(data);
				}
			});

			if(loginrole == 1){
				//get contributor List
				$.ajax('<?=base_url()?>reports/getContributorByCountry', {
					type: 'POST',  // http method
					data: { country_id: country_id },  // data to submit
					success: function (data) {
						setContributorOptions(data);
						toggleSubmitButton();
					}
				});
			}
			$('#sub_location_id').html('<option value="">Select Sub Location</option>');
		}else{
			$('#cluster_id').html('<option value="">Select Cluster</option>');
			$('#uai_id').html('<option value="">Select UAI</option>');
			$('#sub_location_id').html('<option value="">Select Sub Location</option>');
			setContributorOptions('<option value="">Select Contributor</option>');
		}
		toggleSubmitButton();
	});

	$('#cluster_id').on('change', function(){
		var cluster_id = $(this).val();
		if(cluster_id != '')
		{
			$.ajax('<?=base_url()?>reports/getContributerByCluster', {
				type: 'POST',  // http method
				data: { cluster_id: cluster_id },  // data to submit
				success: function (data) {
					setContributorOptions(data);
					$('#uai_id').html('<option value="">Select UAI</option>');
					$('#sub_location_id').html('<option value="">Select Sub Location</option>');
					toggleSubmitButton();
				}
			});
		}
		else{
			$('#country_id').trigger('change');
			var country_id = $('#country_id').val();
			$.ajax('<?=base_url()?>reports/getUaiByCountry', {
				type: 'POST',  // http method
				data: { country_id: country_id },  // data to submit
				success: function (data) {
					$('#uai_id').html(data);
				}
			});
			setContributorOptions('<option value="">Select Contributor</option>');
		}
		toggleSubmitButton();
	});

	$('#uai_id').on('change', function(){
		var uai_id = $(this).val();
		if(uai_id != '')
		{
			$.ajax('<?=base_url()?>reports/getSubLocationByUai', {
				type: 'POST',  // http method
				data: { uai_id: uai_id },  // data to submit
				success: function (data) {
					$('#sub_location_id').html(data);
					$('#cluster_id').html('<option value="">Select Cluster</option>');
				}
			});
			if(loginrole == 1){
				//get contributor List
				$.ajax('<?=base_url()?>reports/getContributorByUAI', {
					type: 'POST',  // http method
					data: { uai_id: uai_id },  // data to submit
					success: function (data) {
						setContributorOptions(data);
						toggleSubmitButton();
					}
				});
			}
		}
		else{
			$('#country_id').trigger('change');
			var country_id = $('#country_id').val();
			$.ajax('<?=base_url()?>reports/getClusterByCountry', {
				type: 'POST',  // http method
				data: { country_id: country_id },  // data to submit
				success: function (data) {
					$('#cluster_id').html(data);
				}
			});
			$('#sub_location_id').html('<option value="">Select Sub Location</option>');
			setContributorOptions('<option value="">Select Contributor</option>');
		}
		toggleSubmitButton();
	});

	$('#sub_location_id').on('change', function(){
		var sub_location_id = $(this).val();
		if(sub_location_id != '')
		{
			$.ajax('<?=base_url()?>reports/getContributorBySubLocation', {
				type: 'POST',  // http method
				data: { sub_location_id: sub_location_id },  // data to submit
				success: function (data) {
					setContributorOptions(data);
					$('#cluster_id').html('<option value="">Select Cluster</option>');
					toggleSubmitButton();
				}
			});
		}
		else{
			setContributorOptions('<option value="">Select Contributor</option>');
		}
		toggleSubmitButton();
	});
</script>
