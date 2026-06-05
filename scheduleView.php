<?php
    session_start();
    if(!empty($_SESSION['isLoggedIn'])){
        echo "Welcome " . htmlspecialchars($_SESSION['username']);
    }else{
        header("Location: http://localhost");
        exit();
    }
    include "indexPages.php";
    //This is a stand in for the data i will get from the py 
    $proj=array(
        array("Project 1", "Defualt Scope", "06/01/2026", "06/04/2026", "open", "Matthew"),
        array("Project 2", "Defualt Scope", "06/08/2026", "06/10/2026", "closed", "Matthew"),
        array("Project 3", "Defualt Scope", "06/14/2026", "06/15/2026", "open", "Matthew"),
    );
    //get projects from DB
    //filter only within current month
    //display as cards with day dividers aka 
    $startDate = (new DateTime())->modify('first day of this month');
    $endMonth = (new DateTime())->modify('+1 month')->modify('first day of this month');
    $interval = new DateInterval('P1D');
    $period = new DatePeriod($startDate, $interval, $endMonth);

    foreach($period as $day){
        echo $day->format('m/d/Y') . "<br>";
        foreach($proj as $row)
        if($day->format('m/d/Y')===$row[2])
            {
                $i=(int)$row;
                echo "<div class='card' id=$i>
                
            <p>".$row[0]."</p><br>
            <form>
                <label for='scope'>Scope:</label><br>
                <input type='text' id='scope_$i' name='scope' value='".$row[1]."'><br>
                <label for='sdate'>Start Date:</label><br>
                <input type='text' id='sdate' name='sdate' value=".$row[2]."><br><br>
                <label for='edate'>End Date:</label><br>
                <input type='text' id='edate' name='edate' value=".$row[3]."><br><br>
                <label for='status'>Project Status:</label><br>
                <input type='text' id='status' name='edate' value=".$row[4]."><br><br>
                <label for='assigned'>To Do Person:</label><br>
                <input type='text' id='addigned' name='aname' value=".$row[5]."><br><br>
                <button type='button' class='btn btn-primary' >Upload File</button>
                <button type='button' class='btn btn-primary' data-bs-toggle='collapse' data-bs-target='#msg_$i'>Submit</button>
                <div class='collapse' id='msg_$i'>You have submitted your project updates</div>
            </form> 
        </div><br>";
            }
    }

?>