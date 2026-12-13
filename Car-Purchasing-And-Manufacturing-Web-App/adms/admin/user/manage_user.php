<?php
if(isset($_GET['id'])){
    $uid = (int)$_GET['id'];
    $user = $conn->query("SELECT * FROM users WHERE id = '{$uid}'");
    if($user && $user->num_rows > 0){
        foreach($user->fetch_assoc() as $k => $v){
            $meta[$k] = $v;
        }
    }
}
?>
<?php if($_settings->chk_flashdata('success')): ?>
<script>
    alert_toast("<?php echo htmlspecialchars($_settings->flashdata('success'), ENT_QUOTES, 'UTF-8') ?>",'success');
</script>
<?php endif;?>
<div class="card card-outline rounded-0 card-navy">
    <div class="card-body">
        <div class="container-fluid">
            <div id="msg"></div>
            <form action="" id="manage-user">
                <input type="hidden" name="id" value="<?= isset($meta['id']) ? (int)$meta['id'] : '' ?>">
                <div class="form-group">
                    <label for="firstname">First Name</label>
                    <input type="text" name="firstname" id="firstname" class="form-control" value="<?php echo isset($meta['firstname']) ? htmlspecialchars($meta['firstname'], ENT_QUOTES, 'UTF-8') : '' ?>" required>
                </div>
                <div class="form-group">
                    <label for="middlename">Middle Name</label>
                    <input type="text" name="middlename" id="middlename" class="form-control" value="<?php echo isset($meta['middlename']) ? htmlspecialchars($meta['middlename'], ENT_QUOTES, 'UTF-8') : '' ?>">
                </div>
                <div class="form-group">
                    <label for="lastname">Last Name</label>
                    <input type="text" name="lastname" id="lastname" class="form-control" value="<?php echo isset($meta['lastname']) ? htmlspecialchars($meta['lastname'], ENT_QUOTES, 'UTF-8') : '' ?>" required>
                </div>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" class="form-control" value="<?php echo isset($meta['username']) ? htmlspecialchars($meta['username'], ENT_QUOTES, 'UTF-8') : '' ?>" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label for="password"><?= isset($meta['id']) ? "New " : "" ?>Password</label>
                    <input type="password" name="password" id="password" class="form-control" value="" autocomplete="off" <?= !isset($meta['id']) ? 'required' : '' ?>>
                    <?php if(isset($meta['id'])): ?>
                    <small><i>Leave blank to keep current password.</i></small>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="type" class="control-label">Role</label>
                    <select name="type" id="type" class="form-control form-control-sm rounded-0" required>
                        <option value="1" <?php echo isset($meta['type']) && (int)$meta['type'] === 1 ? 'selected' : '' ?>>Administrator</option>
                        <option value="2" <?php echo isset($meta['type']) && (int)$meta['type'] === 2 ? 'selected' : '' ?>>Staff</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="customFile" class="control-label">Avatar</label>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input rounded-circle" id="customFile" name="img" onchange="displayImg(this,$(this))" accept="image/png, image/jpeg">
                        <label class="custom-file-label" for="customFile">Choose file</label>
                    </div>
                </div>
                <div class="form-group d-flex justify-content-center">
                    <img src="<?php echo validate_image(isset($meta['avatar']) ? $meta['avatar'] : '') ?>" alt="" id="cimg" class="img-fluid img-thumbnail">
                </div>
            </form>
        </div>
    </div>
    <div class="card-footer">
        <div class="col-md-12">
            <div class="row">
                <button class="btn btn-sm btn-primary rounded-0 mr-3" form="manage-user">Save User Details</button>
                <a href="./?page=user/list" class="btn btn-sm btn-default border rounded-0"><i class="fa fa-angle-left"></i> Cancel</a>
            </div>
        </div>
    </div>
</div>
<style>
    img#cimg{
        height: 15vh;
        width: 15vh;
        object-fit: cover;
        border-radius: 100%;
    }
</style>
<script>
    function displayImg(input,_this) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#cimg').attr('src', e.target.result);
            };
            reader.readAsDataURL(input.files[0]);
        }else{
            $('#cimg').attr('src', "<?php echo validate_image(isset($meta['avatar']) ? $meta['avatar'] : '') ?>");
        }
    }
    $('#manage-user').submit(function(e){
        e.preventDefault();
        start_loader();
        $.ajax({
            url:_base_url_+'classes/Users.php?f=save',
            data: new FormData($(this)[0]),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            success:function(resp){
                if(resp == 1){
                    location.href='./?page=user/list';
                }else if(resp == 3){
                    $('#msg').html('<div class="alert alert-danger">Username already exists.</div>');
                    end_loader();
                }else{
                    $('#msg').html('<div class="alert alert-danger">Unable to save user details. Please check required fields.</div>');
                    end_loader();
                }
            }
        });
    });
</script>
