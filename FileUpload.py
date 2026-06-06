import os
import zmq
from pathlib import Path

context = zmq.Context()
socket = context.socket(zmq.REP)
socket.bind("tcp://localhost:55553")

fileDir = Path("./files")
fileDir.mkdir(parents=True, exist_ok=True)

print("Receiver listening on port 55553...")

while True:
    try:
        # 1. Receive the filename string
        filename = socket.recv_string()

        # 2. Receive the raw file bytes
        file_bytes = socket.recv()

        # 3. Create the full destination path
        destination_path = fileDir / filename

        # 4. Save the binary data to the destination folder
        with open(destination_path, "wb") as f:
            f.write(file_bytes)

        # 5. Confirm success
        socket.send_string(f"File '{filename}' Uploaded Successfully")

    except Exception as e:
        # If something breaks, notify the client so it doesn't hang forever
        socket.send_string(f"Server Error: {str(e)}")
