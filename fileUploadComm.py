import sys
import zmq
import os

context = zmq.Context()
socket = context.socket(zmq.REQ)
socket.connect("tcp://localhost:55553")

# 1. Target index 1 explicitly, and strip any hidden outer quotes/spaces
test_path = r"C:\Users\howem\Downloads\CS361 - Assignment 8 Combined.pdf"
file_path = os.path.normpath(test_path.strip('"\' '))

# 2. Check if the file actually exists before sending anything
if not os.path.exists(file_path):
    print(f"Error: Python cannot find the PHP file at: {file_path}")
    sys.exit(1)

try:
    filename = os.path.basename(file_path)

    # 3. Read the actual binary data
    with open(file_path, "rb") as f:
        file_bytes = f.read()

    # Debug check: see how many bytes Python is actually reading
    print(f"Sending file: {filename} ({len(file_bytes)} bytes)")

    # 4. Send over ZeroMQ
    socket.send_string(filename, flags=zmq.SNDMORE)
    socket.send(file_bytes)

    received = socket.recv_string()
    print(received)

except Exception as e:
    print(f"Python Error: {str(e)}")