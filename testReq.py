import zmq
import time


context = zmq.Context()
socket = context.socket(zmq.REQ)
socket.connect("tcp://localhost:49155")

#this is an example of pushing an update
#testPackage={"Action": "pushUpdates", "Criteria Column": "ProjID", "Criteria": "2","Data Column": "Scope", "New Data": "More updates? YES"}

#this is an example of getting a row based on criteria
#testPackage={"Action": "getProjects", "Criteria Column": "Project Name", "Criteria": "Paint Doors"}

#this is an example of loadstate
#testPackage={"Action": "loadState"}

#this is a test for updateProjRow
testPackage={"Action": "updateProjectRow", "Criteria Column": "ProjID", "Criteria": "2", "New Data":{"ProjID": "2", "Project Name": "Updated Project Name", "Scope": "Dis the new scope", "Cost": "$900", "Start Date": "06/10/2026", "End Date": "06/15/2026", "Task Manager": "Matthew", "Status": "Open" }}

socket.send_json(testPackage)

requestData=socket.recv_json()
print(requestData)