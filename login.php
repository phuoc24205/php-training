<?php
require_once 'models/UserModel.php';
// CSRF helper
require_once __DIR__ . '/configs/csrf.php';

// Kết nối Redis (extension phpredis)
$redis = new Redis();
$redis->connect('web-redis', 6379);

$userModel = new UserModel();
$message = "";

// Xử lý form login
if (!empty($_POST['submit'])) {
    // Verify CSRF token
    require_csrf();
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $user = $userModel->auth($username, $password);

    if ($user) {
        // Login thành công → tạo token
        $token = bin2hex(random_bytes(16));

        // Lưu vào Redis 1h
        $redis->setex("auth:$token", 3600, $user[0]['id']);

        // Trả token về cho JS
        echo "<script>
                localStorage.setItem('token', '$token');
                alert('Login thành công! Token đã lưu localStorage');
                window.location.href = 'list_users.php';
              </script>";
        exit;
    } else {
        $message = "Login failed";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User form</title>
    <?php include 'views/meta.php' ?>
</head>
<body>
<?php include 'views/header.php'?>

<div class="container">
    <div id="loginbox" style="margin-top:50px;" class="mainbox col-md-6 col-md-offset-3 col-sm-8 col-sm-offset-2">
        <div class="panel panel-info">
            <div class="panel-heading">
                <div class="panel-title">Login</div>
                <div style="float:right; font-size:80%;position:relative;top:-10px">
                    <a href="#">Forgot password?</a>
                </div>
            </div>

            <div style="padding-top:30px" class="panel-body">
                <?php if (!empty($message)): ?>
                    <div style="color:red;"><?= htmlspecialchars($message) ?></div>
                <?php endif; ?>

                <form method="post" class="form-horizontal" role="form">
                    <?php echo csrf_input(); ?>
                    <div class="margin-bottom-25 input-group">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                        <input id="login-username" type="text" class="form-control" name="username" placeholder="username or email">
                    </div>

                    <div class="margin-bottom-25 input-group">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                        <input id="login-password" type="password" class="form-control" name="password" placeholder="password">
                    </div>

                    <div class="margin-bottom-25">
                        <input type="checkbox" name="remember" id="remember">
                        <label for="remember"> Remember Me</label>
                    </div>

                    <div class="margin-bottom-25 input-group">
                        <div class="col-sm-12 controls">
                            <button type="submit" name="submit" value="submit" class="btn btn-primary">Submit</button>
                            <a id="btn-fblogin" href="#" class="btn btn-primary">Login with Facebook</a>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="col-md-12 control">
                            Don't have an account!
                            <a href="form_user.php">Sign Up Here</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>

<script>
document.addEventListener('DOMContentLoaded', function() {
    try {
        var token = localStorage.getItem('token');
        if (!token) return;

        fetch('token_verify.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ token: token })
        }).then(function(resp) { return resp.json(); })
          .then(function(data) {
              if (data && data.valid) {
                  // token valid, go to list
                  window.location.href = 'list_users.php';
              } else {
                  // invalid token: remove to avoid retry loops
                  try { localStorage.removeItem('token'); } catch(e){}
              }
          }).catch(function(){
              // network or other error — don't block login form
          });
    } catch (e) {
        // ignore
    }
});
</script>
