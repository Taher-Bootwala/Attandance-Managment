<div class="page-title mb-3">List of Students</div>
<hr>
<?php 
$studentList = $actionClass->list_student();

// Group students by class
$groupedStudents = [];
if (!empty($studentList) && is_array($studentList)) {
    foreach ($studentList as $row) {
        $groupedStudents[$row['class']][] = $row;
    }
}
?>

<div class="d-flex justify-content-end mb-3">
    <button class="btn btn-sm btn-primary" type="button" id="add_student">
        <i class="fas fa-plus-square"></i> Add New
    </button>
</div>

<div class="row justify-content-center" style="margin-bottom: 50px;">
    <div class="col-lg-10 col-md-12 col-sm-12 col-12">

        <?php if(!empty($groupedStudents)): ?>
            <?php foreach($groupedStudents as $className => $students): ?>
                <div class="card shadow mb-4">
                    <div class="card-header rounded-0 bg-primary text-white" style="background-color: rgba(61, 128, 228, 1) !important;">
                        <div class="d-flex w-100 justify-content-between align-items-center">
                            <h5 class="card-title mb-0"><?= htmlspecialchars($className) ?> - Students</h5>
                        </div>
                    </div>
                    <div class="card-body rounded-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hovered table-stripped">
                                <colgroup>
                                    <col width="10%">
                                    <col width="30%">
                                    <col width="40%">
                                    <col width="20%">
                                </colgroup>
                                <thead class="bg-dark-subtle">
                                    <tr>
                                        <th class="text-center">ID</th>
                                        <th class="text-center">Class Name - Subject</th>
                                        <th class="text-center">Name</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; ?>
                                    <?php foreach($students as $row): ?>
                                        <tr>
                                            <td class="text-center"><?= $i++ ?></td>
                                            <td><?= htmlspecialchars($row['class']) ?></td>
                                            <td><?= htmlspecialchars($row['name']) ?></td>
                                            <td class="text-center">
                                                <div class="input-group input-group-sm justify-content-center">
                                                    <button class="btn btn-sm btn-outline-primary rounded-0 edit_student" type="button" data-id="<?= $row['id'] ?>" title="Edit"><i class="fas fa-edit"></i></button>
                                                    <button class="btn btn-sm btn-outline-danger rounded-0 delete_student" type="button" data-id="<?= $row['id'] ?>" title="Delete"><i class="fas fa-trash"></i></button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info text-center">No data found.</div>
        <?php endif; ?>

    </div>
</div>

<script>
    $(document).ready(function(){
        $('#add_student').click(function(e){
            e.preventDefault()
            open_modal('student_form.php', `<?= isset($id) ? "Add New Student" : "Update Student" ?>`)
        })
        $('.edit_student').click(function(e){
            e.preventDefault()
            var id = $(this)[0].dataset?.id || ''
            open_modal('student_form.php', `<?= isset($id) ? "Create New Student" : "Update Student" ?>`, {id: id})
        })
        $('.delete_student').click(function(e){
            e.preventDefault()
            var id = $(this)[0].dataset?.id || ''
            start_loader()
            if(confirm(`Are you sure to delete the selected student? This action cannot be undone.`) == true){
                $.ajax({
                    url: "./ajax-api.php?action=delete_student",
                    method: "POST",
                    data: { id : id},
                    dataType: 'JSON',
                    error: (error) => {
                        console.error(error)
                        alert('An error occurred.')
                    },
                    success:function(resp){
                        if(resp?.status != '')
                            location.reload();
                        else
                            end_loader();
                    }
                })
            }else{
                end_loader();
            }
        })
    })
</script>