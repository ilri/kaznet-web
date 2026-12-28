<style>
  .error {
    color: red;
    font-size: 13px;
  }
</style>

<!-- Add / Edit Market Modal -->
<div id="MarketModal" class="modal fade" role="dialog">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="MarketModalTitle">Add Market</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <?php echo form_open('', array('id' => 'MarketForm', 'class' => 'form-group')); ?>
          <input type="hidden" name="market_id" value="">
          <div class="row">
            <div class="col-md-6 form-group">
              <label>Market Name</label> <span class="text-danger">*</span>
              <input type="text" name="name" class="form-control" placeholder="Market name">
              <span class="name error"></span>
            </div>
            <div class="col-md-6 form-group">
              <label>Code</label>
              <input type="text" name="code" class="form-control" placeholder="Market code (optional)">
              <span class="code error"></span>
            </div>
            <div class="col-md-6 form-group">
              <label>Country</label> <span class="text-danger">*</span>
              <select name="country_id" id="market_country_id" class="form-control">
                <option value="">....Select....</option>
                <?php foreach($countries as $country) { ?>
                  <option value="<?php echo $country['country_id']; ?>"><?php echo $country['name']; ?></option>
                <?php } ?>
              </select>
              <span class="country_id error"></span>
            </div>
            <div class="col-md-6 form-group">
              <label>Market Group</label>
              <select name="map_id" id="market_map_id" class="form-control">
                <option value="">Select Market Group (optional)</option>
              </select>
              <span class="map_id error"></span>
            </div>
            <div class="col-md-12 form-group">
              <label class="d-block">Location Type</label> <span class="text-danger">*</span>
              <div class="form-check-inline">
                <label class="form-check-label">
                  <input type="radio" class="form-check-input" name="loc_type" value="uai"> UAI
                </label>
              </div>
              <div class="form-check-inline">
                <label class="form-check-label">
                  <input type="radio" class="form-check-input" name="loc_type" value="cluster"> Cluster
                </label>
              </div>
              <span class="loc_type error d-block"></span>
            </div>
            <div class="col-md-6 form-group market-uai-group">
              <label>Unit Area of Identification</label> <span class="text-danger">*</span>
              <select name="uai_id" id="market_uai_id" class="form-control">
                <option value="">....Select....</option>
              </select>
              <span class="uai_id error"></span>
            </div>
            <div class="col-md-6 form-group market-cluster-group">
              <label>Cluster</label> <span class="text-danger">*</span>
              <select name="cluster_id" id="market_cluster_id" class="form-control">
                <option value="">....Select....</option>
              </select>
              <span class="cluster_id error"></span>
            </div>
            <div class="col-md-4 form-group">
              <label>Submission Days Allowed</label>
              <input type="number" min="0" name="submission_days_allowed" class="form-control" placeholder="e.g. 3">
              <span class="submission_days_allowed error"></span>
            </div>
            <div class="col-md-4 form-group">
              <label>Latitude</label>
              <input type="text" name="lat" class="form-control" placeholder="Latitude (optional)">
            </div>
            <div class="col-md-4 form-group">
              <label>Longitude</label>
              <input type="text" name="lng" class="form-control" placeholder="Longitude (optional)">
            </div>
            <div class="col-md-12 form-group">
              <label class="mb-0"><input type="checkbox" name="allow_multiple_submit_markets" value="1"> Allow multiple submit markets</label>
            </div>
          </div>
          <div class="row mt-2">
            <div class="col-md-12">
              <button type="button" class="btn btn-danger float-right" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-success float-right mr-1">Save</button>
            </div>
          </div>
        <?php echo form_close(); ?>
      </div>
    </div>
  </div>
</div>

