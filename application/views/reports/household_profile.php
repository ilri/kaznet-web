<link rel="stylesheet" href="<?php echo base_url(); ?>include/css/jquery.toast.min.css" />
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.3.1/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.3.0/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.3.0/dist/MarkerCluster.Default.css" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10.15.5/dist/sweetalert2.min.css">
<link href="<?php echo base_url(); ?>include/assets/css/bootstrap-select.min.css" rel="stylesheet" />
<style>
	.hidden{
		display: none;
	}
	/* map that plots the records of the tab it sits in */
	.record-map{
		height: 420px;
		width: 100%;
	}
    /* pagination css start*/
	.dataTables_info{
		display: none;
	}
	.submited_pagination{
		display: flex;
		margin-bottom: 0px;
		justify-content: end;
		align-items: center;
		background-color: #D3E7DD;
	}
	.p1{
		padding: 10px 10px;
	}
	.s1{
		height: 33px;
    	border-radius: 5px;
    	text-align: center;
	}
	.text-danger{
		font-size: 14px;
	}
	/* pagination css end*/
    /*Loader css Added here */
	.imagediv_load {
		position: relative;
	}

	.loaders {
		margin: 0 auto;
		z-index: 10000;

	}

	.loaders img {
		-webkit-animation: rotation 2s infinite linear;
	}

	.loader-height {
		height: 450px;
	}

	.rotate {
		animation: rotation 2s infinite linear;
	}

	@keyframes rotation {
		from {
			transform: rotate(0deg);
		}

		to {
			transform: rotate(360deg);
		}
	}

	#mapview{
		margin-bottom: 30px;
	}

	.input_place {
		position: sticky;
		width: 450px;
		left: 7px;
		top: -6px;
	}
	.input_place input{
		border: 1px solid !important;
	}
	.search_icon{
		position: absolute;
		top: 9px;
		right: 9px;
		padding: 8px 13px;
		cursor: pointer;
		background-color: green;
		border-radius: 0 3px 3px 0;
	}
	.disabledTab{
		pointer-events: none;
	}
	.swal2-select {
		min-width: 50%;
		max-width: 100%;
		padding: 0.375em 0.625em;
		background: inherit;
		color: inherit;
		font-size: 14px !important;
	}
	.mt-10{
		margin-top:10px;
	}

	.export_align{
		text-align: right !important;
	}
	#export_sub{
		background-color: rgb(111, 27, 40);
		color:#fff;
	}
	#export_sub:hover{
		/* background-color: rgb(111, 27, 40); */
		color:#fff;
	}
   
</style>
   <div class="container-fluid">
        <div class="row">
			<?php $survey_name = "Household profile"; ?>
            <div class="col-sm-12 col-md-12 col-lg-12 ">
                <nav>
                    <ol class="breadcrumb mb-0 bg-transparent">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="#">Survey Data</a></li>
                        <li class="breadcrumb-item active"><?php echo($survey_name); ?></li>
                    </ol>
                </nav>
            </div>
            <div class="col-sm-12 col-md-12 col-lg-12">
                <div class="card border-0">
                    <div class="card-body">
                        <h4 class="title"><?php echo($survey_name); ?></h4>
                        <div class="row">
                            <div class="col-sm-12 col-md-10 col-lg-10">
                                <div class="row">
                                    <div class="col-sm-12 col-md-6 col-lg-3">
                                        <div class="form-group my-3">
                                            <label for="" class="label-text">Country<span class="text-danger"> *</span></label>
                                            <select class="form-control" id="country_id" name="country_id">
                                                <option value="">Select Country</option>
                                                <?php 
                                                foreach($lkp_country as $key => $cvalue){ ?>
                                                    <option value="<?=$cvalue['country_id'];?>"><?=$cvalue['name'];?></option>
                                               <?php  } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-lg-3">
                                        <div class="form-group my-3">
                                            <label for="" class="label-text">UAI<?php $loginrole = $this->session->userdata('role');
												if($loginrole!=1){
													?>
													<span class="text-danger"> * </span>
												<?php }?></label>
                                            <select class="form-control" id="uai_id" name="uai_id">
                                                <option value="">Select UAI</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-lg-3">
                                        <div class="form-group my-3">
                                            <label for="" class="label-text" >Sub Location</label>
                                            <select class="form-control" id="sub_location_id" name="sub_location_id">
                                                <option value="">Select Sub Location</option>
                                            </select>
                                        </div>
                                    </div>
									<div class="col-sm-12 col-md-6 col-lg-3">
                                        <div class="form-group my-3">
                                            <label for="" class="label-text">Cluster<?php 
												if($loginrole!=1){
													?>
												<span class="text-danger"> * </span>
												<?php }?></label>
                                            <select class="form-control" id="cluster_id" name="cluster_id">
                                                <option value="">Select Cluster</option>
                                                <!-- <?php 
                                                foreach($lkp_cluster as $key => $clvalue){ ?>
                                                    <option value="<?=$clvalue['cluster_id'];?>"><?=$clvalue['name'];?></option>
                                               <?php  } ?> -->
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-lg-3">
                                        <div class="form-group my-3">
                                            <label for="" class="label-text" >Contributor</label>
                                            <select class="form-control selectpicker" id="contributor_id" name="contributor_id" data-live-search="true" data-width="100%" data-hide-disabled="true">
                                                <option value="">Select Contributor</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-lg-3">
                                        <div class="form-group my-3">
                                            <label for="" class="label-text">Respondent</label>
                                            <select class="form-control" id="respondent_id" name="respondent_id">
                                                <option value="">Select Respondent</option>
                                            </select>
                                        </div>
                                    </div>
									<div class="col-sm-12 col-md-6 col-lg-3">
                                        <div class="form-group my-3">
                                            <label for="" class="label-text">Survey Start Date</label>
                                            <input type="date" name="start_date_vsd" id="txtFromDate" class="form-control" placeholder="Date" />
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 col-lg-3">
                                        <div class="form-group my-3">
                                        <label for="" class="label-text">Survey End Date</label>
                                        <input type="date" name="end_date_vsd" id="txtToDate" class="form-control" placeholder="Date" />
                                        </div>
                                    </div>
                                </div>
                            </div>
							<div class="col-sm-12 col-md-2 col-lg-2 text-center" style="margin-top: 0px;display:grid;">
								<button type="reset" class="btn btn-reset-active text-white mt-46px reset">Reset</button>
								<button class="btn btn-submit-active text-white mt-55px get_data" disabled style="margin-top: 50px !important;background-color:gray">Submit</button>
							</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-12 col-md-12 col-lg-12 text-right my-3 hidden">
                <div class="nav nav-tabs border-0 justify-content-end" id="myTab" role="tablist">
                    <button type="button" class="btn btn-secondary active left" id="dataview-tab"
                        data-toggle="tab" data-target="#dataview" type="button" role="tab"
                        aria-controls="dataview" aria-selected="false"><img
                            src="<?php echo base_url(); ?>include/assets/images/data-view.svg"> Data View</button>
                    <button type="button" class="btn btn-secondary right" id="mapview-tab" data-toggle="tab"
                        data-target="#mapview" type="button" role="tab" aria-controls="mapview"
                        aria-selected="true"><img src="<?php echo base_url(); ?>include/assets/images/map-view.svg"> Map View</button>
                    
                </div>
            </div>

            <div class="col-sm-12 col-md-12 col-lg-12">
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade" id="mapview" role="tabpanel" aria-labelledby="mapview-tab">
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <div id="map"></div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade show active" id="dataview" role="tabpanel"
                        aria-labelledby="dataview-tab">
                        <div class="row">
                            <div class="col-sm-10 col-md-10 col-lg-10 mb-3">
                                <ul class="nav nav-tabs border-bottom-0 bg-transparent" id="dataTabId"
                                    role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active disabledTab" id="Submitted-tab" data-toggle="tab"
                                            data-target="#Submitted" type="button" role="tab"
                                            aria-controls="Submitted" aria-selected="false">Submitted</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link disabledTab" id="Approved-tab" data-toggle="tab"
                                            data-target="#Approved" type="button" role="tab"
                                            aria-controls="Approved" aria-selected="true">Approved</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link disabledTab" id="Rejected-tab" data-toggle="tab"
                                            data-target="#Rejected" type="button" role="tab"
                                            aria-controls="Rejected" aria-selected="false">Rejected</button>
                                    </li>
                                </ul>
                            </div>
							<div class="col-md-2 export_align">
								<button type="button" class="btn btn-sm hidden"  id="export_sub" onclick="exportXcel()">Export data</button>
							</div>
                            <div class="col-sm-12 col-md-12 col-lg-12">
                                <div class="tab-content" id="myTabContent">
									<div class="tab-pane fade show active" id="Submitted" role="tabpanel"
									aria-labelledby="Submitted-tab">
									<?php echo form_open('', array('id' => 'moderateVerifyDataForm')); ?>
										<ul class="nav nav-tabs border-bottom-0 bg-transparent hidden" id="submited_view_tabs" role="tablist">
											<li class="nav-item" role="presentation">
												<button class="nav-link active" data-toggle="tab" data-target="#SubmittedTable" type="button" role="tab">Tabular View</button>
											</li>
											<li class="nav-item" role="presentation">
												<button class="nav-link" data-toggle="tab" data-target="#SubmittedMap" type="button" role="tab" onclick="showRecordsMap('submited');">Map View</button>
											</li>
										</ul>
										<div class="tab-content">
										<div class="tab-pane fade show active" id="SubmittedTable" role="tabpanel">
										<div class="text-right mt-2 mb-2 pr-3 d-flex justify-content-between">
											<div class="input_place p-2 hidden" id="text_submit_search">
												<div class="ml-auto">
												<input type="text" id="user_submit_search" class="search form-control submited_search" placeholder="(Search on Name, Phone Number)">
												<span class="search_icon" onClick="searchSumitedFilter();"><i class="fa fa-search text-white"></i></span>
												</div>
											</div>
											<!-- <button type="button" class="btn btn-sm btn-primary hidden"  id="export_sub" onclick="exportXcel()">Export data</button> -->
											<div class="mt-10">
											<?php if ($this->session->userdata('role') == 6) {?>
												<button type="button" class="btn btn-sm btn-success verify hidden ml-2" data-status="2">Approve</button>
												<button type="button" class="btn btn-sm btn-danger verify hidden" data-status="3">Reject</button>
												<!-- <button type="button" class="btn btn-sm btn-danger delete hidden ml-2" data-status="delete">Delete</button> -->
											<?php } ?>
											</div>
										</div>
                                        <div class="table-responsive" style="height:600px;">
											<div class="loaders" id="info_data">
												<div class="d-flex flex-column align-items-center justify-content-center loader-height" >
													<p class="text-color"><strong> Please select the Location in Filters to view data</strong></p>
												</div>
											</div>
                                            <table class="table table-striped" style="width:100%">
                                                <thead class="bg-dataTable" id="submited_head">
                                                </thead>
                                                <tbody id="submited_body">
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="submited_pagination" id="submited_pagination"></div>
										</div>
										<div class="tab-pane fade" id="SubmittedMap" role="tabpanel">
											<small class="text-muted" id="submited_map_info"></small>
											<div id="submited_map" class="record-map"></div>
										</div>
										</div>
									<?php echo form_close(); ?>
                                    </div>
                                    <div class="tab-pane fade " id="Approved" role="tabpanel"
                                        aria-labelledby="Approved-tab">
										<ul class="nav nav-tabs border-bottom-0 bg-transparent hidden" id="approved_view_tabs" role="tablist">
											<li class="nav-item" role="presentation">
												<button class="nav-link active" data-toggle="tab" data-target="#ApprovedTable" type="button" role="tab">Tabular View</button>
											</li>
											<li class="nav-item" role="presentation">
												<button class="nav-link" data-toggle="tab" data-target="#ApprovedMap" type="button" role="tab" onclick="showRecordsMap('approved');">Map View</button>
											</li>
										</ul>
										<div class="tab-content">
										<div class="tab-pane fade show active" id="ApprovedTable" role="tabpanel">
										<div class="text-right mt-2 mb-2 pr-3 d-flex justify-content-between">
											<span class="p-2 input_place hidden" id="text_approved_search">
												<div class="ml-auto">
												<input type="text" id="user_approved_search" class="search form-control approved_search" placeholder=" (Search on Name, Phone Number) ">
												<span class="search_icon" onClick="searchApprovedFilter();"><i class="fa fa-search text-white"></i></span>
												</div>
											</span>
											<!-- <button type="button" class="btn btn-sm btn-primary" id="export_ap" onclick="approvedeExportXcel()">Export data</button> -->
										</div>
                                        <div class="table-responsive" style="height:345px;">
                                            <table class="table table-striped" style="width:100%">
                                                <thead class="bg-dataTable" id="approved_head"></thead>
                                                <tbody id="approved_body"></tbody>
                                            </table>
                                        </div>
                                        <div id="approved_pagination" class="submited_pagination"></div>
										</div>
										<div class="tab-pane fade" id="ApprovedMap" role="tabpanel">
											<small class="text-muted" id="approved_map_info"></small>
											<div id="approved_map" class="record-map"></div>
										</div>
										</div>
                                    </div>
                                    <div class="tab-pane fade" id="Rejected" role="tabpanel"
                                        aria-labelledby="Rejected-tab">
										<ul class="nav nav-tabs border-bottom-0 bg-transparent hidden" id="rejected_view_tabs" role="tablist">
											<li class="nav-item" role="presentation">
												<button class="nav-link active" data-toggle="tab" data-target="#RejectedTable" type="button" role="tab">Tabular View</button>
											</li>
											<li class="nav-item" role="presentation">
												<button class="nav-link" data-toggle="tab" data-target="#RejectedMap" type="button" role="tab" onclick="showRecordsMap('rejected');">Map View</button>
											</li>
										</ul>
										<div class="tab-content">
										<div class="tab-pane fade show active" id="RejectedTable" role="tabpanel">
										<div class="text-right mt-2 mb-2 pr-3 d-flex justify-content-between">
											<div class="input_place p-2 hidden" id="text_rejected_search">
												<div class="ml-auto">
												<input type="text" id="user_rejected_search" class="search form-control rejected_search" placeholder="(Search on Name, Phone Number)">
												<span class="search_icon" onClick="searchRejectedFilter();"><i class="fa fa-search text-white"></i></span>
												</div>
											</div>
											<!-- <button type="button" class="btn btn-sm btn-primary hidden" id="export_rej" onclick="rejectedExportXcel()">Export data</button> -->
										</div>
                                        <div class="table-responsive" style="height:345px;">
                                            <table class="table table-striped" style="width:100%">
                                                <thead class="bg-dataTable" id="rejected_head"></thead>
                                                <tbody id="rejected_body"></tbody>
                                            </table>
                                        </div>
                                        <div id="rejected_pagination" class="submited_pagination"></div>
										</div>
										<div class="tab-pane fade" id="RejectedMap" role="tabpanel">
											<small class="text-muted" id="rejected_map_info"></small>
											<div id="rejected_map" class="record-map"></div>
										</div>
										</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Shows the recorded location of a single household record on the map -->
