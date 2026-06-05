<?php
	include "indexPages.php";
?>

<main class="form-signin w-100 m-auto"> 
    <form action="formProcess.php" method="POST"> 
            <h1 class="h3 mb-3 fw-normal">User Verification</h1> 
                <div class="form-floating"> 
                    <input type="email" name="email" class="form-control" id="floatingInput" placeholder="name@example.com"> 
                        <label for="floatingInput">Email address</label> 
                    </div> 
                    <div class="form-floating"> 
                        <input type="date" name="date" class="form-control" id="floatingBirthDate" placeholder="01/01/1992"> 
                            <label for="floatingPassword">Birth Date</label>  
                    </div> 
                    <div class="form-floating"> 
                        <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password"> 
                            <label for="floatingPassword">New Password</label> </div> <div class="form-check text-start my-3">
                                 
                        <a href="../" style = "color:Blue">Back to Login</a> <br>
                    </div> 
                    <button class="btn btn-primary w-100 py-2" type="submit">Reset and Login</button> 
    </form>
</main>