<!-- Main content -->
<div class="container-fluid">
  <div class="row">
    <div class="col-sm-12 col-md-12 col-lg-12 mt-3">
      <nav>
        <ol class="breadcrumb mb-0 bg-transparent">
          <li class="breadcrumb-item active">Market</li>
        </ol>
      </nav>
    </div>
    <div class="col-sm-12 col-md-12 col-lg-12">
      <div class="card mt-3 border-0">
        <div class="export_align" style="text-align:right;">
          <button type="button" class="btn btn-sm" style="background-color:#6F1B28;color:#fff;" id="addMarketBtn">+ Add Market</button>
        </div>
        <div class="table-responsive mt-3">
          <table id="marketTable" class="table table-striped" style="width:100%">
            <thead class="bg-dataTable">
              <tr>
                <th>No</th>
                <th>Name</th>
                <th>Code</th>
                <th>Country</th>
                <th>Location</th>
                <th>Submission Days Allowed</th>
                <th>Multiple Submit</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if(count($markets) > 0) {
                foreach ($markets as $mkey => $market) { ?>
                <tr data-id="<?php echo $market['market_id']; ?>">
                  <td><?php echo ($mkey + 1); ?></td>
                  <td><?php echo htmlspecialchars($market['name']); ?></td>
                  <td><?php echo htmlspecialchars($market['code']); ?></td>
                  <td><?php echo htmlspecialchars($market['country_name']); ?></td>
                  <td><?php echo $market['uai_name'] ? htmlspecialchars($market['uai_name']).' (UAI)' : ($market['cluster_name'] ? htmlspecialchars($market['cluster_name']).' (Cluster)' : '—'); ?></td>
                  <td><?php echo $market['submission_days_allowed'] !== null ? htmlspecialchars($market['submission_days_allowed']) : '—'; ?></td>
                  <td><?php echo $market['allow_multiple_submit_markets'] == 1 ? 'Yes' : 'No'; ?></td>
                  <td><?php echo $market['status'] == 1 ? '<span class="text-success">Active</span>' : '<span class="text-danger">Inactive</span>'; ?></td>
                  <td>
                    <a href="javascript:void(0);" class="edit" data-id="<?php echo $market['market_id']; ?>">Edit</a> |
                    <a href="javascript:void(0);" class="toggle-status" data-id="<?php echo $market['market_id']; ?>" data-status="<?php echo $market['status']; ?>">
                      <?php echo $market['status'] == 1 ? 'Deactivate' : 'Activate'; ?>
                    </a>
                  </td>
                </tr>
                <?php }
              } ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
var ajaxData = { '<?php echo $this->security->get_csrf_token_name(); ?>' : '<?php echo $this->security->get_csrf_hash(); ?>' };

$(document).ready(function(){
  $('#marketTable').DataTable();
});

function refreshCsrf(data){
  try {
    var csrfData = JSON.parse(data.responseText);
    if(csrfData.csrfName) {
      ajaxData[csrfData.csrfName] = csrfData.csrfHash;
    }
  } catch(e) {}
}

function toggleLocTypeFields(){
  var locType = $('input[name="loc_type"]:checked').val();
  if(locType == 'uai') {
    $('.market-uai-group').show();
    $('.market-cluster-group').hide();
    $('#market_cluster_id').val('');
  } else if(locType == 'cluster') {
    $('.market-cluster-group').show();
    $('.market-uai-group').hide();
    $('#market_uai_id').val('');
  } else {
    $('.market-uai-group, .market-cluster-group').hide();
  }
}

function loadCountryDependents(countryId, selected){
  selected = selected || {};
  $.ajax({
    url: '<?php echo base_url(); ?>reports/getUaiByCountry',
    type: 'POST',
    dataType: 'html',
    data: Object.assign({ country_id: countryId }, ajaxData),
    success: function(html){
      $('#market_uai_id').html(html);
      if(selected.uai_id) $('#market_uai_id').val(selected.uai_id);
    }
  });
  $.ajax({
    url: '<?php echo base_url(); ?>reports/getClusterByCountry',
    type: 'POST',
    dataType: 'html',
    data: Object.assign({ country_id: countryId }, ajaxData),
    success: function(html){
      $('#market_cluster_id').html(html);
      if(selected.cluster_id) $('#market_cluster_id').val(selected.cluster_id);
    }
  });
  $.ajax({
    url: '<?php echo base_url(); ?>location/get_market_map_options',
    type: 'POST',
    dataType: 'html',
    data: Object.assign({ country_id: countryId }, ajaxData),
    success: function(html){
      $('#market_map_id').html(html);
      if(selected.map_id) $('#market_map_id').val(selected.map_id);
    }
  });
}

$('body').on('change', '#market_country_id', function(){
  loadCountryDependents($(this).val());
});

$('body').on('change', 'input[name="loc_type"]', function(){
  toggleLocTypeFields();
});

$('#addMarketBtn').on('click', function(){
  $('#MarketForm')[0].reset();
  $('#MarketForm input[name="market_id"]').val('');
  $('#MarketForm .error').html('');
  $('#market_uai_id').html('<option value="">....Select....</option>');
  $('#market_cluster_id').html('<option value="">....Select....</option>');
  $('#market_map_id').html('<option value="">Select Market Group (optional)</option>');
  toggleLocTypeFields();
  $('#MarketModalTitle').text('Add Market');
  $('#MarketModal').modal('show');
});

