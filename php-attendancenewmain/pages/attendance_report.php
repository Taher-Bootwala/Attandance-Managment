<div class="page-title mb-3 ">Attendance Report</div>
<hr>
<?php 
$classList = $actionClass->list_class();
$class_id = $_GET['class_id'] ?? "";
$class_month = $_GET['class_month'] ?? "";
$studentList = $actionClass->attendanceStudentsMonthly($class_id, $class_month);
$monthLastDay = 0;
if(!empty($class_month)){
    $monthLastDay = date("t", strtotime("{$class_month}-01"));
}
?>
<form action="">
    <div class="row justify-content-center" style="margin-bottom: 50px;">
        <div class="col-lg-12 col-md-12 col-sm-12 col-12">
            <div id="msg"></div>
            <div class="card shadow mb-3">
                <div class="card-body rounded-0">
                    <div class="container-fluid">
                        <div class="row g-3 align-items-end">
                            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                <label for="class_id" class="form-label">Class</label>
                                <select name="class_id" id="class_id" class="form-select form-select-lg" required="required">
                                    <option value="" disabled <?= empty($class_id) ? "selected" : "" ?>> -- Select Here -- </option>
                                    <?php if(!empty($classList) && is_array($classList)): ?>
                                    <?php foreach($classList as $row): ?>
                                        <option value="<?= $row['id'] ?>" <?= (isset($class_id) && $class_id == $row['id']) ? "selected" : "" ?>><?= $row['name'] ?></option>
                                    <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                                <label for="class_month" class="form-label">Month</label>
                                <input type="month" name="class_month" id="class_month" class="form-control form-control-lg" value="<?= $class_month ?? '' ?>" required="required">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php if(!empty($class_id) && !empty($class_month)): ?>
            <div class="card shadow mb-3">
                <div class="card-body">
                    <div class="container-fluid">
                        <fieldset>
                            <legend class="h6"><strong>Legend:</strong></legend>
                            <div class="row px-4">
                                <div class="col-auto"><span class="badge bg-success">P</span> <span class="ms-1">= Present</span></div>
                                <div class="col-auto"><span class="badge bg-secondary">L</span> <span class="ms-1">= Late</span></div>
                                <div class="col-auto"><span class="badge bg-danger">A</span> <span class="ms-1">= Absent</span></div>
                                <div class="col-auto"><span class="badge bg-info">H</span> <span class="ms-1">= Holiday</span></div>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </div>
            
            <div class="card shadow mb-3" >
                <div class="card-body">
                    <div class="container-fluid">
                        <div class="px-2 py-2 text-center bg-primary text-dark fw-bolder rounded-top"><?= date("F Y", strtotime($class_month . '-01')) ?></div>
                        <div class="table-responsive position-relative">
                            <table id="attendance-rpt-tbl" class="table table-bordered table-striped">
                                <thead>
                                    <tr class="bg-primary bg-opacity-75 text-dark" >
                                        <th class="text-center text-dark" style="min-width: 200px">Students</th>
                                        <?php for($i=1; $i <= $monthLastDay; $i++): ?>
                                            <th class="text-center text-dark" style="width:50px"><?= $i ?></th>
                                        <?php endfor; ?>
                                        <th class="text-center text-dark">TP</th>
                                        <th class="text-center text-dark">TL</th>
                                        <th class="text-center text-dark">TA</th>
                                        <th class="text-center text-dark">TH</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(!empty($studentList) && is_array($studentList)): ?>
                                    <?php foreach($studentList as $row): ?>
                                        <tr class="student-row">
                                            <td class="px-2 py-1 text-dark-emphasis fw-bold"><?= $row['name'] ?></td>
                                            <?php 
                                            $tp = 0;
                                            $tl = 0;
                                            $ta = 0;
                                            $th = 0;
                                            ?>
                                            <?php for($i=1; $i <= $monthLastDay; $i++): ?>
                                                <td class="text-center px-2 py-1 text-dark-emphasis">
                                                    <?php 
                                                        $day_padded = str_pad($i, 2, '0', STR_PAD_LEFT);
                                                        $date_key = "{$class_month}-{$day_padded}";
                                                        switch($row['attendance'][$date_key] ?? ''){
                                                            case 1:
                                                                echo "<span class='badge bg-success'>P</span>";
                                                                $tp += 1;
                                                                break;
                                                            case 2:
                                                                echo "<span class='badge bg-secondary'>L</span>";
                                                                $tl += 1;
                                                                break;
                                                            case 3:
                                                                echo "<span class='badge bg-danger'>A</span>";
                                                                $ta += 1;
                                                                break;
                                                            case 4:
                                                                echo "<span class='badge bg-info'>H</span>";
                                                                $th += 1;
                                                                break;
                                                        }
                                                    ?>
                                                </td>
                                            <?php endfor; ?>
                                            <th class="text-center bg-light text-success fw-bold"><?= $tp ?></th>
                                            <th class="text-center bg-light text-secondary fw-bold"><?= $tl ?></th>
                                            <th class="text-center bg-light text-danger fw-bold"><?= $ta ?></th>
                                            <th class="text-center bg-light text-info fw-bold"><?= $th ?></th>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="<?= $monthLastDay + 5 ?>" class="px-2 py-1 text-center">No Student Listed Yet</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</form>

<script>
    $(document).ready(function(){
        $('#class_id, #class_month').change(function(e){
            var class_id = $('#class_id').val()
            var class_month = $('#class_month').val()
            if(class_id != '' && class_month != '')
                location.replace(`./?page=attendance_report&class_id=${class_id}&class_month=${class_month}`)
        })
    })
</script>
