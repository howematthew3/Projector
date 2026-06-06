<?php
    session_start();
    if(!empty($_SESSION['isLoggedIn'])){
        echo "Welcome " . htmlspecialchars($_SESSION['username']);
    }else{
        header("Location: http://localhost");
        exit();
    }
?>

<div class='sort'>Sort Projects</div>
<?php
include "indexPages.php";
include "projectsComm.php";

    for($i=0; $i<count($resultArr);$i++){
    
    $startDate = DateTime::createFromFormat('m/d/Y', $resultArr[$i]['Start Date']);
    $endDate = DateTime::createFromFormat('m/d/Y', $resultArr[$i]['End Date']);
    //Need to add file upload ability
    echo "<div class='card' id=$i>
            <h2>'".$resultArr[$i]['Project Name']."'</h2><br>
            <form method='POST', action=''>
                <input type='hidden' name='projectId' value='".$resultArr[$i]['ProjID']."'>
                <input type='hidden' name='projectName' value='".$resultArr[$i]['Project Name']."'>
                <label for='scope'>Scope:</label><br>
                <input type='text' id='scope_$i' name='scope' value='".$resultArr[$i]['Scope']."'><br>
                <label for='sdate'>Start Date:</label><br>
                <input type='date' id='sdate_$i' name='sdate' value='".$startDate->format('Y-m-d')."'><br><br>
                <label for='edate'>End Date:</label><br>
                <input type='date' id='edate_$i' name='edate' value='".$endDate->format('Y-m-d')."'><br><br>
                <label for='status'>Project Status:</label><br>
                <input type='text' id='status_$i' name='status' value='".$resultArr[$i]['Status']."'><br><br>
                <label for='assigned'>To Do Person:</label><br>
                <input type='text' id='assigned_$i' name='aname' value='".$resultArr[$i]['Task Manager']."'><br><br>
                <label for='cost'>Cost:</label><br>
                <input type='text' id='cost_$i' name='cost' value='".$resultArr[$i]['Cost']."'><br><br>
                <button type='button' class='btn btn-primary' >Upload File</button>
                <button type='submit' class='btn btn-primary' data-bs-toggle='collapse' data-bs-target='#msg_$i' name='buttonId' value=$i>Submit Updates</button>
                <div id='msg_$i'></div>
                <input type='hidden' name='product_id' value=$maxArr>
            </form> 
        </div><br>";
    }
    //this echo should be replaced by a form to create a new project with all required fields
    echo"<div class='card' id='new'>
            <p></p><br>
            <form method='POST' action''>
                <button type='submit' class='btn btn-primary' data-bs-toggle='collapse' data-bs-target='#msg_$i' name='newRow'>New Project</button>
                <div class='collapse' id='msg_$i'>You have created a new project</div>
            </form> 
        </div><br>";

    echo'<a href=".." class="previous">&laquo; Previous</a>';

       
?>
<script>

    <?php if(isset($_SESSION['updatedProjMsg'])&&isset($_SESSION['cardLocation'])):?>
        let locationId="<?php echo $_SESSION['cardLocation']; ?>";
        let message="<?php echo $_SESSION['updatedProjMsg']; ?>";
        document.getElementById("msg_"+locationId).innerText=message;
    <?php 
        endif;
        unset($_SESSION['cardLocation']);
        unset($_SESSION['updatedProjMsg']);
    ?>
   
    const projects = Array.from(document.querySelectorAll('[class="card"]')).map(item=>item.id);
    for(let i=0; i<=projects.length; i++){
        const card = document.getElementById(i);
        if(card){

            if(card.querySelector("[id='status']").value.toLowerCase()==="open"){
                document.getElementById(i).style.backgroundColor="green";
            }
            if(card.querySelector("[id='status']").value.toLowerCase()==="closed"){
                document.getElementById(i).style.backgroundColor="grey";
            }
            if(card.querySelector("[id='status']").value.toLowerCase()==="new"){
                document.getElementById(i).style.backgroundColor="yellow";
            }
        }
    }
    
</script>