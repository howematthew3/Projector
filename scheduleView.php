<?php
    session_start();
    if(!empty($_SESSION['isLoggedIn'])){
        echo "<h3>Welcome " . htmlspecialchars($_SESSION['username']);
    }else{
        header("Location: http://localhost");
        exit();
    }

include "indexPages.php";
include "projectsComm.php";
    //get projects from DB
    //filter only within current month
    //display as cards with day dividers aka 
    $startDate = (new DateTime())->modify('first day of this month');
    $endMonth = (new DateTime())->modify('+1 month')->modify('first day of this month');
    $interval = new DateInterval('P1D');
    $period = new DatePeriod($startDate, $interval, $endMonth);
    echo "<h1>Schedule View";
    foreach($period as $day){
        echo "<span> <H2 class='date'>------------------------------------------------". $day->format('m/d/Y') . "------------------------------------------------</H1></span><br>";
        for($i=0; $i<count($resultArr);$i++){
            $projStartDate = DateTime::createFromFormat('m/d/Y', $resultArr[$i]['Start Date']);
            $projEndDate = DateTime::createFromFormat('m/d/Y', $resultArr[$i]['End Date']);
            if($day->format('m/d/Y')===$projStartDate->format('m/d/Y'))
            {
                    echo "<div class='card' id='$i'>
                    
                    <H2>".$resultArr[$i]['Project Name']."</H2><br>
                    <form>
                        <label for='scope'>Scope:</label><br>
                        <input readonly class='form-control-plaintext' type='text' id='scope_$i' name='scope' value='".$resultArr[$i]['Scope']."'><br>
                        <label for='edate'>End Date:</label><br>
                        <input readonly class='form-control-plaintext' type='text' id='edate' name='edate' value='".$projEndDate->format('Y-m-d')."'><br><br>
                        <label for='status'>Project Status:</label><br>
                        <input readonly class='form-control-plaintext' type='text' id='status_$i' name='status' value='".$resultArr[$i]['Status']."'><br><br>
                        <label for='assigned'>To Do Person:</label><br>
                        <input readonly class='form-control-plaintext' type='text' id='addigned' name='aname' value='".$resultArr[$i]['Task Manager']."'><br><br>
                        <label for='cost'>Cost:</label><br>
                        <input readonly class='form-control-plaintext' type='text' id='cost_$i' name='cost' value='".$resultArr[$i]['Cost']."'><br><br>
                    </form> 
                </div><br>";
            }
        }
    }
    echo'<a href=".." class="previous">&laquo; Previous</a>';
?>
<script>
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