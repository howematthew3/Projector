import zmq
import duckdb
import pandas as pd
pd.set_option('display.max_columns', None)
import csv
from datetime import datetime
#setup ZMQ

context = zmq.Context()
socket = context.socket(zmq.REP)
socket.bind("tcp://localhost:49155")

def getProjects(field, criteria):

    #read data from request and pull info from DB table
    query = f"""
            SELECT *
            FROM read_csv('CData.csv')
            WHERE "{field}" = '{criteria}'
        """
    result_df = duckdb.query(query).df()
    #Save related data to replyData in JSON format so it can be sent
    replyData = result_df.to_json(orient='records')
    #Send Reply to Requester
    socket.send_json(replyData)
def pushUpdates(proj, criteria, targetColumn, newData):
    #get all results from file
    with open('CData.csv', mode="r", encoding="utf-8-sig", newline='') as csvfile:
        reader = csv.DictReader(csvfile)
        newFile = []
        for row in reader:
            # find your match and insert your update
            if row[proj] == criteria:
                row[targetColumn] = newData
            newFile.append(row)
    # write back to CSV
    with open('CData.csv', mode="w", encoding="utf-8-sig", newline='') as csvfile:
        writer=csv.DictWriter(csvfile, fieldnames=newFile[0].keys())
        writer.writeheader()
        writer.writerows(newFile)
    socket.send_json({"Status": "Success", "Message": "Row Updated"})
def addRow(new_data_dict):
    #convert datetime
    sdObj = datetime.strptime(new_data_dict['Start Date'], "%Y-%m-%d")
    new_data_dict['Start Date'] = f"{sdObj.month}/{sdObj.day}/{sdObj.year}"

    # Convert End Date
    edObj = datetime.strptime(new_data_dict['End Date'], "%Y-%m-%d")
    new_data_dict['End Date'] = f"{edObj.month}/{edObj.day}/{edObj.year}"

    # Appends a new row dictionary to the CSV
    with open('CData.csv', mode="a", encoding="utf-8-sig", newline='') as csvfile:
        writer = csv.DictWriter(csvfile, fieldnames=new_data_dict.keys())
        writer.writerow(new_data_dict)
    print(new_data_dict)
    socket.send_json({"Status": "Success", "Message": "Row Added"})

def loadState():
    df=pd.read_csv('CData.csv')
    replyData = df.to_dict(orient='records')
    socket.send_json(replyData)

def updateProjectRow(critCol, criteria, newData):
    #get all results from file
    with open('CData.csv', mode="r", encoding="utf-8-sig", newline='') as csvfile:
        reader = csv.DictReader(csvfile)
        newFile = []
        for row in reader:
            # find your match and insert your update
            if row[critCol] == criteria:
                for colVal in row:
                    if colVal in newData:
                        val = str(newData[colVal]).strip()

                        # --- THE DYNAMIC DATE CASTING ---
                        # Look for strings shaped like '2026-06-10'
                        if len(val) == 10 and val[4] == '-' and val[7] == '-':
                            try:
                                d_obj = datetime.strptime(val, "%Y-%m-%d")
                                val = d_obj.strftime("%m/%d/%Y").lstrip("0").replace("/0", "/")
                            except ValueError:
                                pass  # Not a valid date format, treat as standard text
                        # ---------------------------------

                        row[colVal] = val
            newFile.append(row)
    # write back to CSV
    with open('CData.csv', mode="w", encoding="utf-8-sig", newline='') as csvfile:
        writer=csv.DictWriter(csvfile, fieldnames=newFile[0].keys())
        writer.writeheader()
        writer.writerows(newFile)
    socket.send_json({"Status": "Success", "Message": "Row Updated"})
#Listen and reply to request
while True:

    requestData=socket.recv_json()

    #Read data from JSON sent from request file

    if requestData["Action"]=="getProjects":
        getProjects(requestData["Criteria Column"], requestData["Criteria"])
    elif requestData["Action"]=="pushUpdates":
        pushUpdates(requestData["Criteria Column"], requestData["Criteria"], requestData["Data Column"], requestData["New Data"])
    elif requestData["Action"]=="loadState":
        loadState()
    elif requestData["Action"] == "addRow":
        addRow(requestData["New Data"])
    elif requestData["Action"] == "updateProjectRow":
        updateProjectRow(requestData["Criteria Column"], requestData["Criteria"], requestData["New Data"])