$('body').on('click', '.edit', function(){
  var id = $(this).data('id');
  $.ajax({
    url: '<?php echo base_url(); ?>location/get_market',
    data: Object.assign({ market_id: id }, ajaxData),
    type: 'POST',
    dataType: 'json',
    success: function(resp){
      if(!resp.data) return;
      var market = resp.data;
      $('#MarketForm')[0].reset();
      $('#MarketForm .error').html('');
      $('#MarketForm input[name="market_id"]').val(market.market_id);
      $('#MarketForm input[name="name"]').val(market.name);
      $('#MarketForm input[name="code"]').val(market.code);
      $('#MarketForm input[name="submission_days_allowed"]').val(market.submission_days_allowed);
      $('#MarketForm input[name="lat"]').val(market.lat);
      $('#MarketForm input[name="lng"]').val(market.lng);
      $('#MarketForm input[name="allow_multiple_submit_markets"]').prop('checked', market.allow_multiple_submit_markets == 1);
      $('#market_country_id').val(market.country_id);

      var locType = market.uai_id ? 'uai' : (market.cluster_id ? 'cluster' : '');
      $('input[name="loc_type"][value="' + locType + '"]').prop('checked', true);
      toggleLocTypeFields();

      if(market.country_id) {
        loadCountryDependents(market.country_id, {
          uai_id: market.uai_id,
          cluster_id: market.cluster_id,
          map_id: market.map_id
        });
      }

      $('#MarketModalTitle').text('Edit Market');
      $('#MarketModal').modal('show');
    }
  });
});

$('#MarketForm').on('submit', function(event){
  event.preventDefault();
  var form = $(this);
  var formData = form.serializeArray();
  for(var key in ajaxData) formData.push({ name: key, value: ajaxData[key] });

  form.find('button[type="submit"]').prop('disabled', true).html('Saving...');

  $.ajax({
    url: '<?php echo base_url(); ?>location/save_market',
    type: 'POST',
    dataType: 'json',
    data: $.param(formData),
    complete: function(data){
      refreshCsrf(data);
    },
    error: function(){
      $.toast({ heading: 'Network Error!', text: 'Could not establish connection to server. Please refresh the page and try again.', icon: 'error' });
      form.find('button[type="submit"]').prop('disabled', false).html('Save');
    },
    success: function(data){
      form.find('button[type="submit"]').prop('disabled', false).html('Save');

      if(data.session_err == 1) {
        $.toast({ heading: 'Session Error!', text: data.msg, icon: 'error' });
        return;
      }

      if(data.status > 0) {
        form.find('.error').html('');
        for(var key in data) {
          var errorContainer = form.find(`.${key}.error`);
          if(errorContainer.length !== 0) errorContainer.html(data[key]);
        }
        return;
      }

      if(data.insertstatus == 1) {
        $.toast({
          heading: 'Success!',
          text: data.msg,
          icon: 'success',
          afterHidden: function(){ window.location.reload(); }
        });
      } else {
        $.toast({ heading: 'Error!', text: data.msg, icon: 'error' });
      }
    }
  });
});

$('body').on('click', '.toggle-status', function(){
  var elem = $(this);
  var id = elem.data('id');
  var isActive = elem.data('status') == 1;
  swal({
    title: "Are you sure?",
    text: isActive ? "You want to deactivate this market?" : "You want to activate this market?",
    type: "warning",
    showCancelButton: true,
    confirmButtonClass: "btn-danger",
    confirmButtonText: isActive ? "Yes, deactivate it!" : "Yes, activate it!"
  }, function(){
    $.ajax({
      url: '<?php echo base_url(); ?>location/toggle_market_status',
      data: Object.assign({ market_id: id }, ajaxData),
      type: 'POST',
      dataType: 'json',
      complete: function(data){ refreshCsrf(data); },
      error: function(){
        $.toast({ heading: 'Network Error!', text: 'Could not establish connection to server. Please refresh the page and try again.', icon: 'error' });
      },
      success: function(data){
        if(data.status == 0) {
          $.toast({ heading: 'Error!', text: data.msg, icon: 'error' });
          return;
        }
        $.toast({
          heading: 'Success!',
          text: data.msg,
          icon: 'success',
          afterHidden: function(){ window.location.reload(); }
        });
      }
    });
  });
});
</script>
