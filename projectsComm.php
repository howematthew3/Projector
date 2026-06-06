<?php
session_start();
        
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
    /*
    if($_POST['Action']==="addRow"){
        $action="addRow";
        $formData=["Action"=> $action];
        $jsonString = json_encode($formData);

            //need to convert so that we dont loose data format
        $base64Data = base64_encode(json_encode($formData));
        $pyPath = 'C:/Users/howem/anaconda3/python.exe'; //poiint this to your python exe
        $scriptPath = __DIR__ . '/commProgGetProjects.py';
        $cmd= "\"$pyPath\" \"$scriptPath\" " . escapeshellarg($base64Data) . " 2>&1";
        //send the formatted form data to the .py commProgGetProjects.py so that it can communicate via ZMQ to the services 
        $reply=shell_exec($cmd);
        $resultArr=json_decode(json_decode(trim($reply), true), true);
    }
    
    if($_POST['Action']==="pushUpdates"){
        $criteriaCol=$_POST['criteriaCol'];
        $action="addRow";
        $formData=["Action"=> $action, "Criteria Column"=>$criteriaCol, "Criteria"=>$_POST['buttonId']];
        $jsonString = json_encode($formData);

        $base64Data = base64_encode(json_encode($formData));
        $pyPath = 'C:/Users/howem/anaconda3/python.exe'; //poiint this to your python exe
        $scriptPath = __DIR__ . '/commProgGetProjects.py';
        $cmd= "\"$pyPath\" \"$scriptPath\" " . escapeshellarg($base64Data) . " 2>&1";
        //send the formatted form data to the .py commProgGetProjects.py so that it can communicate via ZMQ to the services 
        $reply=shell_exec($cmd);
        $resultArr=json_decode(json_decode(trim($reply), true), true);
    }*/
    $_POST = array();
      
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

    
?>