<div class="page-title mb-3">List of Classes</div>
<hr>
<?php 
$classList = $actionClass->list_class();
?>
<div class="d-flex w-100 justify-content-end align-items-center">
    <button class="btn btn-sm rounded-0 btn-primary" type="button" id="add_class">
        <i class="far fa-plus-square"></i> Add New
    </button>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10 col-sm-12 col-12">
        <div class="card shadow">
            <div class="card-header rounded-0 bg-primary text-white" style="background-color: rgba(61, 128, 228, 1) !important; " >
                <div class="d-flex w-100 justify-content-between align-items-center" >
                    <h5 class="card-title mb-0">Classes</h5>
                </div>
            </div>
            <div class="card-body rounded-0">
                <div class="container-fluid">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hovered table-stripped">
                            <colgroup>
                                <col width="10%">
                                <col width="70%">
                                <col width="20%">
                            </colgroup>
                            <thead class="bg-dark-subtle">
                                <tr class="bg-transparent">
                                    <th class="bg-transparent text-center">#</th>
                                    <th class="bg-transparent text-center">Class Name - Subject</th>
                                    <th class="bg-transparent text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($classList) && is_array($classList)): ?>
                                    <?php $i = 1; ?>
                                    <?php foreach($classList as $row): ?>
                                        <tr>
                                            <td class="text-center px-2 py-1"><?= $i++ ?></td>
                                            <td class="px-2 py-1"><?= htmlspecialchars($row['name']) ?></td>
                                            <td class="text-center px-2 py-1">
                                                <div class="input-group input-group-sm justify-content-center">
                                                    <button class="btn btn-sm btn-outline-primary rounded-0 edit_class" 
                                                            type="button" 
                                                            data-id="<?= $row['id'] ?>" 
                                                            title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger rounded-0 delete_class" 
                                                            type="button" 
                                                            data-id="<?= $row['id'] ?>" 
                                                            title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <th class="text-center px-2 py-1" colspan="3">No data found.</th>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        // Open create modal
        $('#add_class').click(function(e){
            e.preventDefault();
            open_modal('class_form.php', 'Create New Class');
        });

        // Open edit modal, read data-id using jQuery .data()
        $('.edit_class').click(function(e){
            e.preventDefault();
            var id = $(this).data('id') || '';
            open_modal('class_form.php', 'Update Class', {id: id});
        });

        // Delete class - build robust URL, validate id, and improve error handling
        $('.delete_class').click(function(e){
            e.preventDefault();
            var id = $(this).data('id') || '';
            start_loader();

            if(!id){
                end_loader();
                alert('Invalid class id.');
                return;
            }

            if(confirm('Are you sure to delete the selected class? This action cannot be undone.') === true){
                // Build an absolute URL to ajax-api.php regardless of current page depth.
                var basePath = window.location.pathname;
                if(basePath.indexOf('/pages/') !== -1){
                    basePath = basePath.substring(0, basePath.indexOf('/pages/'));
                } else {
                    // remove filename if present
                    basePath = basePath.substring(0, basePath.lastIndexOf('/'));
                }
                var ajaxUrl = window.location.origin + (basePath || '') + '/ajax-api.php?action=delete_class';

                $.ajax({
                    url: ajaxUrl,
                    method: "POST",
                    data: { id: id },
                    dataType: 'json',
                    timeout: 10000,
                    error: function(xhr, status, errorThrown){
                        console.error('AJAX error:', status, errorThrown, xhr);
                        end_loader();
                        var message = 'An error occurred while deleting the class.';
                        // try to show JSON error message if present
                        try {
                            if(xhr && xhr.responseText){
                                var json = JSON.parse(xhr.responseText);
                                if(json && json.error) message += ' ' + json.error;
                                else message += ' ' + xhr.responseText;
                            }
                        } catch(parseErr){
                            if(xhr && xhr.responseText) message += ' ' + xhr.responseText;
                        }
                        alert(message);
                    },
                    success: function(resp){
                        if(resp && resp.status){
                            location.reload();
                        } else {
                            end_loader();
                            var errMsg = (resp && resp.error) ? resp.error : 'Unexpected response from server.';
                            alert(errMsg);
                        }
                    }
                });
            } else {
                end_loader();
            }
        });
    });
</script>