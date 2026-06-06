<?php
    session_start();
    if(!empty($_SESSION['isLoggedIn'])){
        echo "<h3>Welcome " . htmlspecialchars($_SESSION['username'] );
    }else{
        header("Location: http://localhost");
        exit();
    }
?>

<a data-bs-toggle="collapse" data-bs-target="#sort" class='sort' href="#">Sort Projects</a>
<div id="sort" class="collapse"data-bs-toggle="tooltip" 
       data-bs-placement="bottom" 
       title="Sort Your Projects">
    <form method='POST' action=''>
        <ul class="list-group">
            <li class="list-group-item"><button type='submit' name='startDate' >Sort by Start</button></li>
            <li class="list-group-item"><button type='submit' name='name' >Sort By Name</button></li>
            <li class="list-group-item"><button type='submit' name='cost' >Sort By Cost</button></li>
        </ul>
    </form>
</div>

<?php
include "indexPages.php";
include "projectsComm.php";
    $maxArr=count($resultArr)+1;
    for($i=0; $i<count($resultArr);$i++){
    
    $startDate = DateTime::createFromFormat('m/d/Y', $resultArr[$i]['Start Date']);
    $endDate = DateTime::createFromFormat('m/d/Y', $resultArr[$i]['End Date']);
    //Need to add file upload ability
    echo "<div class='card' id=$i>
            <h2>'".$resultArr[$i]['Project Name']."'</h2><br>
            <form method='POST', action='' enctype='multipart/form-data'>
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
                <div class='mb-3'>
                    <label for='formFile' class='form-label'>File input</label>
                    <input class='form-control' type='file' id='formFile'>
                </div>
                <button type='submit' class='btn btn-primary' data-bs-toggle='collapse' data-bs-target='#msg_$i' name='buttonId' value=$i>Submit Updates</button>
                <div id='msg_$i'></div>
                <input type='hidden' name='product_id' value=$maxArr>
            </form> 
        </div><br>";
    }
    //this echo should be replaced by a form to create a new project with all required fields
    echo"<div class='card' id='new'>
            <H2>New Project</H1><br>
            <form method='POST' action=''>
                <input type='hidden' name='newIndex' value='".$maxArr."'>
                <label for='scope'>Project Name:</label><br>
                <input type='text' name='newProjectName' value=''><br>
                <label for='scope'>Scope:</label><br>
                <input type='text' id='scope_' name='newScope' value=''><br>
                <label for='sdate'>Start Date:</label><br>
                <input type='date' id='sdate_' name='newSdate' value=''><br><br>
                <label for='edate'>End Date:</label><br>
                <input type='date' id='edate_' name='newEdate' value=''><br><br>
                <label for='status'>Project Status:</label><br>
                <input type='text' id='status_' name='newStatus' value=''><br><br>
                <label for='assigned'>To Do Person:</label><br>
                <input type='text' id='assigned_' name='newAname' value=''><br><br>
                <label for='cost'>Cost:</label><br>
                <input type='text' id='cost_' name='newCost' value=''><br><br>
                <div id='msg_$maxArr'></div>
                <button type='submit' class='btn btn-primary' data-bs-toggle='collapse' data-bs-target='#msg_$maxArr' name='newRow', value='newRow'>New Project</button>
                <div class='collapse' id='msg_$maxArr'>You have created a new project</div>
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
    for(let i=0; i<projects.length; i++){
        const card = document.getElementById(i);
        if(card){

            if(card.querySelector(`[id='status_${i}']`).value.toLowerCase()==="open"){
                card.style.backgroundColor="green";
            }
            if(card.querySelector(`[id='status_${i}']`).value.toLowerCase()==="closed"){
                card.style.backgroundColor="grey";
            }
            if(card.querySelector(`[id='status_${i}']`).value.toLowerCase()==="new"){
                card.style.backgroundColor="yellow";
            }
        }
    }
    
</script>