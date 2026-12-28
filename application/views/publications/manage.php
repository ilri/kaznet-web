<style>
  .error {
    color: red;
    font-size: 13px;
  }
  .pub-badge {
    padding: 4px 10px;
    border-radius: 4px;
    color: #fff;
    font-size: 12px;
    font-weight: 600;
    text-transform: capitalize;
  }
  .pub-badge-report { background: #2F6FED; }
  .pub-badge-brief { background: #D9A441; }
  .pub-badge-dataset { background: #17C3B2; }
</style>

<!-- Add / Edit Publication Modal -->
<div id="PublicationModal" class="modal fade" role="dialog">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="PublicationModalTitle">Add Publication</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <?php echo form_open_multipart('', array('id' => 'PublicationForm', 'class' => 'form-group')); ?>
          <input type="hidden" name="id" value="">
          <div class="row">
            <div class="col-md-6 form-group">
              <label>Title</label> <span class="text-danger">*</span>
              <input type="text" name="title" class="form-control" placeholder="Publication title">
              <span class="title error"></span>
            </div>
            <div class="col-md-6 form-group">
              <label>Category</label> <span class="text-danger">*</span>
              <select name="category" class="form-control">
                <option value="report">Report</option>
                <option value="brief">Brief</option>
                <option value="dataset">Dataset</option>
              </select>
              <span class="category error"></span>
            </div>
            <div class="col-md-6 form-group">
              <label>Publish Date</label> <span class="text-danger">*</span>
              <input type="date" name="publish_date" class="form-control">
              <span class="publish_date error"></span>
            </div>
            <div class="col-md-6 form-group">
              <label>PDF File</label>
              <input type="file" name="file" class="form-control" accept="application/pdf">
              <small class="text-muted current-file-note"></small>
              <span class="file error"></span>
            </div>
            <div class="col-md-12 form-group">
              <label>External / Request Link</label>
              <input type="text" name="external_url" class="form-control" placeholder="https://… (used when no PDF is uploaded, e.g. a request-access link for datasets)">
            </div>
            <div class="col-md-12 form-group">
              <label>Description</label>
              <textarea name="description" class="form-control" rows="3" placeholder="Short description shown on the public Publications page"></textarea>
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
          <li class="breadcrumb-item active">Publications</li>
        </ol>
      </nav>
    </div>
    <div class="col-sm-12 col-md-12 col-lg-12">
      <div class="card mt-3 border-0">
        <div class="export_align" style="text-align:right;">
          <button type="button" class="btn btn-sm" style="background-color:#6F1B28;color:#fff;" id="addPublicationBtn">+ Add Publication</button>
        </div>
        <div class="table-responsive mt-3">
          <table id="publicationsTable" class="table table-striped" style="width:100%">
            <thead class="bg-dataTable">
              <tr>
                <th>No</th>
                <th>Title</th>
                <th>Category</th>
                <th>Publish Date</th>
                <th>Added By</th>
                <th>Resource</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if(count($publications) > 0) {
                foreach ($publications as $pkey => $pub) { ?>
                <tr data-id="<?php echo $pub['id']; ?>">
                  <td><?php echo ($pkey + 1); ?></td>
                  <td><?php echo htmlspecialchars($pub['title']); ?></td>
                  <td><span class="pub-badge pub-badge-<?php echo $pub['category']; ?>"><?php echo $pub['category']; ?></span></td>
                  <td><?php echo !empty($pub['publish_date']) ? date('M Y', strtotime($pub['publish_date'])) : ''; ?></td>
                  <td><?php echo trim($pub['first_name'] . ' ' . $pub['last_name']); ?></td>
                  <td>
                    <?php if(!empty($pub['file_name'])) { ?>
                      <a href="<?php echo base_url('uploads/publications/' . $pub['file_name']); ?>" target="_blank">PDF</a>
                    <?php } else if(!empty($pub['external_url'])) { ?>
                      <a href="<?php echo htmlspecialchars($pub['external_url']); ?>" target="_blank">Link</a>
                    <?php } else { ?>
                      <span class="text-muted">—</span>
                    <?php } ?>
                  </td>
                  <td>
                    <a href="javascript:void(0);" class="edit" data-id="<?php echo $pub['id']; ?>">Edit</a> |
                    <a href="javascript:void(0);" class="delete" data-id="<?php echo $pub['id']; ?>">Delete</a>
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
  $('#publicationsTable').DataTable();
});

function refreshCsrf(data){
  try {
    var csrfData = JSON.parse(data.responseText);
    if(csrfData.csrfName) {
      ajaxData[csrfData.csrfName] = csrfData.csrfHash;
    }
  } catch(e) {}
}

$('#addPublicationBtn').on('click', function(){
  $('#PublicationForm')[0].reset();
  $('#PublicationForm input[name="id"]').val('');
  $('#PublicationForm .current-file-note').text('');
  $('#PublicationForm .error').html('');
  $('#PublicationModalTitle').text('Add Publication');
  $('#PublicationModal').modal('show');
});

$('body').on('click', '.edit', function(){
  var id = $(this).data('id');
  $.ajax({
    url: '<?php echo base_url(); ?>Publications/get',
    data: Object.assign({ id: id }, ajaxData),
    type: 'POST',
    dataType: 'json',
    success: function(resp){
      if(!resp.data) return;
      var pub = resp.data;
      $('#PublicationForm')[0].reset();
      $('#PublicationForm .error').html('');
      $('#PublicationForm input[name="id"]').val(pub.id);
      $('#PublicationForm input[name="title"]').val(pub.title);
      $('#PublicationForm select[name="category"]').val(pub.category);
      $('#PublicationForm input[name="publish_date"]').val(pub.publish_date);
      $('#PublicationForm input[name="external_url"]').val(pub.external_url);
      $('#PublicationForm textarea[name="description"]').val(pub.description);
      $('#PublicationForm .current-file-note').text(pub.file_name ? ('Current file: ' + pub.file_name + ' (choose a new file to replace it)') : '');
      $('#PublicationModalTitle').text('Edit Publication');
      $('#PublicationModal').modal('show');
    }
  });
});

$('#PublicationForm').on('submit', function(event){
  event.preventDefault();
  var form = $(this);
  var formData = new FormData(this);
  for(var key in ajaxData) formData.append(key, ajaxData[key]);

  form.find('button[type="submit"]').prop('disabled', true).html('Saving...');

  $.ajax({
    url: '<?php echo base_url(); ?>Publications/save',
    type: 'POST',
    data: formData,
    processData: false,
    contentType: false,
    complete: function(data){
      refreshCsrf(data);
    },
    error: function(){
      $.toast({ heading: 'Network Error!', text: 'Could not establish connection to server. Please refresh the page and try again.', icon: 'error' });
      form.find('button[type="submit"]').prop('disabled', false).html('Save');
    },
    success: function(data){
      var data = JSON.parse(data);
      form.find('button[type="submit"]').prop('disabled', false).html('Save');

      if(data.session_err == 1) {
        $.toast({ heading: 'Session Error!', text: data.msg, icon: 'error' });
        return;
      }

      if(data.status > 0) {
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

$('body').on('click', '.delete', function(){
  var elem = $(this);
  var id = elem.data('id');
  swal({
    title: "Are you sure?",
    text: "You want to delete this publication?",
    type: "warning",
    showCancelButton: true,
    confirmButtonClass: "btn-danger",
    confirmButtonText: "Yes, delete it!"
  }, function(){
    $.ajax({
      url: '<?php echo base_url(); ?>Publications/delete',
      data: Object.assign({ id: id }, ajaxData),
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