<div class="modal" id="MapModal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<!-- Modal Header -->
			<div class="modal-header">
				<h6 class="modal-title">Record Location</h6>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>
			<!-- Modal body -->
			<div class="modal-body">
				<div id="map_element" style="height: 450px; width: 100%;"></div>
				<div class="d-flex justify-content-between align-items-center mt-2">
					<small id="map_coordinates" class="text-muted"></small>
					<a id="map_google_link" href="#" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary">Open in Google Maps</a>
				</div>
			</div>
		</div>
	</div>
</div>
<script src="<?php echo base_url(); ?>include/js/pagination.js"></script>
<script src="<?php echo base_url(); ?>include/js/bootstrap.min.js" ></script>

<script>
    // $(function() {
	// 	$('.get_data').trigger('click');
	// });
	$(document).ready(function(){
        $("#txtFromDate").datepicker({
			numberOfMonths: 2,
			maxDate: new Date(),
            // onSelect: function(selected) {
            // $("#txtToDate").datepicker("option","minDate", selected)
            // }
			onSelect: function(selectedDate) {
				var endDate = $("#txtToDate");
				endDate.datepicker("option", "minDate", selectedDate);
			}
        });
        $("#txtToDate").datepicker({ 
			numberOfMonths: 2,
			maxDate: new Date(),
            // onSelect: function(selected) {
            // $("#txtFromDate").datepicker("option","maxDate", selected)
            // }
			onSelect: function(selectedDate) {
				var startDate = $("#txtFromDate");
				startDate.datepicker("option", "maxDate", selectedDate);
			}
        });  
    });
	$('.get_data').on('click', function(){
		let tabId = $("#dataTabId .active").attr("id");
		switch (tabId) {
			case 'Submitted-tab':
				getSubmitedDataView();
				break;
			case 'Approved-tab':
				getAprovedDataView();
				break;
			case 'Rejected-tab':
				getRejectedDataView();
				break;
		
			default:
				break;
		}
	})

	$('#Submitted-tab').on('click', function(){
		getSubmitedDataView();
	})
	$('#Approved-tab').on('click', function(){
		getAprovedDataView();
	})
	$('#Rejected-tab').on('click', function(){
		getRejectedDataView();
	})
    function getSubmitedDataView(pageNo =1, recordperpage = 100, search_input = null){
		
		var country_id = $('select[name="country_id"]').val();
		var uai_id = $('select[name="uai_id"]').val();
		var sub_location_id = $('select[name="sub_location_id"]').val();
		var cluster_id = $('select[name="cluster_id"]').val();
		var contributor_id = $('select[name="contributor_id"]').val();
		var respondent_id = $('select[name="respondent_id"]').val();
		var start_date=$('input[name="start_date_vsd"]').val();
        var end_date=$('input[name="end_date_vsd"]').val();
		// var survey_id = <?php echo $this->uri->segment(3); ?>;
		
		
		var query_data = {
			country_id: country_id,
			uai_id: uai_id,
			sub_location_id: sub_location_id,
			cluster_id: cluster_id,
			contributor_id: contributor_id,
			respondent_id: respondent_id,
			start_date : start_date,
            end_date : end_date,
			pagination:{pageNo,recordperpage},
			search: {
				search_input
			},
			pa_verified_status:1
		};
		$("#info_data").css("display","none");
		var imageLoader = `<div class="loaders">
				<div class="d-flex flex-column align-items-center justify-content-center loader-height" >
					<img class="map_icon" src="<?php echo base_url(); ?>include/img/Loader_new.svg" alt="loader">
					<p class="text-color"><strong> Loading...</strong></p>
				</div>
			</div>`;
		$('#submited_body').html(imageLoader);
		$.ajax({
			url: "<?php echo base_url(); ?>reports/get_submited_household_data",
			data: query_data,
			type: "POST",
			dataType: "JSON",
			error: function() {
				$('#submited_body').html('<h4 class="text-center">No Data Found</h4>');
			},
			success: function(response) {
				if (response.status == 0) {
					$.toast({
						heading: 'Error!',
						text: response.msg,
						icon: 'error'
					});
					$('#submited_body').html('<h4 class="text-center">No data Found</h4>');
					return false;
				}
				$('#text_submit_search').removeClass('hidden');
				// $('#aprove_all_btn').removeClass('hidden');
				$('#export_sub').removeClass('hidden');
				$('#submited_view_tabs').removeClass('hidden');
				var role = response.user_role;
				var fields = response.fields;
				var submitedData = response.submited_data;
				setMapRecords("submited", submitedData);
				var lkp_country = response.lkp_country;
				var lkp_cluster = response.lkp_cluster;
				var lkp_uai = response.lkp_uai;
				var lkp_sub_location = response.lkp_sub_location;
				var lkp_location_type = response.lkp_location_type;
				var lkp_animal_type_lactating = response.lkp_animal_type_lactating;
				var respondent_name = response.respondent_name;
				// var cluster_admin = response.cluster_admin;
				var lkp_education_level = response.lkp_education_level;
				var lkp_occupation = response.lkp_occupation;
				var lkp_market = response.lkp_market;
				var lkp_transport_means = response.lkp_transport_means;
				var lkp_group = response.lkp_group;
				var lkp_issues_imapct_on_household = response.lkp_issues_imapct_on_household;

				var td_count = 0;
				var tableHead = `<tr style="position: sticky;top: -1px;background: #000;background:black;">`;
				if ((role == 6)) {
					tableHead += `<th class="text-left" nowrap><input type="checkbox" class="checkall_sub"></th>`;
				}
				tableHead += `<th>S.No.</th>`;
				if (role == 6) {
					tableHead += `<th>Cluster Admin Verify</th>`;
				}else{
					tableHead += `<th>Cluster Admin Verify</th>`;
				}
				tableHead += `<th nowrap>Contributor</th>`;
				tableHead += `<th nowrap>Country</th>`;
				tableHead += `<th nowrap>UAI</th>`;
				tableHead += `<th nowrap>Sub Location</th>`;
				tableHead += `<th nowrap>Cluster</th>`;
				tableHead += `<th nowrap>Respondent</th>`;
				tableHead += `<th nowrap>First Name</th>`;
				tableHead += `<th nowrap>Last Name</th>`;
				tableHead += `<th nowrap>Phone Number</th>`;
				tableHead += `<th nowrap>Email</th>`;
				tableHead += `<th nowrap>Date Of Birth</th>`;
				tableHead += `<th nowrap>Please enter the HHID as indicated on the roster</th>`;
				tableHead += `<th nowrap>Do you have any questions?</th>`;
				tableHead += `<th nowrap>Do you agree to participate in the study?</th>`;
				// tableHead += `<th nowrap>Select the respondent name as indicated on the roster</th>`;
				tableHead += `<th nowrap>What is the name of the household head?</th>`;
				tableHead += `<th nowrap>Is household head married?</th>`;
				tableHead += `<th nowrap> household head spouse name</th>`;
				tableHead += `<th nowrap>Dose the household head know their AGE or YEAR OF BIRTH?</th>`;
				tableHead += `<th nowrap>household head OF BIRTH?</th>`;
				tableHead += `<th nowrap>What is the age of the household head?</th>`;
				tableHead += `<th nowrap>Household head's gender?</th>`;
				tableHead += `<th nowrap>Do you gave an ID?</th>`;
				tableHead += `<th nowrap>What is your National Identification number?</th>`;
				tableHead += `<th nowrap>Do you or any member of this household own a mobile phone?</th>`;
				tableHead += `<th nowrap>What is the type of phone?</th>`;
				tableHead += `<th nowrap>What is the phone number you often use to communicate?</th>`;
				tableHead += `<th nowrap>Your Mpesa number (For any taken/paments that we may give)</th>`;
				tableHead += `<th nowrap>To whom does this number(Mpesa) belong?</th>`;
				tableHead += `<th nowrap>How many members of this household own a mobile phone?</th>`;
				tableHead += `<th nowrap>What is your highest level of education?</th>`;
				tableHead += `<th nowrap>What is your current primary occupation?</th>`;
				tableHead += `<th nowrap>Other occupation</th>`;

				tableHead += `<th nowrap>How many household members are in the age group 5-17?</th>`;
				tableHead += `<th nowrap>Of these, is there anyone suffering from disability?</th>`;
				tableHead += `<th nowrap>Of these, is there anyone suffering from chronic illness?</th>`;
				tableHead += `<th nowrap>How many household members are in the age group 18-65?</th>`;
				tableHead += `<th nowrap>Of these, is there anyone suffering from disability?</th>`;
				tableHead += `<th nowrap>Of these, is there anyone suffering from chronic illness?</th>`;
				tableHead += `<th nowrap>How many household members are 66 and above years?</th>`;
				tableHead += `<th nowrap>How many household members are below 5 years?</th>`;
				tableHead += `<th nowrap>What is the name of child number?</th>`;
				tableHead += `<th nowrap>What is sex?</th>`;
				tableHead += `<th nowrap>When was born?</th>`;
				tableHead += `<th nowrap>Age (in Months)</th>`;
				tableHead += `<th nowrap>Is child suffering from any disability?</th>`;
				tableHead += `<th nowrap>Is child suffering from any chronic illness?</th>`;
				tableHead += `<th nowrap>Crop Profile</th>`;
				tableHead += `<th nowrap>What is the main source of labour for your livestock production?</th>`;
				tableHead += `<th nowrap>What is the CLOSEST/COMMONLY used livestock market name?</th>`;
				tableHead += `<th nowrap>What is the CLOSEST/COMMONLY used livestock market (in kilometers)?</th>`;
				tableHead += `<th nowrap>What is the common means of transport to the CLOSEST/COMMONLY used livestock market?</th>`;
				tableHead += `<th nowrap>How long does it to take you to bring your livestock to the CLOSEST/COMMONLY used market (in minutes) by $ {transport_means_label}?</th>`;
				tableHead += `<th nowrap>How many Camels do you currently herd?</th>`;
				tableHead += `<th nowrap>How many cattle do you currently herd?</th>`;
				tableHead += `<th nowrap>How many goats do you currently herd?</th>`;
				tableHead += `<th nowrap>How many sheep do you currently herd?</th>`;
				tableHead += `<th nowrap>Do you ever use a satellite camp in a year?</th>`;
				tableHead += `<th nowrap>Do you ever have livestock at base camp in a year?</th>`;
				tableHead += `<th nowrap>How would you rate the current forage conditions in closter?</th>`;
				tableHead += `<th nowrap>Does any member of your household own a motorbike?</th>`;
				tableHead += `<th nowrap>Does any member of your household own a vehicle?</th>`;
				tableHead += `<th nowrap>Does any member of your household participate in any of the following social groups?</th>`;
				tableHead += `<th nowrap>Does your household practice farming?</th>`;
				tableHead += `<th nowrap>If yes, what crops do you cultivate?</th>`;
				tableHead += `<th nowrap>If yes, what crops do you cultivate? Other specify</th>`;
				tableHead += `<th nowrap>What is the size of land that your households cultivate?</th>`;
				tableHead += `<th nowrap>Which of these issues have severely impacted your household over the last 7 years?</th>`;
				
				// tableHead += `<th nowrap>Household members</th>`;
				tableHead += `<th>Latitude</th><th>Longitude</th><th nowrap>Map View</th>`;
				tableHead += `<th>Uploaded By</th><th>Uploaded Datetime</th>`;

				$('#submited_head').html(tableHead);

				$('#submited_body').html("");
				
				if(submitedData.length > 0){
					var tableBody ="";
					var count = (pageNo*recordperpage-recordperpage+1);
					for (let k = 0; k < submitedData.length; k++) {
						var data_id = submitedData[k]['data_id'];
						tableBody = `<tr class="`+data_id+` text-left" data-id="`+data_id+`">`;
						if ((role == 6)) {
							tableBody += `<td class="text-center"><input type="checkbox" name="check_sub[]" value="`+submitedData[k]['id']+`"`;
							tableBody += `</td>`;	
						}
						tableBody += `<td>`+ count++ +`</td>`;
						
						tableBody += `<td class="text-center">`;
						if(submitedData[k]['pa_verified_status'] == 1 || submitedData[k]['pa_verified_status'] == null || submitedData[k]['pa_verified_status'] == ''){
							tableBody += `<i class="fa fa-2x fa-question-circle-o text-warning" aria-hidden="true"></i>`;
						}else if(submitedData[k]['pa_verified_status'] == 2){
							tableBody += `<i class="fa fa-2x fa-check-square-o text-success" aria-hidden="true"></i>`;
						}else{
							tableBody += `<i class="fa fa-2x fa-times text-danger" aria-hidden="true"></i>`;
						}
						tableBody += `</td>`;
						// tableBody += `<td>`;
						// if(submitedData[k]['images'] != 'N/A'){
						// 	tableBody += `<a class="img_link text-primary" data-img-url="<?php echo base_url(); ?>uploads/survey/`+ submitedData[k]['images'] +`" onClick="openImgPopup(event);" href="javascript:void(0);">View Image</a>`;
						// }else{
						// 	tableBody += `N/A`;
						// }
						// tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['added_by'];
						tableBody += `</td>`;
						tableBody += `<td>`;
							for (ckey in lkp_country){
								if(lkp_country[ckey]['country_id'] == submitedData[k]['country_id']){
									tableBody += lkp_country[ckey]['name'];
								}
							}
						tableBody += `</td>`;
						tableBody += `<td>`;
						if(submitedData[k]['uai_id']){
							for (uaikey in lkp_uai){
								if(lkp_uai[uaikey]['uai_id'] == submitedData[k]['uai_id']){
									tableBody += lkp_uai[uaikey]['uai'];
								}
							}
						}else{
							tableBody +="N/A";
						}
						tableBody += `</td>`;
						tableBody += `<td>`;
						if(submitedData[k]['sub_location_id']){
							for (ikey in lkp_sub_location){
								if(lkp_sub_location[ikey]['sub_loc_id'] == submitedData[k]['sub_location_id']){
									tableBody += lkp_sub_location[ikey]['location_name'];
								}
							}
						}else{
							tableBody +="N/A";
						}
						tableBody += `</td>`;
						tableBody += `<td>`;
						if(submitedData[k]['cluster_id']){
							for (clkey in lkp_cluster){
								if(lkp_cluster[clkey]['cluster_id'] == submitedData[k]['cluster_id']){
									tableBody += lkp_cluster[clkey]['name'];
								}
							}
						}else{
							tableBody +="N/A";
						}
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['username'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['first_name'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['last_name'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['mobile_number'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['email_id'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['dob'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['hhid'];
						tableBody += `</td>`;
						// tableBody += `<td>`;
						// 		tableBody += submitedData[k]['member_5_17'];
						// tableBody += `</td>`;
						tableBody += `<td>`;
							if(submitedData[k]['do_you_have_any_questions_txt']){
									tableBody += submitedData[k]['do_you_have_any_questions_txt'];
							}else{
								tableBody += "N/A";
							}
						tableBody += `</td>`;
						tableBody += `<td>`;
							if(submitedData[k]['do_you_agree_to_participate_in_the_study']){
									tableBody += submitedData[k]['do_you_agree_to_participate_in_the_study'];
							}else{
								tableBody += "N/A";
							}
						tableBody += `</td>`;

						tableBody += `<td>`;
								tableBody += submitedData[k]['head_name'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['married'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['head_spouse_name'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['head_dob_knowledge'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['head_dob'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['head_age'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['head_gender'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['have_id'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['national_id'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['does_member_have_phone'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['phone_type'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['head_mobile_number'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['mpesa_no'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['number_belongs_to'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['total_member_have_phone'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								if(submitedData[k]['highest_education_level']){
									for (ekey in lkp_education_level){
										if(lkp_education_level[ekey]['edu_id'] == submitedData[k]['highest_education_level']){
											tableBody += lkp_education_level[ekey]['name'];
										}
									}
								}else{
									tableBody +="N/A";
								}
								// tableBody += submitedData[k]['highest_education_level'];
						tableBody += `</td>`;
						tableBody += `<td>`;
						if(submitedData[k]['current_primary_occupation']){
									for (opkey in lkp_occupation){
										if(lkp_occupation[opkey]['occu_id'] == submitedData[k]['current_primary_occupation']){
											tableBody += lkp_occupation[opkey]['name'];
										}
									}
								}else{
									tableBody +="N/A";
								}
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['other_occupation'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_5_17'];
						tableBody += `</td>`;


						tableBody += `<td>`;
								tableBody += submitedData[k]['member_5_17_disable'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_5_17_chronic'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_18_65'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_18_65_disable'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_18_65_chronic'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_above_65'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_below_5'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['child_name'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['gender'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['child_dob'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['age'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['is_child_disable'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['child_chronically_ill'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['crop_profile'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['livestock_main_source_of_labour'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['live_stock_market_name'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['distance_between_home_market'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['transport_means'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['time_taken_to_market'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['total_camel'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['total_cattle'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['total_goat'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['total_sheep'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['ever_use_satellite_in_year'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['ever_use_livestock_in_year'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['current_forage_in_cluster'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_have_motorbike'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_have_vehicle'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								if(submitedData[k]['memner_of_group']){
									// let checkedValues = (submitedData[k]['memner_of_group']).replaceAll('&#44;',',');
									let checkedValues = (submitedData[k]['memner_of_group']).split('&#44;');
									let output = '';
									for (gkey in lkp_group){
										for (var i = 0; i < checkedValues.length; i++) {
											if (checkedValues[i] == lkp_group[gkey]['group_id']) {
												output += lkp_group[gkey]['name'] + '<br>';
											}
										}
									}
									tableBody += output;
								}else{
									tableBody +="N/A";
								}
								
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['household_practice_farming'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['crops_cultivate'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['crops_cultivate_other'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['size_households_cultivate'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								if(submitedData[k]['issues_severely_impacted_household']){
									// let checkedValues = (submitedData[k]['issues_severely_impacted_household']).replaceAll('&#44;',',');
									let checkedValues = (submitedData[k]['issues_severely_impacted_household']).split('&#44;');
									let output = '';
									for (gkey in lkp_issues_imapct_on_household){
										for (var i = 0; i < checkedValues.length; i++) {
											if (checkedValues[i] == lkp_issues_imapct_on_household[gkey]['id']) {
												output += lkp_issues_imapct_on_household[gkey]['name'] + '<br>';
											}
										}
									}
									tableBody += output;
								}else{
									tableBody +="N/A";
								}
								
						tableBody += `</td>`;
						// tableBody += `<td>`;
						// 		tableBody += submitedData[k]['memner_of_group'];
						// tableBody += `</td>`;
						// tableBody += `<td>`;
						// 		tableBody += submitedData[k]['issues_severely_impacted_household'];
						// tableBody += `</td>`;
						// tableBody += `<td>`;
						// 		tableBody += `<a href="<?php echo base_url(); ?>reports/household_details/`+submitedData[k]['data_id']+`" target="_blank" >Household details</a>`;
						// tableBody += `</td>`;

						tableBody += `<td>`;
							if(submitedData[k]['latitude']){
								tableBody += submitedData[k]['latitude'];
							}else{
								tableBody +="N/A";
							}
						tableBody += `</td>`;
						tableBody += `<td>`;
							if(submitedData[k]['longitude']){
								tableBody += submitedData[k]['longitude'];
							}else{
								tableBody +="N/A";
							}
						tableBody += `</td>`;
						tableBody += mapViewCell(submitedData[k]);
						tableBody += `<td>`;
								tableBody += submitedData[k]['added_by'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['added_datetime'];
						tableBody += `</td>`;
						tableBody += `</tr>`;

						
						$('#submited_body').append(tableBody);
						
					}
				}else{
					$('#submited_body').html('<tr><td class="nodata" colspan="55"><h5 class="text-danger">No Data Found</h5></td></tr>');
					hideViewTabs('submited');
				}

				// const curentPage = pageNo;
				// const totalRecordsPerPage = recordperpage;
				// const totalRecords= response.total_records;
				// const currentRecords = submitedData.length;
				// pagination.refreshPagination (Number(curentPage || 1),totalRecords,currentRecords, Number(totalRecordsPerPage || 100))
				const totalRecords= response.total_records;
				const currentRecords = submitedData.length;
				let curentPage = pageNo
				let totalRecordsPerPage = recordperpage
				if(pageNo == 1){
					curentPage = submitedData.length === 0 ? 0 : pageNo;
				}
				if(recordperpage == 100){
					totalRecordsPerPage = submitedData.length === 0 ? 0 : recordperpage;
				}
				if(submitedData.length === 0){
					document.getElementById('submited_pagination').style.display = 'none';
				} else{
					document.getElementById('submited_pagination').style.display = 'flex';
					pagination.refreshPagination (Number(curentPage),totalRecords,currentRecords, Number(totalRecordsPerPage))
				}
			}
		});
	}
    function getAprovedDataView(pageNo =1, recordperpage = 100, search_input = null){
		
		var country_id = $('select[name="country_id"]').val();
		var uai_id = $('select[name="uai_id"]').val();
		var sub_location_id = $('select[name="sub_location_id"]').val();
		var cluster_id = $('select[name="cluster_id"]').val();
		var contributor_id = $('select[name="contributor_id"]').val();
		var respondent_id = $('select[name="respondent_id"]').val();
		var start_date=$('input[name="start_date_vsd"]').val();
        var end_date=$('input[name="end_date_vsd"]').val();
		// var survey_id = <?php echo $this->uri->segment(3); ?>;
		
		
		var query_data = {
			country_id: country_id,
			uai_id: uai_id,
			sub_location_id: sub_location_id,
			cluster_id: cluster_id,
			contributor_id: contributor_id,
			respondent_id: respondent_id,
			start_date : start_date,
            end_date : end_date,
			// survey_id: survey_id,
			pagination:{pageNo,recordperpage},
			search: {
				search_input
			}
		};
		var imageLoader = `<div class="loaders">
				<div class="d-flex flex-column align-items-center justify-content-center loader-height" >
					<img class="map_icon" src="<?php echo base_url(); ?>include/img/Loader_new.svg" alt="loader">
					<p class="text-color"><strong> Loading...</strong></p>
				</div>
			</div>`;
		$('#approved_body').html(imageLoader);
		$.ajax({
			url: "<?php echo base_url(); ?>reports/get_approved_household_data",
			data: query_data,
			type: "POST",
			dataType: "JSON",
			error: function() {
				$('#approved_body').html('<h4 class="text-center">No Data Found</h4>');
			},
			success: function(response) {
				if (response.status == 0) {
					$.toast({
						heading: 'Error!',
						text: response.msg,
						icon: 'error'
					});
					$('#approved_body').html('<h4 class="text-center">No data Found</h4>');
					return false;
				}
				$('#text_approved_search').removeClass('hidden');
				$('#export_sub').removeClass('hidden');
				$('#approved_view_tabs').removeClass('hidden');
				var role = response.user_role;
				var fields = response.fields;
				var submitedData = response.submited_data;
				setMapRecords("approved", submitedData);
				var lkp_country = response.lkp_country;
				var lkp_cluster = response.lkp_cluster;
				var lkp_uai = response.lkp_uai;
				var lkp_sub_location = response.lkp_sub_location;
				var lkp_location_type = response.lkp_location_type;
				var lkp_animal_type_lactating = response.lkp_animal_type_lactating;
				var respondent_name = response.respondent_name;
				var cluster_admin = response.cluster_admin;
				var lkp_education_level = response.lkp_education_level;
				var lkp_occupation = response.lkp_occupation;
				var lkp_market = response.lkp_market;
				var lkp_transport_means = response.lkp_transport_means;
				var lkp_group = response.lkp_group;
				var lkp_issues_imapct_on_household = response.lkp_issues_imapct_on_household;

				var td_count = 0;
				var tableHead = `<tr style="position: sticky;top: -1px;background: #000;background:black;">`;
				// if ((role == 1 || role == 2)) {
				// 	tableHead += `<th class="text-left" nowrap><input type="checkbox" class="checkall_sub"></th>`;
				// }
				tableHead += `<th>S.No.</th>`;
				if (role == 6) {
					tableHead += `<th>Cluster Admin Verify</th>`;
				}else{
					tableHead += `<th>Cluster Admin Verify</th>`;
				}
				tableHead += `<th nowrap>Contributor</th>`;
				tableHead += `<th nowrap>Country</th>`;
				tableHead += `<th nowrap>UAI</th>`;
				tableHead += `<th nowrap>Sub Location</th>`;
				tableHead += `<th nowrap>Cluster</th>`;
				tableHead += `<th nowrap>Respondent</th>`;
				tableHead += `<th nowrap>First Name</th>`;
				tableHead += `<th nowrap>Last Name</th>`;
				tableHead += `<th nowrap>Phone Number</th>`;
				tableHead += `<th nowrap>Email</th>`;
				tableHead += `<th nowrap>Date Of Birth</th>`;
				tableHead += `<th nowrap>Please enter the HHID as indicated on the roster</th>`;
				// tableHead += `<th nowrap>Select the respondent name as indicated on the roster</th>`;
				tableHead += `<th nowrap>What is the name of the household head?</th>`;
				tableHead += `<th nowrap>Is household head married?</th>`;
				tableHead += `<th nowrap> household head spouse name</th>`;
				tableHead += `<th nowrap>Dose the household head know their AGE or YEAR OF BIRTH?</th>`;
				tableHead += `<th nowrap>household head OF BIRTH?</th>`;
				tableHead += `<th nowrap>What is the age of the household head?</th>`;
				tableHead += `<th nowrap>Household head's gender?</th>`;
				tableHead += `<th nowrap>Do you gave an ID?</th>`;
				tableHead += `<th nowrap>What is your National Identification number?</th>`;
				tableHead += `<th nowrap>Do you or any member of this household own a mobile phone?</th>`;
				tableHead += `<th nowrap>What is the type of phone?</th>`;
				tableHead += `<th nowrap>What is the phone number you often use to communicate?</th>`;
				tableHead += `<th nowrap>Your Mpesa number (For any taken/paments that we may give)</th>`;
				tableHead += `<th nowrap>To whom does this number(Mpesa) belong?</th>`;
				tableHead += `<th nowrap>How many members of this household own a mobile phone?</th>`;
				tableHead += `<th nowrap>What is your highest level of education?</th>`;
				tableHead += `<th nowrap>What is your current primary occupation?</th>`;
				tableHead += `<th nowrap>Other occupation</th>`;
				tableHead += `<th nowrap>How many household members are in the age group 5-17?</th>`;
				tableHead += `<th nowrap>Of these, is there anyone suffering from disability?</th>`;
				tableHead += `<th nowrap>Of these, is there anyone suffering from chronic illness?</th>`;
				tableHead += `<th nowrap>How many household members are in the age group 18-65?</th>`;
				tableHead += `<th nowrap>Of these, is there anyone suffering from disability?</th>`;
				tableHead += `<th nowrap>Of these, is there anyone suffering from chronic illness?</th>`;
				tableHead += `<th nowrap>How many household members are 66 and above years?</th>`;
				tableHead += `<th nowrap>How many household members are below 5 years?</th>`;
				tableHead += `<th nowrap>What is the name of child number?</th>`;
				tableHead += `<th nowrap>What is sex?</th>`;
				tableHead += `<th nowrap>When was born?</th>`;
				tableHead += `<th nowrap>Age (in Months)</th>`;
				tableHead += `<th nowrap>Is child suffering from any disability?</th>`;
				tableHead += `<th nowrap>Is child suffering from any chronic illness?</th>`;
				tableHead += `<th nowrap>Crop Profile</th>`;
				tableHead += `<th nowrap>What is the main source of labour for your livestock production?</th>`;
				tableHead += `<th nowrap>What is the CLOSEST/COMMONLY used livestock market name?</th>`;
				tableHead += `<th nowrap>What is the CLOSEST/COMMONLY used livestock market (in kilometers)?</th>`;
				tableHead += `<th nowrap>What is the common means of transport to the CLOSEST/COMMONLY used livestock market?</th>`;
				tableHead += `<th nowrap>How long does it to take you to bring your livestock to the CLOSEST/COMMONLY used market (in minutes) by $ {transport_means_label}?</th>`;
				tableHead += `<th nowrap>How many Camels do you currently herd?</th>`;
				tableHead += `<th nowrap>How many cattle do you currently herd?</th>`;
				tableHead += `<th nowrap>How many goats do you currently herd?</th>`;
				tableHead += `<th nowrap>How many sheep do you currently herd?</th>`;
				tableHead += `<th nowrap>Do you ever use a satellite camp in a year?</th>`;
				tableHead += `<th nowrap>Do you ever have livestock at base camp in a year?</th>`;
				tableHead += `<th nowrap>How would you rate the current forage conditions in closter?</th>`;
				tableHead += `<th nowrap>Does any member of your household own a motorbike?</th>`;
				tableHead += `<th nowrap>Does any member of your household own a vehicle?</th>`;
				tableHead += `<th nowrap>Does any member of your household participate in any of the following social groups?</th>`;
				tableHead += `<th nowrap>Does your household practice farming?</th>`;
				tableHead += `<th nowrap>If yes, what crops do you cultivate?</th>`;
				tableHead += `<th nowrap>If yes, what crops do you cultivate? Other specify</th>`;
				tableHead += `<th nowrap>What is the size of land that your households cultivate?</th>`;
				tableHead += `<th nowrap>Which of these issues have severely impacted your household over the last 7 years?</th>`;
				// tableHead += `<th nowrap>Household members</th>`;
				tableHead += `<th>Approved By</th><th>Approved On</th>`;
				tableHead += `<th>Latitude</th><th>Longitude</th><th nowrap>Map View</th>`;
				tableHead += `<th>Uploaded By</th><th>Uploaded Datetime</th>`;

				$('#approved_head').html(tableHead);

				$('#approved_body').html("");
				
				if(submitedData.length > 0){
					var tableBody ="";
					var count = (pageNo*recordperpage-recordperpage+1);
					for (let k = 0; k < submitedData.length; k++) {
						var data_id = submitedData[k]['data_id'];
						tableBody = `<tr class="`+data_id+` text-left" data-id="`+data_id+`">`;
						// if ((role == 1 || role == 2)) {
						// 	tableBody += `<td class="text-center"><input type="checkbox" name="check_sub[]" value="`+submitedData[k]['id']+`"`;
						// 	tableBody += `</td>`;	
						// }
						tableBody += `<td>`+ count++ +`</td>`;
						
						tableBody += `<td class="text-center">`;
						if(submitedData[k]['pa_verified_status'] == 1 || submitedData[k]['pa_verified_status'] == null || submitedData[k]['pa_verified_status'] == ''){
							tableBody += `<i class="fa fa-2x fa-question-circle-o text-warning" aria-hidden="true"></i>`;
						}else if(submitedData[k]['pa_verified_status'] == 2){
							tableBody += `<i class="fa fa-2x fa-check-square-o text-success" aria-hidden="true"></i>`;
						}else{
							tableBody += `<i class="fa fa-2x fa-times text-danger" aria-hidden="true"></i>`;
						}
						tableBody += `</td>`;
						// tableBody += `<td>`;
						// if(submitedData[k]['images'] != 'N/A'){
						// 	tableBody += `<a class="img_link text-primary" data-img-url="<?php echo base_url(); ?>uploads/survey/`+ submitedData[k]['images'] +`" onClick="openImgPopup(event);" href="javascript:void(0);">View Image</a>`;
						// }else{
						// 	tableBody += `N/A`;
						// }
						// tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['added_by'];
						tableBody += `</td>`;
						tableBody += `<td>`;
							for (ckey in lkp_country){
								if(lkp_country[ckey]['country_id'] == submitedData[k]['country_id']){
									tableBody += lkp_country[ckey]['name'];
								}
							}
						tableBody += `</td>`;
						tableBody += `<td>`;
						if(submitedData[k]['uai_id']){
							for (uaikey in lkp_uai){
								if(lkp_uai[uaikey]['uai_id'] == submitedData[k]['uai_id']){
									tableBody += lkp_uai[uaikey]['uai'];
								}
							}
						}else{
							tableBody +="N/A";
						}
						tableBody += `</td>`;
						tableBody += `<td>`;
						if(submitedData[k]['sub_location_id']){
							for (ikey in lkp_sub_location){
								if(lkp_sub_location[ikey]['sub_loc_id'] == submitedData[k]['sub_location_id']){
									tableBody += lkp_sub_location[ikey]['location_name'];
								}
							}
						}else{
							tableBody +="N/A";
						}
						tableBody += `</td>`;
						tableBody += `<td>`;
						if(submitedData[k]['cluster_id']){
							for (clkey in lkp_cluster){
								if(lkp_cluster[clkey]['cluster_id'] == submitedData[k]['cluster_id']){
									tableBody += lkp_cluster[clkey]['name'];
								}
							}
						}else{
							tableBody +="N/A";
						}
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['username'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['first_name'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['last_name'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['mobile_number'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['email_id'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['dob'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['hhid'];
						tableBody += `</td>`;
						// tableBody += `<td>`;
						// 		tableBody += submitedData[k]['member_5_17'];
						// tableBody += `</td>`;

						tableBody += `<td>`;
								tableBody += submitedData[k]['head_name'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['married'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['head_spouse_name'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['head_dob_knowledge'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['head_dob'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['head_age'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['head_gender'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['have_id'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['national_id'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['does_member_have_phone'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['phone_type'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['head_mobile_number'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['mpesa_no'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['number_belongs_to'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['total_member_have_phone'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								if(submitedData[k]['highest_education_level']){
									for (ekey in lkp_education_level){
										if(lkp_education_level[ekey]['edu_id'] == submitedData[k]['highest_education_level']){
											tableBody += lkp_education_level[ekey]['name'];
										}
									}
								}else{
									tableBody +="N/A";
								}
						tableBody += `</td>`;
						tableBody += `<td>`;
						if(submitedData[k]['current_primary_occupation']){
									for (opkey in lkp_occupation){
										if(lkp_occupation[opkey]['occu_id'] == submitedData[k]['current_primary_occupation']){
											tableBody += lkp_occupation[opkey]['name'];
										}
									}
								}else{
									tableBody +="N/A";
								}
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['other_occupation'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_5_17'];
						tableBody += `</td>`;

						tableBody += `<td>`;
								tableBody += submitedData[k]['member_5_17_disable'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_5_17_chronic'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_18_65'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_18_65_disable'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_18_65_chronic'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_above_65'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_below_5'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['child_name'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['gender'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['child_dob'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['age'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['is_child_disable'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['child_chronically_ill'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['crop_profile'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['livestock_main_source_of_labour'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['live_stock_market_name'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['distance_between_home_market'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['transport_means'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['time_taken_to_market'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['total_camel'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['total_cattle'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['total_goat'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['total_sheep'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['ever_use_satellite_in_year'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['ever_use_livestock_in_year'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['current_forage_in_cluster'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_have_motorbike'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_have_vehicle'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								if(submitedData[k]['memner_of_group']){
									// let checkedValues = (submitedData[k]['memner_of_group']).replace('&#44;',',');
									let checkedValues = (submitedData[k]['memner_of_group']).split('&#44;');
									let output = '';
									for (gkey in lkp_group){
										for (var i = 0; i < checkedValues.length; i++) {
											if (checkedValues[i] == lkp_group[gkey]['group_id']) {
												output += lkp_group[gkey]['name'] + '<br>';
											}
										}
									}
									tableBody += output;
								}else{
									tableBody +="N/A";
								}
								
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['household_practice_farming'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['crops_cultivate'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['crops_cultivate_other'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['size_households_cultivate'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								if(submitedData[k]['issues_severely_impacted_household']){
									// let checkedValues = (submitedData[k]['issues_severely_impacted_household']).replace('&#44;',',');
									let checkedValues = (submitedData[k]['issues_severely_impacted_household']).split('&#44;');
									let output = '';
									for (gkey in lkp_issues_imapct_on_household){
										for (var i = 0; i < checkedValues.length; i++) {
											if (checkedValues[i] == lkp_issues_imapct_on_household[gkey]['id']) {
												output += lkp_issues_imapct_on_household[gkey]['name'] + '<br>';
											}
										}
									}
									tableBody += output;
								}else{
									tableBody +="N/A";
								}
								
						tableBody += `</td>`;
						// tableBody += `<td>`;
						// 		tableBody += `<a href="<?php echo base_url(); ?>reports/household_details/`+submitedData[k]['data_id']+`" target="_blank">Household details</a>`;
						// tableBody += `</td>`;

						tableBody += `<td>`;
							if(submitedData[k]['pa_verified_by']){
								for(cakey in cluster_admin){
									if(cluster_admin[cakey]['user_id'] == submitedData[k]['pa_verified_by']){
										tableBody += cluster_admin[cakey]['verified_by'];
									}
								}
							}else{
								tableBody +="N/A";
							}
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['pa_verified_date'];
						tableBody += `</td>`;

						tableBody += `<td>`;
							if(submitedData[k]['latitude']){
								tableBody += submitedData[k]['latitude'];
							}else{
								tableBody +="N/A";
							}
						tableBody += `</td>`;
						tableBody += `<td>`;
							if(submitedData[k]['longitude']){
								tableBody += submitedData[k]['longitude'];
							}else{
								tableBody +="N/A";
							}
						tableBody += `</td>`;
						tableBody += mapViewCell(submitedData[k]);
						tableBody += `<td>`;
								tableBody += submitedData[k]['added_by'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['added_datetime'];
						tableBody += `</td>`;
						tableBody += `</tr>`;

						
						$('#approved_body').append(tableBody);
					}
						
					
				}else{
					$('#approved_body').html('<tr><td class="nodata" colspan="55"><h5 class="text-danger">No Data Found</h5></td></tr>');
					hideViewTabs('approved');
				}

				// const curentPage = pageNo;
				// const totalRecordsPerPage = recordperpage;
				// const totalRecords= response.total_records;
				// const currentRecords = submitedData.length;
				// pagination1.refreshPagination (Number(curentPage || 1),totalRecords,currentRecords, Number(totalRecordsPerPage || 100))
				const totalRecords= response.total_records;
				const currentRecords = submitedData.length;
				let curentPage = pageNo
				let totalRecordsPerPage = recordperpage
				if(pageNo == 1){
					curentPage = submitedData.length === 0 ? 0 : pageNo;
				}
				if(recordperpage == 100){
					totalRecordsPerPage = submitedData.length === 0 ? 0 : recordperpage;
				}
				if(submitedData.length === 0){
					document.getElementById('approved_pagination').style.display = 'none';
				} else{
					document.getElementById('approved_pagination').style.display = 'flex';
					pagination1.refreshPagination (Number(curentPage),totalRecords,currentRecords, Number(totalRecordsPerPage))
				}
			}
		});
	}
    function getRejectedDataView(pageNo =1, recordperpage = 100, search_input = null){
		
		var country_id = $('select[name="country_id"]').val();
		var uai_id = $('select[name="uai_id"]').val();
		var sub_location_id = $('select[name="sub_location_id"]').val();
		var cluster_id = $('select[name="cluster_id"]').val();
		var contributor_id = $('select[name="contributor_id"]').val();
		var respondent_id = $('select[name="respondent_id"]').val();
		var start_date=$('input[name="start_date_vsd"]').val();
        var end_date=$('input[name="end_date_vsd"]').val();
		// var survey_id = <?php echo $this->uri->segment(3); ?>;
		
		
		var query_data = {
			country_id: country_id,
			uai_id: uai_id,
			sub_location_id: sub_location_id,
			cluster_id: cluster_id,
			contributor_id: contributor_id,
			respondent_id: respondent_id,
			start_date : start_date,
            end_date : end_date,
			// survey_id: survey_id,
			pagination:{pageNo,recordperpage},
			search: {
				search_input
			}
		};
		var imageLoader = `<div class="loaders">
				<div class="d-flex flex-column align-items-center justify-content-center loader-height" >
					<img class="map_icon" src="<?php echo base_url(); ?>include/img/Loader_new.svg" alt="loader">
					<p class="text-color"><strong> Loading...</strong></p>
				</div>
			</div>`;
		$('#rejected_body').html(imageLoader);
		$.ajax({
			url: "<?php echo base_url(); ?>reports/get_rejected_household_data",
			data: query_data,
			type: "POST",
			dataType: "JSON",
			error: function() {
				$('#rejected_body').html('<h4 class="text-center">No Data Found</h4>');
			},
			success: function(response) {
				if (response.status == 0) {
					$.toast({
						heading: 'Error!',
						text: response.msg,
						icon: 'error'
					});
					$('#rejected_body').html('<h4 class="text-center">No data Found</h4>');
					return false;
				}
				$('#text_rejected_search').removeClass('hidden');
				$('#export_sub').removeClass('hidden');
				$('#rejected_view_tabs').removeClass('hidden');
				var role = response.user_role;
				var fields = response.fields;
				var submitedData = response.submited_data;
				setMapRecords("rejected", submitedData);
				var lkp_country = response.lkp_country;
				var lkp_cluster = response.lkp_cluster;
				var lkp_uai = response.lkp_uai;
				var lkp_sub_location = response.lkp_sub_location;
				var lkp_location_type = response.lkp_location_type;
				var lkp_animal_type_lactating = response.lkp_animal_type_lactating;
				var respondent_name = response.respondent_name;
				var cluster_admin = response.cluster_admin;
				var lkp_education_level = response.lkp_education_level;
				var lkp_occupation = response.lkp_occupation;
				var lkp_market = response.lkp_market;
				var lkp_transport_means = response.lkp_transport_means;
				var lkp_group = response.lkp_group;
				var lkp_issues_imapct_on_household = response.lkp_issues_imapct_on_household;

				var td_count = 0;
				var tableHead = `<tr style="position: sticky;top: -1px;background: #000;background:black;">`;
				// if ((role == 1 || role == 2)) {
				// 	tableHead += `<th class="text-left" nowrap><input type="checkbox" class="checkall_sub"></th>`;
				// }
				tableHead += `<th>S.No.</th>`;
				if (role == 6) {
					tableHead += `<th>Cluster Admin Verify</th>`;
				}else{
					tableHead += `<th>Cluster Admin Verify</th>`;
				}
				tableHead += `<th nowrap>Contributor</th>`;
				tableHead += `<th nowrap>Country</th>`;
				tableHead += `<th nowrap>UAI</th>`;
				tableHead += `<th nowrap>Sub Location</th>`;
				tableHead += `<th nowrap>Cluster</th>`;
				tableHead += `<th nowrap>Respondent</th>`;
				tableHead += `<th nowrap>First Name</th>`;
				tableHead += `<th nowrap>Last Name</th>`;
				tableHead += `<th nowrap>Phone Number</th>`;
				tableHead += `<th nowrap>Email</th>`;
				tableHead += `<th nowrap>Date Of Birth</th>`;
				tableHead += `<th nowrap>Please enter the HHID as indicated on the roster</th>`;
				// tableHead += `<th nowrap>Select the respondent name as indicated on the roster</th>`;
				tableHead += `<th nowrap>What is the name of the household head?</th>`;
				tableHead += `<th nowrap>Is household head married?</th>`;
				tableHead += `<th nowrap> household head spouse name</th>`;
				tableHead += `<th nowrap>Dose the household head know their AGE or YEAR OF BIRTH?</th>`;
				tableHead += `<th nowrap>household head OF BIRTH?</th>`;
				tableHead += `<th nowrap>What is the age of the household head?</th>`;
				tableHead += `<th nowrap>Household head's gender?</th>`;
				tableHead += `<th nowrap>Do you gave an ID?</th>`;
				tableHead += `<th nowrap>What is your National Identification number?</th>`;
				tableHead += `<th nowrap>Do you or any member of this household own a mobile phone?</th>`;
				tableHead += `<th nowrap>What is the type of phone?</th>`;
				tableHead += `<th nowrap>What is the phone number you often use to communicate?</th>`;
				tableHead += `<th nowrap>Your Mpesa number (For any taken/paments that we may give)</th>`;
				tableHead += `<th nowrap>To whom does this number(Mpesa) belong?</th>`;
				tableHead += `<th nowrap>How many members of this household own a mobile phone?</th>`;
				tableHead += `<th nowrap>What is your highest level of education?</th>`;
				tableHead += `<th nowrap>What is your current primary occupation?</th>`;
				tableHead += `<th nowrap>Other occupation</th>`;
				tableHead += `<th nowrap>How many household members are in the age group 5-17?</th>`;
				tableHead += `<th nowrap>Of these, is there anyone suffering from disability?</th>`;
				tableHead += `<th nowrap>Of these, is there anyone suffering from chronic illness?</th>`;
				tableHead += `<th nowrap>How many household members are in the age group 18-65?</th>`;
				tableHead += `<th nowrap>Of these, is there anyone suffering from disability?</th>`;
				tableHead += `<th nowrap>Of these, is there anyone suffering from chronic illness?</th>`;
				tableHead += `<th nowrap>How many household members are 66 and above years?</th>`;
				tableHead += `<th nowrap>How many household members are below 5 years?</th>`;
				tableHead += `<th nowrap>What is the name of child number?</th>`;
				tableHead += `<th nowrap>What is sex?</th>`;
				tableHead += `<th nowrap>When was born?</th>`;
				tableHead += `<th nowrap>Age (in Months)</th>`;
				tableHead += `<th nowrap>Is child suffering from any disability?</th>`;
				tableHead += `<th nowrap>Is child suffering from any chronic illness?</th>`;
				tableHead += `<th nowrap>Crop Profile</th>`;
				tableHead += `<th nowrap>What is the main source of labour for your livestock production?</th>`;
				tableHead += `<th nowrap>What is the CLOSEST/COMMONLY used livestock market name?</th>`;
				tableHead += `<th nowrap>What is the CLOSEST/COMMONLY used livestock market (in kilometers)?</th>`;
				tableHead += `<th nowrap>What is the common means of transport to the CLOSEST/COMMONLY used livestock market?</th>`;
				tableHead += `<th nowrap>How long does it to take you to bring your livestock to the CLOSEST/COMMONLY used market (in minutes) by $ {transport_means_label}?</th>`;
				tableHead += `<th nowrap>How many Camels do you currently herd?</th>`;
				tableHead += `<th nowrap>How many cattle do you currently herd?</th>`;
				tableHead += `<th nowrap>How many goats do you currently herd?</th>`;
				tableHead += `<th nowrap>How many sheep do you currently herd?</th>`;
				tableHead += `<th nowrap>Do you ever use a satellite camp in a year?</th>`;
				tableHead += `<th nowrap>Do you ever have livestock at base camp in a year?</th>`;
				tableHead += `<th nowrap>How would you rate the current forage conditions in closter?</th>`;
				tableHead += `<th nowrap>Does any member of your household own a motorbike?</th>`;
				tableHead += `<th nowrap>Does any member of your household own a vehicle?</th>`;
				tableHead += `<th nowrap>Does any member of your household participate in any of the following social groups?</th>`;
				tableHead += `<th nowrap>Does your household practice farming?</th>`;
				tableHead += `<th nowrap>If yes, what crops do you cultivate?</th>`;
				tableHead += `<th nowrap>If yes, what crops do you cultivate? Other specify</th>`;
				tableHead += `<th nowrap>What is the size of land that your households cultivate?</th>`;
				tableHead += `<th nowrap>Which of these issues have severely impacted your household over the last 7 years?</th>`;
				// tableHead += `<th nowrap>Household members</th>`;
				tableHead += `<th nowrap>Rejected By</th>`;
				tableHead += `<th nowrap>Rejected On</th>`;
				tableHead += `<th nowrap>Rejected Remarks</th>`;
				tableHead += `<th>Latitude</th><th>Longitude</th><th nowrap>Map View</th>`;
				tableHead += `<th>Uploaded By</th><th>Uploaded Datetime</th>`;

				$('#rejected_head').html(tableHead);

				$('#rejected_body').html("");
				
				if(submitedData.length > 0){
					var tableBody ="";
					var count = (pageNo*recordperpage-recordperpage+1);
					for (let k = 0; k < submitedData.length; k++) {
						var data_id = submitedData[k]['data_id'];
						tableBody = `<tr class="`+data_id+` text-left" data-id="`+data_id+`">`;
						// if ((role == 1 || role == 2)) {
						// 	tableBody += `<td class="text-center"><input type="checkbox" name="check_sub[]" value="`+submitedData[k]['id']+`"`;
						// 	tableBody += `</td>`;	
						// }
						tableBody += `<td>`+ count++ +`</td>`;
						
						tableBody += `<td class="text-center">`;
						if(submitedData[k]['pa_verified_status'] == 1 || submitedData[k]['pa_verified_status'] == null || submitedData[k]['pa_verified_status'] == ''){
							tableBody += `<i class="fa fa-2x fa-question-circle-o text-warning" aria-hidden="true"></i>`;
						}else if(submitedData[k]['pa_verified_status'] == 2){
							tableBody += `<i class="fa fa-2x fa-check-square-o text-success" aria-hidden="true"></i>`;
						}else{
							tableBody += `<i class="fa fa-2x fa-times text-danger" aria-hidden="true"></i>`;
						}
						tableBody += `</td>`;
						// tableBody += `<td>`;
						// if(submitedData[k]['images'] != 'N/A'){
						// 	tableBody += `<a class="img_link text-primary" data-img-url="<?php echo base_url(); ?>uploads/survey/`+ submitedData[k]['images'] +`" onClick="openImgPopup(event);" href="javascript:void(0);">View Image</a>`;
						// }else{
						// 	tableBody += `N/A`;
						// }
						// tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['added_by'];
						tableBody += `</td>`;
						tableBody += `<td>`;
							for (ckey in lkp_country){
								if(lkp_country[ckey]['country_id'] == submitedData[k]['country_id']){
									tableBody += lkp_country[ckey]['name'];
								}
							}
						tableBody += `</td>`;
						tableBody += `<td>`;
						if(submitedData[k]['uai_id']){
							for (uaikey in lkp_uai){
								if(lkp_uai[uaikey]['uai_id'] == submitedData[k]['uai_id']){
									tableBody += lkp_uai[uaikey]['uai'];
								}
							}
						}else{
							tableBody +="N/A";
						}
						tableBody += `</td>`;
						tableBody += `<td>`;
						if(submitedData[k]['sub_location_id']){
							for (ikey in lkp_sub_location){
								if(lkp_sub_location[ikey]['sub_loc_id'] == submitedData[k]['sub_location_id']){
									tableBody += lkp_sub_location[ikey]['location_name'];
								}
							}
						}else{
							tableBody +="N/A";
						}
						tableBody += `</td>`;
						tableBody += `<td>`;
						if(submitedData[k]['cluster_id']){
							for (clkey in lkp_cluster){
								if(lkp_cluster[clkey]['cluster_id'] == submitedData[k]['cluster_id']){
									tableBody += lkp_cluster[clkey]['name'];
								}
							}
						}else{
							tableBody +="N/A";
						}
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['username'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['first_name'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['last_name'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['mobile_number'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['email_id'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['dob'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['hhid'];
						tableBody += `</td>`;
						

						tableBody += `<td>`;
								tableBody += submitedData[k]['head_name'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['married'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['head_spouse_name'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['head_dob_knowledge'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['head_dob'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['head_age'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['head_gender'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['have_id'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['national_id'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['does_member_have_phone'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['phone_type'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['head_mobile_number'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['mpesa_no'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['number_belongs_to'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['total_member_have_phone'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								if(submitedData[k]['highest_education_level']){
									for (ekey in lkp_education_level){
										if(lkp_education_level[ekey]['edu_id'] == submitedData[k]['highest_education_level']){
											tableBody += lkp_education_level[ekey]['name'];
										}
									}
								}else{
									tableBody +="N/A";
								}
						tableBody += `</td>`;
						tableBody += `<td>`;
								if(submitedData[k]['current_primary_occupation']){
									for (opkey in lkp_occupation){
										if(lkp_occupation[opkey]['occu_id'] == submitedData[k]['current_primary_occupation']){
											tableBody += lkp_occupation[opkey]['name'];
										}
									}
								}else{
									tableBody +="N/A";
								}
								// tableBody += submitedData[k]['current_primary_occupation'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['other_occupation'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_5_17'];
						tableBody += `</td>`;

						tableBody += `<td>`;
								tableBody += submitedData[k]['member_5_17_disable'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_5_17_chronic'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_18_65'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_18_65_disable'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_18_65_chronic'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_above_65'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_below_5'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['child_name'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['gender'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['child_dob'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['age'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['is_child_disable'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['child_chronically_ill'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['crop_profile'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['livestock_main_source_of_labour'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['live_stock_market_name'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['distance_between_home_market'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['transport_means'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['time_taken_to_market'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['total_camel'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['total_cattle'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['total_goat'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['total_sheep'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['ever_use_satellite_in_year'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['ever_use_livestock_in_year'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['current_forage_in_cluster'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_have_motorbike'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['member_have_vehicle'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								if(submitedData[k]['memner_of_group']){
									// let checkedValues = (submitedData[k]['memner_of_group']).replace('&#44;',',');
									let checkedValues = (submitedData[k]['memner_of_group']).split('&#44;');
									let output = '';
									for (gkey in lkp_group){
										for (var i = 0; i < checkedValues.length; i++) {
											if (checkedValues[i] == lkp_group[gkey]['group_id']) {
												output += lkp_group[gkey]['name'] + '<br>';
											}
										}
									}
									tableBody += output;
								}else{
									tableBody +="N/A";
								}
								
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['household_practice_farming'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['crops_cultivate'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['crops_cultivate_other'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['size_households_cultivate'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								if(submitedData[k]['issues_severely_impacted_household']){
									// let checkedValues = (submitedData[k]['issues_severely_impacted_household']).replace('&#44;',',');
									let checkedValues = (submitedData[k]['issues_severely_impacted_household']).split('&#44;');
									let output = '';
									for (gkey in lkp_issues_imapct_on_household){
										for (var i = 0; i < checkedValues.length; i++) {
											if (checkedValues[i] == lkp_issues_imapct_on_household[gkey]['id']) {
												output += lkp_issues_imapct_on_household[gkey]['name'] + '<br>';
											}
										}
									}
									tableBody += output;
								}else{
									tableBody +="N/A";
								}
								
						tableBody += `</td>`;
						// tableBody += `<td>`;
						// 		tableBody += `<a href="<?php echo base_url(); ?>reports/household_details/`+submitedData[k]['data_id']+`" target="_blank">Household details</a>`;
						// tableBody += `</td>`;
						tableBody += `<td>`;
						if(submitedData[k]['pa_verified_by']){
								for(cakey in cluster_admin){
									if(cluster_admin[cakey]['user_id'] == submitedData[k]['pa_verified_by']){
										tableBody += cluster_admin[cakey]['verified_by'];
									}
								}
							}else{
								tableBody +="N/A";
							}
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['pa_verified_date'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['rejected_remarks'];
						tableBody += `</td>`;

						tableBody += `<td>`;
							if(submitedData[k]['latitude']){
								tableBody += submitedData[k]['latitude'];
							}else{
								tableBody +="N/A";
							}
						tableBody += `</td>`;
						tableBody += `<td>`;
							if(submitedData[k]['longitude']){
								tableBody += submitedData[k]['longitude'];
							}else{
								tableBody +="N/A";
							}
						tableBody += `</td>`;
						tableBody += mapViewCell(submitedData[k]);
						tableBody += `<td>`;
								tableBody += submitedData[k]['added_by'];
						tableBody += `</td>`;
						tableBody += `<td>`;
								tableBody += submitedData[k]['added_datetime'];
						tableBody += `</td>`;
						tableBody += `</tr>`;

						
						$('#rejected_body').append(tableBody);
					}
						
					
				}else{
					$('#rejected_body').html('<tr><td class="nodata" colspan="55"><h5 class="text-danger">No Data Found</h5></td></tr>');
					hideViewTabs('rejected');
				}

				// const curentPage = pageNo;
				// const totalRecordsPerPage = recordperpage;
				// const totalRecords= response.total_records;
				// const currentRecords = submitedData.length;
				// pagination2.refreshPagination (Number(curentPage || 1),totalRecords,currentRecords, Number(totalRecordsPerPage || 100))
				const totalRecords= response.total_records;
				const currentRecords = submitedData.length;
				let curentPage = pageNo
				let totalRecordsPerPage = recordperpage
				if(pageNo == 1){
					curentPage = submitedData.length === 0 ? 0 : pageNo;
				}
				if(recordperpage == 100){
					totalRecordsPerPage = submitedData.length === 0 ? 0 : recordperpage;
				}
				if(submitedData.length === 0){
					document.getElementById('rejected_pagination').style.display = 'none';
				} else{
					document.getElementById('rejected_pagination').style.display = 'flex';
					pagination2.refreshPagination (Number(curentPage),totalRecords,currentRecords, Number(totalRecordsPerPage))
				}
			}
		});
	}

	

    const onPagination = (event) => { 
		var keywords = $('#user_submit_search').val();
		getSubmitedDataView(+event.currentPage,+event.recordsPerPage,keywords);
		
  	}
	  function searchSumitedFilter() {
		var keywords = $('#user_submit_search').val();
		getSubmitedDataView(1, 100, keywords);
	}
	const onPagination1 = (event) => { 
		var keywords1 = $('#user_approved_search').val();
		getAprovedDataView(+event.currentPage,+event.recordsPerPage,keywords1);
	
  	}
	function searchApprovedFilter() {
		var keywords1 = $('#user_approved_search').val();
		getAprovedDataView(1, 100, keywords1);
	}
	
	const onPagination2 = (event) => { 
		var keywords2 = $('#user_rejected_search').val();
		getRejectedDataView(+event.currentPage,+event.recordsPerPage,keywords2);
  	}

	  function searchRejectedFilter() {
		var keywords2 = $('#user_rejected_search').val();
		getRejectedDataView(1, 100, keywords2);
	}
	  
	
	const pagination = new Pagination('#submited_pagination',onPagination);
	const pagination1 = new Pagination('#approved_pagination',onPagination1);
	const pagination2 = new Pagination('#rejected_pagination',onPagination2);
</script>
<script src="<?php echo base_url(); ?>include/assets/js/bootstrap-select.min.js"></script>
<!-- filters dependency -->
<script>
	var loginrole=<?php echo $this->session->userdata('role')?>;

	$(function(){
		hidePlaceholderOption($('#contributor_id'));
		$('#contributor_id').selectpicker();
	});

	// The endpoints send a "Select Contributor" placeholder. It stays as the empty value
	// the filters check for, but disabling it keeps the searchable list from offering it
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
	}

	$('.reset').on('click', function(){
		location.reload();
	});
	 $('#country_id').on('change', function(){
        var country_id=$(this).val();
        if(country_id != '')
        {
            $.ajax('<?=base_url()?>/reports/getClusterByCountry', {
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
			if(loginrole==1){
                $('.get_data').css("background-color","rgb(111, 27, 40)");
			    $('.get_data').prop("disabled",false);
				$('#Submitted-tab').removeClass("disabledTab");
                $('#Approved-tab').removeClass("disabledTab");
                $('#Rejected-tab').removeClass("disabledTab");
				//get contributor List
				$.ajax('<?=base_url()?>reports/getContributorByCountry', {
					type: 'POST',  // http method
					data: { country_id: country_id },  // data to submit
					success: function (data) {
						setContributorOptions(data);
					}
				});
            }
			$('#sub_location_id').html('<option value="">Select Sub Location</option>');
			$('#respondent_id').html('<option value="">Select Respondent</option>');
        }else{
			$('.get_data').css("background-color","rgb(147, 148, 150)");
			$('.get_data').prop("disabled",true);
            $('#cluster_id').html('<option value="">Select Cluster</option>');
            $('#uai_id').html('<option value="">Select UAI</option>');
            $('#sub_location_id').html('<option value="">Select Sub Location</option>');
            
        }   
    });
	 $('#cluster_id').on('change', function(){
        var cluster_id=$(this).val();
        if(cluster_id != '')
        {
			$('.get_data').css("background-color","rgb(111, 27, 40)");
			$('.get_data').prop("disabled",false);
			$('#Submitted-tab').removeClass("disabledTab");
			$('#Approved-tab').removeClass("disabledTab");
			$('#Rejected-tab').removeClass("disabledTab");
            $.ajax('<?=base_url()?>reports/getContributerByCluster', {
                type: 'POST',  // http method
                data: { cluster_id: cluster_id },  // data to submit
                success: function (data) {
                    setContributorOptions(data);
					$('#uai_id').html('<option value="">Select UAI</option>');
					$('#sub_location_id').html('<option value="">Select Sub Location</option>');
                }
            });
			$('#respondent_id').html('<option value="">Select Respondent</option>');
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
			if(loginrole==1){
                //empty
            }else{
                $('.get_data').css("background-color","rgb(147, 148, 150)");
			    $('.get_data').prop("disabled",true);
            }
            setContributorOptions('<option value="">Select Contributor</option>');
            $('#respondent_id').html('<option value="">Select Respondent</option>');
        }   
    });

	$('#uai_id').on('change', function(){
        var uai_id=$(this).val();
        if(uai_id != '')
        {
			$('.get_data').css("background-color","rgb(111, 27, 40)");
			$('.get_data').prop("disabled",false);
			$('#Submitted-tab').removeClass("disabledTab");
			$('#Approved-tab').removeClass("disabledTab");
			$('#Rejected-tab').removeClass("disabledTab");
            $.ajax('<?=base_url()?>reports/getSubLocationByUai', {
                type: 'POST',  // http method
                data: { uai_id: uai_id },  // data to submit
                success: function (data) {
                    $('#sub_location_id').html(data);
					$('#cluster_id').html('<option value="">Select Cluster</option>');
                }
            });
			if(loginrole==1){
                //get contributor List
				$.ajax('<?=base_url()?>reports/getContributorByUAI', {
					type: 'POST',  // http method
					data: { uai_id: uai_id },  // data to submit
					success: function (data) {
						setContributorOptions(data);
					}
				});
            }
			$('#respondent_id').html('<option value="">Select Respondent</option>');
        } 
		else{
			$('#country_id').trigger('change');
			var country_id = $('#country_id').val();
			$.ajax('<?=base_url()?>/reports/getClusterByCountry', {
                type: 'POST',  // http method
                data: { country_id: country_id },  // data to submit
                success: function (data) {
                    $('#cluster_id').html(data);
                }
            });
			if(loginrole==1){
                //empty
            }else{
                $('.get_data').css("background-color","rgb(147, 148, 150)");
			    $('.get_data').prop("disabled",true);
            }
            $('#sub_location_id').html('<option value="">Select Sub Location</option>');
            setContributorOptions('<option value="">Select Contributor</option>');
            $('#respondent_id').html('<option value="">Select Respondent</option>');
        }   
    });
	$('#sub_location_id').on('change', function(){
        var sub_location_id=$(this).val();
        if(sub_location_id != '')
        {
            $.ajax('<?=base_url()?>reports/getContributorBySubLocation', {
                type: 'POST',  // http method
                data: { sub_location_id: sub_location_id },  // data to submit
                success: function (data) {
                    setContributorOptions(data);
					$('#cluster_id').html('<option value="">Select Cluster</option>');
                }
            });
			$('#respondent_id').html('<option value="">Select Respondent</option>');
        } 
		else{
            setContributorOptions('<option value="">Select Contributor</option>');
            $('#respondent_id').html('<option value="">Select Respondent</option>');
        }   
    });
	$('#contributor_id').on('change', function(){
        var contributor_id=$(this).val();
		var page_id=1;
        if(contributor_id != '')
        {
            $.ajax('<?=base_url()?>reports/getRespondentByContributor', {
                type: 'POST',  // http method
                data: { contributor_id: contributor_id, page_id: page_id },  // data to submit
                success: function (data) {
                    $('#respondent_id').html(data);
                }
            });
        } 
		else{
            setContributorOptions('<option value="">Select Contributor</option>');
            $('#respondent_id').html('<option value="">Select Respondent</option>');
        }   
    });
</script>
<!-- map view section -->
<script src="https://unpkg.com/leaflet@1.3.1/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.3.0/dist/leaflet.markercluster.js"></script>
<script>
	var recordLocationMap = null;
	var recordLocationMarker = null;
	var recordLocationData = null;

	// The tabular/map switch only makes sense once a tab has data, hiding it also falls
	// back to the table so the map is never left on screen without records behind it
	function hideViewTabs(tab){
		$('#' + tab + '_view_tabs').addClass('hidden').find('button').first().tab('show');
	}

	// One map per tab, holding the records its table is currently showing
	var recordMaps = {
		submited: { map: null, markers: null, container: 'submited_map', info: 'submited_map_info', records: [] },
		approved: { map: null, markers: null, container: 'approved_map', info: 'approved_map_info', records: [] },
		rejected: { map: null, markers: null, container: 'rejected_map', info: 'rejected_map_info', records: [] }
	};

	// Hand the records of a tab to its map. Called every time a tab reloads its table,
	// the map is only redrawn if it has been opened at least once.
	function setMapRecords(tab, records){
		let holder = recordMaps[tab];
		if(!holder) return false;

		holder.records = records || [];
		if(holder.map !== null){
			drawRecordsMap(tab);
		}
	}

	// Open the map of a tab, the pane has to be visible before leaflet can size it
	function showRecordsMap(tab){
		setTimeout(function(){
			drawRecordsMap(tab);
		}, 300);
	}

	function drawRecordsMap(tab){
		let holder = recordMaps[tab];
		if(!holder) return false;

		if(holder.map === null){
			holder.map = L.map(holder.container).setView([0.569525, 34.558376], 5);
			L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
				attribution: '&copy; <a href="https://osm.org/copyright">OpenStreetMap</a> contributors'
			}).addTo(holder.map);
			holder.markers = L.markerClusterGroup();
			holder.map.addLayer(holder.markers);
		}

		holder.markers.clearLayers();

		let points = [];
		for (var i = 0; i < holder.records.length; i++) {
			const record = holder.records[i];
			let lat = parseFloat(record['latitude']),
			lng = parseFloat(record['longitude']);

			// A record without location details cannot be plotted
			if(isNaN(lat) || isNaN(lng)) continue;

			let marker = L.marker([lat, lng]);
			marker.bindPopup(recordMapPopup(record, lat, lng));
			holder.markers.addLayer(marker);
			points.push([lat, lng]);
		}

		// Leaflet can only measure the container once it is on screen
		holder.map.invalidateSize();
		if(points.length > 0){
			holder.map.fitBounds(points, { maxZoom: 15, padding: [20, 20] });
		}

		$('#' + holder.info).text(points.length + ' of ' + holder.records.length + ' records have location details.');
	}

	function recordMapPopup(record, lat, lng){
		let popup = '';
		if(record['added_by']) popup += 'Uploaded By: ' + escapeMapText(record['added_by']) + '<br>';
		if(record['added_datetime']) popup += 'Uploaded On: ' + escapeMapText(record['added_datetime']) + '<br>';
		popup += 'Latitude: ' + lat + ', Longitude: ' + lng;

		return popup;
	}

	// Escape a value before it is placed inside markup
	function escapeMapText(value){
		if(value === null || value === undefined) return '';
		return $('<div>').text(value).html();
	}

	// Escape a value before it is placed inside an html attribute
	function escapeAttrValue(value){
		if(value === null || value === undefined) return '';
		return $('<div>').text(value).html().replace(/"/g, '&quot;');
	}

	// Build the "Map View" cell that is shown next to the latitude/longitude columns
	function mapViewCell(record){
		if(!record['latitude'] || !record['longitude']){
			return `<td class="text-center">N/A</td>`;
		}

		let label = '';
		if(record['added_by']) label += 'Uploaded By: ' + record['added_by'];
		if(record['added_datetime']) label += (label != '' ? '<br>' : '') + 'Uploaded On: ' + record['added_datetime'];

		let cell = `<td class="text-center">`;
		cell += `<button type="button" class="btn btn-sm btn-submit text-white" title="View this record on the map"`;
		cell += ` data-lat="` + escapeAttrValue(record['latitude']) + `"`;
		cell += ` data-lng="` + escapeAttrValue(record['longitude']) + `"`;
		cell += ` data-label="` + escapeAttrValue(label) + `"`;
		cell += ` onclick="openMapPopup(this);"><i class="fa fa-map-marker"></i> View</button>`;
		cell += `</td>`;

		return cell;
	}

	// Show the location of a single record on the map
	function openMapPopup(elem){
		let lat = parseFloat(elem.getAttribute('data-lat')),
		lng = parseFloat(elem.getAttribute('data-lng'));

		if(isNaN(lat) || isNaN(lng)){
			$.toast({
				heading: 'Error!',
				text: 'This record does not have valid location details.',
				icon: 'error'
			});
			return false;
		}

		recordLocationData = {
			lat: lat,
			lng: lng,
			label: elem.getAttribute('data-label')
		};

		$('#map_coordinates').text('Latitude: ' + lat + ', Longitude: ' + lng);
		$('#map_google_link').attr('href', 'https://www.google.com/maps/search/?api=1&query=' + lat + ',' + lng);
		$('#MapModal').modal('show');
	}

	// The map can only be drawn once the modal is visible, otherwise leaflet
	// cannot calculate the size of its container
	$('#MapModal').on('shown.bs.modal', function(){
		if(recordLocationData === null) return;

		if(recordLocationMap === null){
			recordLocationMap = L.map('map_element');
			L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
				attribution: '&copy; <a href="https://osm.org/copyright">OpenStreetMap</a> contributors'
			}).addTo(recordLocationMap);
		}

		if(recordLocationMarker !== null){
			recordLocationMap.removeLayer(recordLocationMarker);
			recordLocationMarker = null;
		}

		recordLocationMap.setView([recordLocationData.lat, recordLocationData.lng], 15);
		recordLocationMarker = L.marker([recordLocationData.lat, recordLocationData.lng]).addTo(recordLocationMap);
		if(recordLocationData.label){
			recordLocationMarker.bindPopup(recordLocationData.label).openPopup();
		}
		recordLocationMap.invalidateSize();
	});

	$('#mapview-tab').on('click', function(){
		// loadAllLocationData(null);
		setTimeout(function(){
			map.invalidateSize()
		}, 500);
	})
		
        var addressPoints = [
            [-1.286389, 36.817223, "<b>Task Name :</b>  Livestock Headcount <br> <b>Assigned To: </b> Pam@wy <br> <b>Contributor Role:</b> Farmer <br> <b>Status:</b> Rejected <br> <b>Cluster:</b> Afar <br> <b>Country:</b> Ethiopia <br> <b>Schedule:</b> 03/08/2022 <br> <b>Recurrent:</b> 06/08/2022 "],
            [0.569525, 34.558376, "<b>Task Name :</b>  Livestock Headcount <br> <b>Assigned To: </b> Pam@wy <br> <b>Contributor Role:</b> Farmer <br> <b>Status:</b> Rejected <br> <b>Cluster:</b> Afar <br> <b>Country:</b> Ethiopia <br> <b>Schedule:</b> 03/08/2022 <br> <b>Recurrent:</b> 06/08/2022 "],
            [-0.091702, 34.767956, "<b>Task Name :</b>  Livestock Headcount <br> <b>Assigned To: </b> Pam@wy <br> <b>Contributor Role:</b> Farmer <br> <b>Status:</b> Rejected <br> <b>Cluster:</b> Afar <br> <b>Country:</b> Ethiopia <br> <b>Schedule:</b> 03/08/2022 <br> <b>Recurrent:</b> 06/08/2022 "],
            [1.019089, 35.002304, "<b>Task Name :</b>  Livestock Headcount <br> <b>Assigned To: </b> Pam@wy <br> <b>Contributor Role:</b> Farmer <br> <b>Status:</b> Rejected <br> <b>Cluster:</b> Afar <br> <b>Country:</b> Ethiopia <br> <b>Schedule:</b> 03/08/2022 <br> <b>Recurrent:</b> 06/08/2022 "],
            [-4.043740, 39.658871, "<b>Task Name :</b>  Livestock Headcount <br> <b>Assigned To: </b> Pam@wy <br> <b>Contributor Role:</b> Farmer <br> <b>Status:</b> Rejected <br> <b>Cluster:</b> Afar <br> <b>Country:</b> Ethiopia <br> <b>Schedule:</b> 03/08/2022 <br> <b>Recurrent:</b> 06/08/2022 "],
            [0.514277, 35.269779, "<b>Task Name :</b>  Livestock Headcount <br> <b>Assigned To: </b> Pam@wy <br> <b>Contributor Role:</b> Farmer <br> <b>Status:</b> Rejected <br> <b>Cluster:</b> Afar <br> <b>Country:</b> Ethiopia <br> <b>Schedule:</b> 03/08/2022 <br> <b>Recurrent:</b> 06/08/2022 "],
            [-3.219186, 40.116890, "<b>Task Name :</b>  Livestock Headcount <br> <b>Assigned To: </b> Pam@wy <br> <b>Contributor Role:</b> Farmer <br> <b>Status:</b> Rejected <br> <b>Cluster:</b> Afar <br> <b>Country:</b> Ethiopia <br> <b>Schedule:</b> 03/08/2022 <br> <b>Recurrent:</b> 06/08/2022 "],
            [-0.717178, 36.431026, "<b>Task Name :</b>  Livestock Headcount <br> <b>Assigned To: </b> Pam@wy <br> <b>Contributor Role:</b> Farmer <br> <b>Status:</b> Rejected <br> <b>Cluster:</b> Afar <br> <b>Country:</b> Ethiopia <br> <b>Schedule:</b> 03/08/2022 <br> <b>Recurrent:</b> 06/08/2022 "],
           
        ];

        var map = L.map('map').setView([0.569525, 34.558376], 5);

        L.tileLayer('http://{s}.tile.osm.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="http://osm.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        var markers = L.markerClusterGroup();

        for (var i = 0; i < addressPoints.length; i++) {
            var a = addressPoints[i];
            var title = a[2];
            var marker = L.marker(new L.LatLng(a[0], a[1]), {
                title: title
            });
            marker.bindPopup(title);
            markers.addLayer(marker);
        }

        map.addLayer(markers);
    </script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.15.5/dist/sweetalert2.min.js"></script>
<script>
	//Handle checkall on click
	$('body').on('change', '.checkall_sub', function(event) {
		var elem = $(this);

		if (elem.is(":checked")) {
			$('body').find('[name="check_sub[]"]').filter(function () {
                return !this.disabled
            }).prop('checked', true);
			var totalChecked = $('body').find('[name="check_sub[]"]:checked').length;
			if (totalChecked > 0) {
				$('.delete, .verify').removeClass('hidden');
			} else {
				$('.delete, .verify').addClass('hidden');
				$('body').find('[class="checkall_sub"]').prop('checked', false);
			}
		} else {
			$('.delete, .verify').addClass('hidden');
			$('body').find('[name="check_sub[]"]').prop('checked', false);
		}
	});
	//Handle check on change
	$('body').on('change', '[name="check_sub[]"]', function(event) {
		var totalChecked = $('body').find('[name="check_sub[]"]:checked').length;
		if (totalChecked > 0) {
			$('.delete, .verify').removeClass('hidden');
		} else {
			$('.delete, .verify').addClass('hidden');
		}
	});

	//Handle verify button click
	$('body').on('click', 'button.verify', function(event) {
		var elem = $(this),
			status = elem.data('status');

		var formData = new FormData($('#moderateVerifyDataForm')[0]);
		formData.append('status', elem.data('status'));
		$('body').find('button.verify').prop('disabled', true);
		if(status == 3){
			// Swal.fire({
			// 	title: "Are you sure you want to reject?",
			// 	type: "warning!",
			// 	text: "Remarks for Rejection",
            //     input: "select",
            //     inputOptions: {
            //         'Poor Picture Quality': 'Poor Picture Quality',
            //         'Wrong location': 'Wrong location',
            //         'Value out of range': 'Value out of range',
			// 		'Others': 'Others'
            //     },
			// 	showCancelButton: true,
			// 	confirmButtonClass: "btn-danger",
			// 	confirmButtonColor: '#fa2428',
			// 	confirmButtonText: "Yes, Reject!",
			// 	closeOnConfirm: false,
			// 	inputPlaceholder: "Select Reason",
			// 	validationMessage : "Select a Reason",
			// 	preConfirm: (value) => {
			// 		return new Promise((res,rej)=> res(value))
			// 		.then(response => {
			// 			console.log(response);
			// 			if (!response) {
			// 			throw new Error("please provide reason")
			// 			}
			// 			return response
			// 		})
			// 		.catch(error => {
			// 			Swal.showValidationMessage(`${error}`)
			// 		})
			// 	}
            // }).then((result) => {
            //     if (result.isConfirmed) {
            //         // User clicked Confirm
			// 		if(result.value){
			// 			formData.append('rejected_remarks', result.value);
			// 			verifyData(formData, status);
			// 		}else{
			// 			Swal.showValidationError("error");
			// 		}
					
            //     } else {
            //         // User clicked Cancel
			// 		$('body').find('button.verify').prop('disabled', false)
            //     }
            // });
			Swal.fire({
					title: "Are you sure you want to reject?",
					type: "warning!",
					text: "Remarks for Rejection",
					showCancelButton: true,
					confirmButtonClass: "btn-danger",
					confirmButtonColor: '#fa2428',
					confirmButtonText: "Yes, Reject!",
					closeOnConfirm: false,
					html:
					'Remarks for Rejection :<select id="option-select" class="swal2-input">' +
						'<option value="">Select remark for rejection</option>' +
						'<option value="Poor Picture Quality">Poor Picture Quality</option>' +
						'<option value="Wrong location">Wrong location</option>' +
						'<option value="Value out of range">Value out of range</option>' +
						'<option value="other">Other</option>' +
					'</select>' +
					'<div id="text-box-container" style="display:none;">' +
						'<input id="text-box" class="swal2-input" placeholder="Specify the details">' +
					'</div>',
					didOpen: () => {
						const optionSelect = document.getElementById('option-select');
						const textBoxContainer = document.getElementById('text-box-container');
						const textBox = document.getElementById('text-box');

						optionSelect.addEventListener('change', () => {
							Swal.resetValidationMessage();
							if (optionSelect.value === 'other') {
								textBoxContainer.style.display = 'block';
							} else {
								textBoxContainer.style.display = 'none';
							}
						});
					},
					inputPlaceholder: "Select Reason",
					validationMessage : "Select a Reason",
					preConfirm: () => {
						return new Promise((res,rej)=> res())
						.then(response => {
							
							if (!document.getElementById('option-select').value) {
								throw new Error("please select one Remark for Rejection")
							}else{
								if(document.getElementById('option-select').value =='other'){
									if (!document.getElementById('text-box').value) {
										throw new Error("Please specify the details")
									}
								}
							}
							// return response
							if(document.getElementById('option-select').value == 'other'){
								return document.getElementById('text-box').value
							}else{
								return document.getElementById('option-select').value
							}
						})
						.catch(error => {
							Swal.showValidationMessage(`${error}`)
						})
					}
				}).then((result) => {
					if (result.isConfirmed) {
						// User clicked Confirm
						if(result.value){
							
							formData.append('rejected_remarks', result.value);
							verifyData(formData, status);
							
						}else{
							Swal.showValidationError("error");
						}
						
					} else {
						// User clicked Cancel
						$('body').find('button.verify').prop('disabled', false)
					}
				});	
		}else{
			verifyData(formData, status);
		}
	});
	// $this->uri->segment(3)
	function verifyData(formData, status) {
		$.ajax({
			url: '<?php echo base_url(); ?>reports/verify_respondent/<?php echo $this->uri->segment(3); ?>',
			type: 'POST',
			data: formData,
			processData: false,
			contentType: false,
			// complete: function(data) {
			// 	var ajaxData = [];
			// 	var csrfData = JSON.parse(data.responseText);
			// 	ajaxData[csrfData.csrfName] = csrfData.csrfHash;
			// 	if (csrfData.csrfName && $('input[name="' + csrfData.csrfName + '"]').length > 0) {
			// 		$('input[name="' + csrfData.csrfName + '"]').val(csrfData.csrfHash);
			// 	}
			// },
			error: function() {
				$('body').find('button.verify').prop('disabled', false);
				$.toast({
					heading: 'Network Error!',
					text: 'Could not establish connection to server. Please refresh the page and try again.',
					icon: 'error'
				});
			},
			success: function(data) {
				var data = JSON.parse(data);

				// If session error exists
				if (data.session_err == 1) {
					$.toast({
						heading: 'Session Error!',
						text: data.msg,
						icon: 'error'
					});
					$('body').find('button.verify').prop('disabled', false);
				}

				if (data.status == 1) {
					// If update completed
					$.toast({
						heading: 'Success!',
						text: data.msg,
						icon: 'success',
						afterHidden: function() {
							$('body').find('button.verify').prop('disabled', false);

							var verifyText = '';
							if (status == 2) verifyText = '<i class="fa fa-2x fa-check-square-o text-success"></i>';
							if (status == 3) verifyText = '<i class="fa fa-2x fa-times text-danger"></i>';

							if (data.verified_role == 6) {
								$('body').find('[name="check_sub[]"]:checked').each(function(index) {
									$(this).parent().next().next().html(data.verified_by + " " + verifyText);
									$(this).trigger('click');
								});
							}
							if (data.verified_role == 7) {
								$('body').find('[name="check_sub[]"]:checked').each(function(index) {
									// $(this).parent().next().next().html(verifyText);
									$(this).parent().next().next().next().html(data.verified_by + " " + verifyText);
									$(this).trigger('click');
								});
							} else {
								$('body').find('[name="check_sub[]"]:checked').each(function(index) {
									$(this).parent().next().next().next().html(data.verified_by + " " + verifyText);
									$(this).trigger('click');
								});
							}
						}
					});
				} else if (data.status == 0) {
					$.toast({
						heading: 'Error!',
						text: data.msg,
						icon: 'error'
					});
					$('body').find('button.verify').prop('disabled', false);
				}
			}
		});
	}
</script>


<!-- export data js -->
<script src="<?php echo base_url(); ?>include/js/xlsx.full.min.js"></script>
<script>
	function exportToXcel(name,data){
		const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(data);
        XLSX.utils.book_append_sheet(wb, ws, name);
        XLSX.writeFile(wb, name+'.xlsx');
	}
	function exportXcel() {
		$("#export_sub").prop('disabled', true);
        $("#export_sub").html("Please wait ...");

		var country_id = $('select[name="country_id"]').val();
		var uai_id = $('select[name="uai_id"]').val();
		var sub_location_id = $('select[name="sub_location_id"]').val();
		var cluster_id = $('select[name="cluster_id"]').val();
		var contributor_id = $('select[name="contributor_id"]').val();
		var respondent_id = $('select[name="respondent_id"]').val();
		var start_date=$('input[name="start_date_vsd"]').val();
        var end_date=$('input[name="end_date_vsd"]').val();
		// var survey_id = <?php echo $this->uri->segment(3); ?>;
		
		
		var query_data = {
			country_id: country_id,
			uai_id: uai_id,
			sub_location_id: sub_location_id,
			cluster_id: cluster_id,
			contributor_id: contributor_id,
			respondent_id: respondent_id,
			start_date : start_date,
            end_date : end_date,
			// survey_id: survey_id,
			// survey_type: survey_type,
			pa_verified_status:null,
			pagination:null
		};
		
		$.ajax({
			url: "<?php echo base_url(); ?>reports/get_submited_household_data/",
			data: query_data,
			type: "POST",
			dataType: "JSON",
			error: function() {
				$.toast({
					heading: 'Error!',
					text: response.msg,
					icon: 'error'
				});
			},
			success: function(response) {
				if (response.status == 0) {
					$.toast({
						heading: 'Error!',
						text: response.msg,
						icon: 'error'
					});
					$('#submited_body').html('<h4 class="text-center">No data Found</h4>');
					return false;
				}
				var role = response.user_role;
				var fields = response.fields;
				var submitedData = response.submited_data;
				var lkp_country = response.lkp_country;
				var lkp_cluster = response.lkp_cluster;
				var lkp_uai = response.lkp_uai;
				var lkp_sub_location = response.lkp_sub_location;
				var lkp_location_type = response.lkp_location_type;
				var lkp_animal_type_lactating = response.lkp_animal_type_lactating;
				var respondent_name = response.respondent_name;
				var lkp_education_level = response.lkp_education_level;
				var lkp_occupation = response.lkp_occupation;
				var lkp_market = response.lkp_market;
				var lkp_transport_means = response.lkp_transport_means;
				var lkp_group = response.lkp_group;
				var lkp_issues_imapct_on_household = response.lkp_issues_imapct_on_household;

				// var myArray = $.makeArray({ foo: "bar", hello: "world
				var verified_list = $.makeArray({"1":"Submitted","2":"Approved","3":"Rejected"});
				var genders = $.makeArray({"1":"Female","2":"Male","3":"Other"});
				const lkpData = {};

				const countries = {};
				for (let sid = 0; sid < lkp_country.length; sid++) {
					const element = lkp_country[sid];
					countries[element.country_id] = element.name;
				}
				const uais = {};
				for (let uaiid = 0; uaiid < lkp_uai.length; uaiid++) {
					const element = lkp_uai[uaiid];
					uais[element.uai_id] = element.uai;
				}
				const subLocations = {};
				for (let sbid = 0; sbid < lkp_sub_location.length; sbid++) {
					const element = lkp_sub_location[sbid];
					subLocations[element.sub_loc_id] = element.location_name;
				}
				const clusters = {};
				for (let cid = 0; cid < lkp_cluster.length; cid++) {
					const element = lkp_cluster[cid];
					clusters[element.cluster_id] = element.name;
				}

				const locationtypes = {};
				for (let lt = 0; lt < lkp_location_type.length; lt++) {
					const element = lkp_location_type[lt];
					locationtypes[element.location_id] = element.name;
				}
				const markets = {};
				for (let mi = 0; mi < lkp_market.length; mi++) {
					const element = lkp_market[mi];
					markets[element.market_id] = element.name;
				}
				const animaltypelactatings = {};
				for (let akey = 0; akey < lkp_animal_type_lactating.length; akey++) {
					const element = lkp_animal_type_lactating[akey];
					animaltypelactatings[element.animal_type_lactating_id] = element.name;
				}
				const educationlevels = {};
				for (let ekey = 0; ekey < lkp_education_level.length; ekey++) {
					const element = lkp_education_level[ekey];
					educationlevels[element.edu_id] = element.name;
				}
				const occupations = {};
				for (let okey = 0; okey < lkp_occupation.length; okey++) {
					const element = lkp_occupation[okey];
					occupations[element.occu_id] = element.name;
				}
				const transportMeans = {};
				for (let cp = 0; cp < lkp_transport_means.length; cp++) {
					const element = lkp_transport_means[cp];
					transportMeans[element.transport_id] = element.name;
				}
				const groups = {};
				for (let gp = 0; gp < lkp_group.length; gp++) {
					const element = lkp_group[gp];
					groups[element.group_id] = element.name;
				}
				const imapcts = {};
				for (let ikey = 0; ikey < lkp_issues_imapct_on_household.length; ikey++) {
					const element = lkp_issues_imapct_on_household[ikey];
					imapcts[element.id] = element.name;
				}
				
				// const lrBodyConditions = {};
				// for (let cp = 0; cp < lkp_lr_body_condition.length; cp++) {
				// 	const element = lkp_lr_body_condition[cp];
				// 	lrBodyConditions[element.id] = element.name;
				// }
				// const srBodyConditions = {};
				// for (let cp = 0; cp < lkp_sr_body_condition.length; cp++) {
				// 	const element = lkp_sr_body_condition[cp];
				// 	srBodyConditions[element.id] = element.name;
				// }
				// const animalTypes = {};
				// for (let cp = 0; cp < lkp_animal_type.length; cp++) {
				// 	const element = lkp_animal_type[cp];
				// 	animalTypes[element.animal_type_id] = element.name;
				// }
				// const animalHerdTypes = {};
				// for (let cp = 0; cp < lkp_animal_herd_type.length; cp++) {
				// 	const element = lkp_animal_herd_type[cp];
				// 	animalHerdTypes[element.id] = element.name;
				// }
				// const foodGroups = {};
				// for (let cp = 0; cp < lkp_food_groups.length; cp++) {
				// 	const element = lkp_food_groups[cp];
				// 	foodGroups[element.id] = element.name;
				// }
				// const transectPastures = {};
				// for (let cp = 0; cp < lkp_transect_pasture.length; cp++) {
				// 	const element = lkp_transect_pasture[cp];
				// 	transectPastures[element.id] = element.name;
				// }
				// const dryWetPastures = {};
				// for (let cp = 0; cp < lkp_dry_wet_pasture.length; cp++) {
				// 	const element = lkp_dry_wet_pasture[cp];
				// 	dryWetPastures[element.id] = element.name;
				// }
				

				// const branchs = {};
				// for (let bkey = 0; bkey < branch_list.length; bkey++) {
				// 	const element = branch_list[bkey];
				// 	branchs[element.branch_id] = element.branch_name;
				// }
				// const banks = {};
				// for (let bnkey = 0; bnkey < bank_list.length; bnkey++) {
				// 	const element = bank_list[bnkey];
				// 	banks[element.bank_id] = element.bank_name;
				// }

				let xcelData = [];
				let xcelHeader = [];
				let tableHeaderFields = [];

				
				
				xcelHeader.push("S.No.")
				tableHeaderFields.push('sno')

				xcelHeader.push(...['Country','UAI','Sub Location','Cluster','Respondent','First Name','Last Name','Phone Number','Email','Date Of Birth','Please enter the HHID as indicated on the roster','Do you have any questions?','Do you agree to participate in the study?','What is the name of the household head?','Is household head married?','household head spouse name','Dose the household head know their AGE or YEAR OF BIRTH?','household head OF BIRTH?','What is the age of the household head?','Household heads gender?','Do you gave an ID?','What is your National Identification number?','Do you or any member of this household own a mobile phone?','What is the type of phone?','What is the phone number you often use to communicate?','Your Mpesa number (For any taken/paments that we may give)','To whom does this number(Mpesa) belong?','How many members of this household own a mobile phone?','What is your highest level of education?','What is your current primary occupation?','Other occupation','How many household members are in the age group 5-17?','Of these, is there anyone suffering from disability?','Of these, is there anyone suffering from chronic illness?','How many household members are in the age group 18-65?','Of these, is there anyone suffering from disability?','Of these, is there anyone suffering from chronic illness?','How many household members are 66 and above years?','How many household members are below 5 years?','What is the name of child number?','What is sex?','When was born?','Age (in Months)','Is child suffering from any disability?','Is child suffering from any chronic illness?','Crop Profile','What is the main source of labour for your livestock production?','What is the CLOSEST/COMMONLY used livestock market name?','What is the CLOSEST/COMMONLY used livestock market (in kilometers)?','What is the common means of transport to the CLOSEST/COMMONLY used livestock market?','How long does it to take you to bring your livestock to the CLOSEST/COMMONLY used market (in minutes) by $ {transport_means_label}?','How many Camels do you currently herd?','How many cattle do you currently herd?','How many goats do you currently herd?','How many sheep do you currently herd?','Do you ever use a satellite camp in a year?','Do you ever have livestock at base camp in a year?','How would you rate the current forage conditions in closter?','Does any member of your household own a motorbike?','Does any member of your household own a vehicle?','Does any member of your household participate in any of the following social groups?','Does your household practice farming?','If yes, what crops do you cultivate?','If yes, what crops do you cultivate? Others specify', 'What is the size of land that your households cultivate?','Which of these issues have severely impacted your household over the last 7 years?']);
				
				tableHeaderFields.push(...['country_id','uai_id','sub_location_id','cluster_id','username','first_name','last_name','mobile_number','email_id','dob','hhid','do_you_have_any_questions_txt','do_you_agree_to_participate_in_the_study','head_name','married','head_spouse_name','head_dob_knowledge','head_dob','head_age','head_gender','have_id','national_id','does_member_have_phone','phone_type','head_mobile_number','mpesa_no','number_belongs_to','total_member_have_phone','highest_education_level','current_primary_occupation','other_occupation','member_5_17','member_5_17_disable','member_5_17_chronic','member_18_65','member_18_65_disable','member_18_65_chronic','member_above_65','member_below_5','child_name','gender','child_dob','age','is_child_disable','child_chronically_ill','crop_profile','livestock_main_source_of_labour','live_stock_market_name','distance_between_home_market','transport_means','time_taken_to_market','total_camel','total_cattle','total_goat','total_sheep','ever_use_satellite_in_year','ever_use_livestock_in_year','current_forage_in_cluster','member_have_motorbike','member_have_vehicle','memner_of_group','household_practice_farming','crops_cultivate','crops_cultivate_other','size_households_cultivate','issues_severely_impacted_household']);
				
				
				xcelHeader.push(...['Latitude','Longitude','Uploaded By','Uploaded Datetime','Verification status']);
				tableHeaderFields.push(...['latitude','longitude','added_by','added_datetime','pa_verified_status']);


				if(submitedData.length > 0){
					const xcelBody = [];
					// var tableBody ="";
					
					for (let i=0; i<submitedData.length; i++){
						const elemnt = submitedData[i];
						const row = [];
						elemnt.sno = i+1;
						elemnt.country_id = countries[elemnt.country_id] || elemnt.country_id || "N/A";
						elemnt.uai_id = uais[elemnt.uai_id] || elemnt.uai_id || "N/A";
						elemnt.sub_location_id = subLocations[elemnt.sub_location_id] || elemnt.sub_location_id || "N/A";
						elemnt.cluster_id = clusters[elemnt.cluster_id] || elemnt.cluster_id || "N/A";
						// elemnt.cluster_id = locationtypes[elemnt.cluster_id] || elemnt.cluster_id || "N/A";
						elemnt.market_id = markets[elemnt.market_id] || elemnt.market_id || "N/A";
						elemnt.highest_education_level = educationlevels[elemnt.highest_education_level] || elemnt.highest_education_level || "N/A";
						elemnt.current_primary_occupation = occupations[elemnt.current_primary_occupation] || elemnt.current_primary_occupation || "N/A";
						elemnt.means_of_transport = transportMeans[elemnt.means_of_transport] || elemnt.means_of_transport || "N/A";
						elemnt.issues_severely_impacted_household = elemnt.issues_severely_impacted_household?.split('&#44;').map(d => imapcts[d] || d).join(', ') || elemnt.issues_severely_impacted_household || "N/A";
						elemnt.memner_of_group = elemnt.memner_of_group?.split('&#44;').map(d => groups[d] || d).join(', ') || elemnt.memner_of_group || "N/A";

						elemnt.pa_verified_status = verified_list[0][elemnt.pa_verified_status] || elemnt.pa_verified_status || "N/A";
						elemnt.gender_id = genders[0][elemnt.gender_id] || elemnt.gender_id || "N/A";
						for (let k = 0; k < tableHeaderFields.length; k++) {
							const key = tableHeaderFields[k];
							if(lkpData[key]){
								row.push(lkpData[key][elemnt[key]] || elemnt[key] || "N/A");
							}else{
								row.push(elemnt[key] || elemnt[key] || 'N/A')
							}
						}
						xcelBody.push(row);
					}
					xcelData.push(xcelHeader)
					xcelData.push(...xcelBody)
					exportToXcel("household", xcelData);
					$("#export_sub").prop('disabled', false);
                	$("#export_sub").html("Export data");
				}else{
					// comment
					// alert("No data for export");

					Swal.fire({
						title: 'Note!',
						text: 'No data for export.',
						icon: 'error',  // You can use 'success', 'error', 'warning', 'info', 'question'
						confirmButtonText: 'OK'
					});
					$("#export_sub").prop('disabled', false);
        			$("#export_sub").html("Export data");
				}
			}
		});		
	}
</script>
