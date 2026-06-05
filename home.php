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
    $proj=array(
        array("Project 1", "Defualt Scope", "1/1/2026", "5/4/2026", "open", "Matthew"),
        array("Project 2", "Defualt Scope", "1/1/2026", "5/4/2026", "closed", "Matthew"),
        array("Project 3", "Defualt Scope", "1/1/2026", "5/4/2026", "open", "Matthew"),
    );
    for($i=0; $i<3;$i++){
    echo "<div class='card' id=$i>
            <p>".$proj[$i][0]."</p><br>
            <form>
                <label for='scope'>Scope:</label><br>
                <input type='text' id='scope_$i' name='scope' value='".$proj[$i][1]."'><br>
                <label for='sdate'>Start Date:</label><br>
                <input type='text' id='sdate' name='sdate' value=".$proj[$i][2]."><br><br>
                <label for='edate'>End Date:</label><br>
                <input type='text' id='edate' name='edate' value=".$proj[$i][3]."><br><br>
                <label for='status'>Project Status:</label><br>
                <input type='text' id='status' name='edate' value=".$proj[$i][4]."><br><br>
                <label for='assigned'>To Do Person:</label><br>
                <input type='text' id='addigned' name='aname' value=".$proj[$i][5]."><br><br>
                <button type='button' class='btn btn-primary' >Upload File</button>
                <button type='button' class='btn btn-primary' data-bs-toggle='collapse' data-bs-target='#msg_$i'>Submit</button>
                <div class='collapse' id='msg_$i'>You have submitted your project updates</div>
            </form> 
        </div><br>";
    }
    echo"<div class='card' id='new'>
            <p>".$proj[$i][0]."</p><br>
            <form>
                <button type='button' class='btn btn-primary' data-bs-toggle='collapse' data-bs-target='#msg_$i'>New Project</button>
                <div class='collapse' id='msg_$i'>You have created a new project</div>
            </form> 
        </div><br>";

    echo'<a href="#" class="previous">&laquo; Previous</a>';

       
?>
<script>
    const projects = Array.from(document.querySelectorAll('[class="card"]')).map(item=>item.id);
    for(let i=0; i<=projects.length; i++){
        const card = document.getElementById(i);
        if(card){

            if(card.querySelector("[id='status']").value==="open"){
                document.getElementById(i).style.backgroundColor="green";
            }
            if(card.querySelector("[id='status']").value==="closed"){
                document.getElementById(i).style.backgroundColor="grey";
            }
        }
    }
    
</script>