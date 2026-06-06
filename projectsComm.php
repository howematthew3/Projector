<?php
session_start();
    //update a row with new data    
    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buttonId'])){
        //get program to update row based on button id fields
        $criteria = $_POST['projectId'] ?? '';
        $scope = $_POST['scope'] ?? '';
        $sdate = $_POST['sdate'] ?? '';
        $edate = $_POST['edate'] ?? '';
        $status = $_POST['status'] ?? '';
        $aname = $_POST['aname'] ?? '';
        $cost = $_POST['cost'] ?? '';
        $projName = $_POST['projectName'] ?? '';
        $formData = ["Action" => "updateProjectRow", "Criteria Column" => "ProjID", "Criteria" => $criteria, "New Data" => ["ProjID" => $criteria, "Project Name" => $projName, "Scope" => $scope, "Cost" => $cost, "Start Date" => $sdate, "End Date" => $edate, "Task Manager" => $aname, "Status" => $status]];      
        
        $jsonString = json_encode($formDatam);

        //need to convert so that we dont loose data format
        $base64Data = base64_encode(json_encode($formData));
        $pyPath = 'C:/Users/howem/anaconda3/python.exe'; //poiint this to your python exe
        $scriptPath = __DIR__ . '/commProgGetProjects.py';
        $cmd= "\"$pyPath\" \"$scriptPath\" " . escapeshellarg($base64Data) . " 2>&1";
        //send the formatted form data to the .py commProgGetProjects.py so that it can communicate via ZMQ to the services 
        $reply=shell_exec($cmd);
        $resultArr=json_decode(trim($reply), true);


        $_SESSION['cardLocation']=$_POST['buttonId'];
        $_SESSION['updatedProjMsg'] = "You have successfully updated your project";
  
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
//adds a row to the DB
    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['newRow'])){
        $rowNum = $_POST['newIndex'] ?? '';
        $scope = $_POST['newScope'] ?? '';
        $sdate = $_POST['newSdate'] ?? '';
        //$sdate=$sdate->format('Y-m-d');
        $edate = $_POST['newEdate'] ?? '';
        //$edate=$edate->format('Y-m-d');
        $status = $_POST['newStatus'] ?? '';
        $aname = $_POST['newAname'] ?? '';
        $cost = $_POST['newCost'] ?? '';
        $projName = $_POST['newProjectName'] ?? '';

        $formData = ["Action" => "addRow", "New Data" => ["ProjID" => $rowNum, "Project Name" => $projName, "Scope" => $scope, "Cost" => $cost, "Start Date" => $sdate, "End Date" => $edate, "Task Manager" => $aname, "Status" => $status]];

        $jsonString = json_encode($formDatam);

        //need to convert so that we dont loose data format
        $base64Data = base64_encode(json_encode($formData));
        $pyPath = 'C:/Users/howem/anaconda3/python.exe'; //poiint this to your python exe
        $scriptPath = __DIR__ . '/commProgGetProjects.py';
        $cmd= "\"$pyPath\" \"$scriptPath\" " . escapeshellarg($base64Data) . " 2>&1";
        //send the formatted form data to the .py commProgGetProjects.py so that it can communicate via ZMQ to the services 
        $reply=shell_exec($cmd);
        $resultArr=json_decode(trim($reply), true);


        $_SESSION['cardLocation']=$_POST['buttonId'];
        $_SESSION['updatedProjMsg'] = "You have successfully updated your project";
  
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
     //Standard load state of all items in the DB 
    $action="loadState";
    $formData=["Action"=> $action];
    $jsonString = json_encode($formData);

    //need to convert so that we dont loose data format
    $base64Data = base64_encode(json_encode($formData));
    $pyPath = 'C:/Users/howem/anaconda3/python.exe'; //poiint this to your python exe
    $scriptPath = __DIR__ . '/commProgGetProjects.py';
    $cmd= "\"$pyPath\" \"$scriptPath\" " . escapeshellarg($base64Data) . " 2>&1";
    //send the formatted form data to the .py commProgGetProjects.py so that it can communicate via ZMQ to the services 
    $reply=shell_exec($cmd);
    $resultArr=json_decode(trim($reply), true);

    //file sorting
    if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['startDate'])){
        usort($resultArr, function($a, $b){
            $dateA = DateTime::createFromFormat('m/d/Y', $a['Start Date']);
            $dateB = DateTime::createFromFormat('m/d/Y', $b['Start Date']);
            return $dateA <=> $dateB;
        });
    }elseif($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])){
        usort($resultArr, function($a, $b){
            return $a['Task Manager']<=>$b['Task Manager'];
        });
    }elseif($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cost'])){
        usort($resultArr, function($a, $b){
            $aCost = (float) str_replace(['$', ','], '', $a['Cost']);
            $bCost = (float) str_replace(['$', ','], '', $b['Cost']);
            return $aCost<=>$bCost;
        });
    }


    //Handles the file upload
   
    if (isset($_FILES['projectFile']) && $_FILES['projectFile']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['projectFile']['tmp_name'];
        $pyPath = 'C:/Users/howem/anaconda3/python.exe'; //poiint this to your python exe
        $scriptPath = __DIR__ . '/fileUploadComm.py';
        $cmd= "\"$pyPath\" \"$scriptPath\" " . escapeshellarg($fileTmpPath) . " 2>&1";
        $reply=shell_exec($cmd);
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }

    $_POST = array();
?>