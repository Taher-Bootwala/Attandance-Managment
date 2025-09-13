<?php 
session_start();
require_once('classes/actions.class.php');
$actionClass = new Actions();

$page = $_GET['page'] ?? "home";
$page_title = ucwords(str_replace("_", " ", $page));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $page_title ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <?php include_once('inc/header.php'); ?>
</head>
<body>
    <?php include_once('inc/navigation.php'); ?>

    <div class="container-md py-3">

        <!-- Flash Message -->
        <?php if(isset($_SESSION['flashdata']) && !empty($_SESSION['flashdata'])): ?>
            <div class="flashdata flashdata-<?= $_SESSION['flashdata']['type'] ?? 'default' ?> mb-3">
                <div class="d-flex w-100 align-items-center flex-wrap">
                    <div class="col-11 p-2"><?= $_SESSION['flashdata']['msg'] ?? '' ?></div>
                    <div class="col-1 text-center">
                        <a href="javascript:void(0)" onclick="this.closest('.flashdata').remove()" class="flashdata-close">
                            <i class="far fa-times-circle"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php unset($_SESSION['flashdata']); ?>
        <?php endif; ?>

        <!-- 🔹 Global Add Student Button -->
        

        <!-- Page Content -->
        <div class="main-wrapper">
            <?php include_once("pages/{$page}.php"); ?>
        </div>
    </div>

    <?php include 'inc/footer.php'; ?>
            
    <script>
    $(document).ready(function(){
        $('#add_student_global').click(function(e){
            e.preventDefault();
            open_modal('student_form.php', "Add New Student");
        });
    });
    </script>

    <!-- Modal -->
    <div class="modal fade" id="uniModal" tabindex="-1" aria-labelledby="uniModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-md">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="uniModalLabel"></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body"></div>
        </div>
      </div>
    </div>
</body>
</html>
