<style>
  .error {
    color: red;
    font-size: 13px;
  }
  .blog-thumb-preview {
    width: 60px;
    height: 40px;
    object-fit: cover;
    border-radius: 4px;
  }
</style>

<!-- Add / Edit Blog Post Modal -->
<div id="BlogModal" class="modal fade" role="dialog">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="BlogModalTitle">Add Blog Post</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <?php echo form_open_multipart('', array('id' => 'BlogForm', 'class' => 'form-group')); ?>
          <input type="hidden" name="id" value="">
          <div class="row">
            <div class="col-md-8 form-group">
              <label>Title</label> <span class="text-danger">*</span>
              <input type="text" name="title" class="form-control" placeholder="Post title">
              <span class="title error"></span>
            </div>
            <div class="col-md-4 form-group">
              <label>Category</label>
              <select name="category" class="form-control">
                <option value="">— Select —</option>
                <option value="Field Notes">Field Notes</option>
                <option value="Product">Product</option>
                <option value="Rangeland">Rangeland</option>
                <option value="Community">Community</option>
                <option value="Market">Market</option>
              </select>
              <span class="category error"></span>
            </div>
            <div class="col-md-4 form-group">
              <label>Publish Date</label> <span class="text-danger">*</span>
              <input type="date" name="publish_date" class="form-control">
              <span class="publish_date error"></span>
            </div>
            <div class="col-md-4 form-group">
              <label class="d-block">&nbsp;</label>
              <label class="mb-0"><input type="checkbox" name="is_featured" value="1"> Show as featured (large) card</label>
            </div>
            <div class="col-md-6 form-group">
              <label>Thumbnail Image</label>
              <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp">
              <small class="text-muted current-image-note"></small>
              <span class="image error"></span>
            </div>
            <div class="col-md-6 form-group">
              <label>Read More Link</label>
              <input type="text" name="external_url" class="form-control" placeholder="https://… (optional)">
            </div>
            <div class="col-md-12 form-group">
              <label>Excerpt</label>
              <textarea name="excerpt" class="form-control" rows="3" placeholder="Short summary — only shown when this post is the featured card"></textarea>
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
          <li class="breadcrumb-item active">Blog</li>
        </ol>
      </nav>
    </div>
    <div class="col-sm-12 col-md-12 col-lg-12">
      <div class="card mt-3 border-0">
        <div class="export_align" style="text-align:right;">
          <button type="button" class="btn btn-sm" style="background-color:#6F1B28;color:#fff;" id="addBlogBtn">+ Add Blog Post</button>
        </div>
        <div class="table-responsive mt-3">
          <table id="blogTable" class="table table-striped" style="width:100%">
            <thead class="bg-dataTable">
              <tr>
                <th>No</th>
                <th>Thumbnail</th>
                <th>Title</th>
                <th>Category</th>
                <th>Publish Date</th>
                <th>Featured</th>
                <th>Added By</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if(count($posts) > 0) {
                foreach ($posts as $pkey => $post) { ?>
                <tr data-id="<?php echo $post['id']; ?>">
                  <td><?php echo ($pkey + 1); ?></td>
                  <td>
                    <?php if(!empty($post['image_name'])) { ?>
                      <img class="blog-thumb-preview" src="<?php echo base_url('uploads/blog/' . $post['image_name']); ?>">
                    <?php } else { ?>
                      <span class="text-muted">—</span>
                    <?php } ?>
                  </td>
                  <td><?php echo htmlspecialchars($post['title']); ?></td>
                  <td><?php echo htmlspecialchars($post['category']); ?></td>
                  <td><?php echo !empty($post['publish_date']) ? date('d M Y', strtotime($post['publish_date'])) : ''; ?></td>
                  <td><?php echo $post['is_featured'] == 1 ? '<span class="text-success">Yes</span>' : 'No'; ?></td>
                  <td><?php echo trim($post['first_name'] . ' ' . $post['last_name']); ?></td>
                  <td>
                    <a href="javascript:void(0);" class="edit" data-id="<?php echo $post['id']; ?>">Edit</a> |
                    <a href="javascript:void(0);" class="delete" data-id="<?php echo $post['id']; ?>">Delete</a>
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
  $('#blogTable').DataTable();
});

function refreshCsrf(data){
  try {
    var csrfData = JSON.parse(data.responseText);
    if(csrfData.csrfName) {
      ajaxData[csrfData.csrfName] = csrfData.csrfHash;
    }
  } catch(e) {}
}

$('#addBlogBtn').on('click', function(){
  $('#BlogForm')[0].reset();
  $('#BlogForm input[name="id"]').val('');
  $('#BlogForm .current-image-note').text('');
  $('#BlogForm .error').html('');
  $('#BlogModalTitle').text('Add Blog Post');
  $('#BlogModal').modal('show');
});

$('body').on('click', '.edit', function(){
  var id = $(this).data('id');
  $.ajax({
    url: '<?php echo base_url(); ?>Blog/get',
    data: Object.assign({ id: id }, ajaxData),
    type: 'POST',
    dataType: 'json',
    success: function(resp){
      if(!resp.data) return;
      var post = resp.data;
      $('#BlogForm')[0].reset();
      $('#BlogForm .error').html('');
      $('#BlogForm input[name="id"]').val(post.id);
      $('#BlogForm input[name="title"]').val(post.title);
      $('#BlogForm input[name="category"]').val(post.category);
      $('#BlogForm input[name="publish_date"]').val(post.publish_date);
      $('#BlogForm input[name="external_url"]').val(post.external_url);
      $('#BlogForm textarea[name="excerpt"]').val(post.excerpt);
      $('#BlogForm input[name="is_featured"]').prop('checked', post.is_featured == 1);
      $('#BlogForm .current-image-note').text(post.image_name ? ('Current image: ' + post.image_name + ' (choose a new file to replace it)') : '');
      $('#BlogModalTitle').text('Edit Blog Post');
      $('#BlogModal').modal('show');
    }
  });
});

$('#BlogForm').on('submit', function(event){
  event.preventDefault();
  var form = $(this);
  var formData = new FormData(this);
  for(var key in ajaxData) formData.append(key, ajaxData[key]);

  form.find('button[type="submit"]').prop('disabled', true).html('Saving...');

  $.ajax({
    url: '<?php echo base_url(); ?>Blog/save',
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
    text: "You want to delete this blog post?",
    type: "warning",
    showCancelButton: true,
    confirmButtonClass: "btn-danger",
    confirmButtonText: "Yes, delete it!"
  }, function(){
    $.ajax({
      url: '<?php echo base_url(); ?>Blog/delete',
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
