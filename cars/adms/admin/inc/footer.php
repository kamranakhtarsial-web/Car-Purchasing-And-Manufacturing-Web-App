<script>
  $(document).ready(function(){
     window.viewer_modal = function($src = ''){
      start_loader();
      var t = $src.split('.');
      t = t[1];
      if(t === 'mp4'){
        var view = $("<video src='"+$src+"' controls autoplay></video>");
      }else{
        var view = $("<img src='"+$src+"' />");
      }
      $('#viewer_modal .modal-content video,#viewer_modal .modal-content img').remove();
      $('#viewer_modal .modal-content').append(view);
      $('#viewer_modal').modal({
        show:true,
        backdrop:'static',
        keyboard:false,
        focus:true
      });
      end_loader();
    };

    window.uni_modal = function($title = '' , $url='',$size=""){
        start_loader();
        $.ajax({
            url:$url,
            error:function(){
                alert_toast("An error occured.",'error');
                end_loader();
            },
            success:function(resp){
                if(resp){
                    $('#uni_modal .modal-title').html($title);
                    $('#uni_modal .modal-body').html(resp);
                    if($size !== ''){
                        $('#uni_modal .modal-dialog').addClass($size+' modal-dialog-centered');
                    }else{
                        $('#uni_modal .modal-dialog').removeAttr("class").addClass("modal-dialog modal-md modal-dialog-centered");
                    }
                    $('#uni_modal').modal({
                      show:true,
                      backdrop:'static',
                      keyboard:false,
                      focus:true
                    });
                    end_loader();
                }
            }
        });
    };

    window._conf = function($msg='',$func='',$params = []){
       $('#confirm_modal #confirm').attr('onclick',$func+"("+$params.join(',')+")");
       $('#confirm_modal .modal-body').html($msg);
       $('#confirm_modal').modal('show');
    };
  });
</script>
<footer class="main-footer text-sm">
  <strong>Copyright &copy; <?php echo date('Y') ?> <?php echo htmlspecialchars($_settings->info('owner_name') ?: 'Kamran Akhtar', ENT_QUOTES, 'UTF-8') ?>.</strong>
  <?php echo htmlspecialchars($_settings->info('address') ?: 'Lahore, Pakistan', ENT_QUOTES, 'UTF-8') ?> · <?php echo htmlspecialchars($_settings->info('phone') ?: '+923246206023', ENT_QUOTES, 'UTF-8') ?>
  <div class="float-right d-none d-sm-inline-block">
    <b><?php echo $_settings->info('short_name') ?></b> · All Currency in PKR
  </div>
</footer>
</div>
<script>
  $.widget.bridge('uibutton', $.ui.button);
</script>
<div id="script-list">
  <script src="<?php echo base_url ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo base_url ?>plugins/chart.js/Chart.min.js"></script>
  <script src="<?php echo base_url ?>plugins/sparklines/sparkline.js"></script>
  <script src="<?php echo base_url ?>plugins/select2/js/select2.full.min.js"></script>
  <script src="<?php echo base_url ?>plugins/jqvmap/jquery.vmap.min.js"></script>
  <script src="<?php echo base_url ?>plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
  <script src="<?php echo base_url ?>plugins/jquery-knob/jquery.knob.min.js"></script>
  <script src="<?php echo base_url ?>plugins/moment/moment.min.js"></script>
  <script src="<?php echo base_url ?>plugins/daterangepicker/daterangepicker.js"></script>
  <script src="<?php echo base_url ?>plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
  <script src="<?php echo base_url ?>plugins/summernote/summernote-bs4.min.js"></script>
  <script src="<?php echo base_url ?>plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="<?php echo base_url ?>plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
  <script src="<?php echo base_url ?>plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
  <script src="<?php echo base_url ?>plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
  <script src="<?php echo base_url ?>dist/js/adminlte.js"></script>
</div>
