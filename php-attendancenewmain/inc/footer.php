<!-- Universal modal -->
<div class="modal fade" id="uniModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header rounded-0">
        <h1 class="modal-title fs-5" id="uniModalLabel"></h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body rounded-0">
        
      </div>
      <div class="modal-footer rounded-0">
        <button type="submit" form="" class="btn btn-primary">Save</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>
<script src="assets/js/script.js"></script>
<footer id="pageFooter" 
    style="
      display:none;
      position:fixed;
      bottom:0;
      left:0;
      width:100%;
      background:rgba(46, 53, 63, 0.8);
      color:#fff;
      text-align:center;
      padding:15px;
      box-sizing:border-box;
      backdrop-filter: blur(8px);
      z-index:999;
      border-radius:10px 10px 0px 0px;
      height:40px;
    ">

  <div style="max-width:1200px; margin:0 auto;">
    <p style="margin:0; font-size:14px;">&copy; <?php echo date('Y'); ?> Attendance Management. All rights reserved. Trivision Works</p>
  </div>
</footer>

<script>
  window.addEventListener('scroll', function () {
    const footer = document.getElementById('pageFooter');
    if (window.scrollY > 1) {
      footer.style.display = 'block';
    } else {
      footer.style.display = 'none';
    }
  });
</script>