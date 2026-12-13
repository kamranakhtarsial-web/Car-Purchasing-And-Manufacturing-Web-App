<?php if($_settings->chk_flashdata('success')): ?>
<script>
    alert_toast("<?php echo htmlspecialchars($_settings->flashdata('success'), ENT_QUOTES, 'UTF-8') ?>",'success');
</script>
<?php endif;?>
<style>
    img#cimg{
        height: 15vh;
        width: 15vh;
        object-fit: cover;
        border-radius: 100%;
    }
    img#cimg2{
        height: 40vh;
        width: 100%;
        object-fit: contain;
    }
</style>
<div class="col-lg-12">
    <div class="card card-outline rounded-0 card-navy">
        <div class="card-header">
            <h5 class="card-title font-weight-bold">System &amp; Dealership Information</h5>
        </div>
        <div class="card-body">
            <form action="" id="system-frm">
                <div id="msg" class="form-group"></div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="name" class="control-label">System Name</label>
                        <input type="text" class="form-control form-control-sm" name="name" id="name" value="<?php echo htmlspecialchars($_settings->info('name'), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group col-md-6">
                        <label for="short_name" class="control-label">System Short Name</label>
                        <input type="text" class="form-control form-control-sm" name="short_name" id="short_name" value="<?php echo htmlspecialchars($_settings->info('short_name'), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-4">
                        <label for="owner_name" class="control-label">Owner / Lead Dealer</label>
                        <input type="text" class="form-control form-control-sm" name="owner_name" id="owner_name" value="<?php echo htmlspecialchars($_settings->info('owner_name') ?: 'Kamran Akhtar', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="phone" class="control-label">Phone / WhatsApp</label>
                        <input type="text" class="form-control form-control-sm" name="phone" id="phone" value="<?php echo htmlspecialchars($_settings->info('phone') ?: '+923246206023', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="email" class="control-label">Email Address</label>
                        <input type="email" class="form-control form-control-sm" name="email" id="email" value="<?php echo htmlspecialchars($_settings->info('email') ?: 'kamranakhtarsial@gmail.com', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label for="address" class="control-label">Showroom Location</label>
                    <input type="text" class="form-control form-control-sm" name="address" id="address" value="<?php echo htmlspecialchars($_settings->info('address') ?: 'Lahore, Pakistan', ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group">
                    <label class="control-label">System Logo</label>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input rounded-circle" id="customFile1" name="img" onchange="displayImg(this,$(this))">
                        <label class="custom-file-label" for="customFile1">Choose file</label>
                    </div>
                </div>
                <div class="form-group d-flex justify-content-center">
                    <img src="<?php echo validate_image($_settings->info('logo')) ?>" alt="" id="cimg" class="img-fluid img-thumbnail">
                </div>
                <div class="form-group">
                    <label class="control-label">Website Cover</label>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input rounded-circle" id="customFile2" name="cover" onchange="displayImg2(this,$(this))">
                        <label class="custom-file-label" for="customFile2">Choose file</label>
                    </div>
                </div>
                <div class="form-group d-flex justify-content-center">
                    <img src="<?php echo validate_image($_settings->info('cover')) ?>" alt="" id="cimg2" class="img-fluid img-thumbnail">
                </div>
                <div class="form-group">
                    <label class="control-label">Banner Images</label>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input rounded-circle" id="customFile3" name="banners[]" multiple accept=".png,.jpg,.jpeg" onchange="displayImg3(this,$(this))">
                        <label class="custom-file-label" for="customFile3">Choose file</label>
                    </div>
                    <small><i>Choose to upload new banner images</i></small>
                </div>
                <?php
                $upload_path = "uploads/banner";
                if(is_dir(base_app.$upload_path)):
                    $file = scandir(base_app.$upload_path);
                    foreach($file as $img):
                        if(in_array($img, array('.', '..'))) continue;
                ?>
                    <div class="d-flex w-100 align-items-center img-item mb-2">
                        <span><img src="<?php echo base_url.$upload_path.'/'.$img."?v=".(time()) ?>" width="150px" height="100px" style="object-fit:cover;" class="img-thumbnail" alt=""></span>
                        <span class="ml-4"><button class="btn btn-sm btn-default text-danger rem_img" type="button" data-path="<?php echo $upload_path.'/'.$img ?>"><i class="fa fa-trash"></i></button></span>
                    </div>
                <?php endforeach; endif; ?>
            </form>
        </div>
        <div class="card-footer">
            <button class="btn btn-sm btn-primary" form="system-frm">Update Settings</button>
        </div>
    </div>
</div>
<script>
    function displayImg(input,_this) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#cimg').attr('src', e.target.result);
                _this.siblings('.custom-file-label').html(input.files[0].name);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    function displayImg2(input,_this) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                _this.siblings('.custom-file-label').html(input.files[0].name);
                $('#cimg2').attr('src', e.target.result);
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    function displayImg3(input,_this) {
        var fnames = [];
        Object.keys(input.files).map(function(k){
            fnames.push(input.files[k].name);
        });
        _this.siblings('.custom-file-label').html(fnames.join(", "));
    }
    function delete_img($path){
        start_loader();
        $.ajax({
            url: _base_url_+'classes/Master.php?f=delete_img',
            data:{path:$path},
            method:'POST',
            dataType:"json",
            error:function(){
                alert_toast("An error occured while deleting an Image","error");
                end_loader();
            },
            success:function(resp){
                $('.modal').modal('hide');
                if(typeof resp =='object' && resp.status == 'success'){
                    $('[data-path="'+$path+'"]').closest('.img-item').hide('slow',function(){
                        $(this).remove();
                    });
                    alert_toast("Image Successfully Deleted","success");
                }else{
                    alert_toast("An error occured while deleting an Image","error");
                }
                end_loader();
            }
        });
    }
    $(document).ready(function(){
        $('.rem_img').click(function(){
            _conf("Are you sure to delete this image permanently?",'delete_img',["'"+$(this).attr('data-path')+"'"]);
        });
    });
</script>
