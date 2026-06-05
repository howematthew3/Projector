import zmq
import json
import sys
from datetime import datetime
import base64

context = zmq.Context()

socket = context.socket(zmq.REQ)
socket.connect("tcp://localhost:5556")

#get User Data And Attempt to Login
base64String = sys.argv[-1]
decodedJSON = base64.b64decode(base64String).decode('utf-8')
data = json.loads(decodedJSON)

socket.send_json(data)

received = socket.recv_json()

print(f"{received['status']}")
