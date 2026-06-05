<?php
    session_start();
    $signInMsg="";
    if(isset($_SESSION['loginFailed'])&&$_SESSION['loginFailed']){
        $signInMsg="Username Or Password Incorrect";
    }
?>
<main class="form-signin w-100 m-auto"> 
    <form action="formProcess.php" method="POST"> 
            <h1 class="h3 mb-3 fw-normal">Please sign in</h1> 
                <div class="form-floating"> 
                    <input type="email" name="email" class="form-control" id="floatingInput" placeholder="name@example.com"> 
                        <label for="floatingInput">Email address</label> 
                    </div> 
                    <div class="form-floating"> 
                        <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password"> 
                            <label for="floatingPassword">Password</label> </div> <div class="form-check text-start my-3"> 
                        <a href="forgotPass.php" style = "color:Blue">Forgot Password</a> <br>
                        <a href = "newUser.php" style = "color:Blue">New User</a> 
                    </div> 
                    <span><?php echo $signInMsg; ?></span>
                    <button class="btn btn-primary w-100 py-2" type="submit">Sign in</button> 
    </form>
</main>
