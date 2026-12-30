#!/bin/bash
# disconnect_user_hw.sh
# Usage: ./kick-hw.sh <username> <nas_ip> <port> <secret> <framed_ip>

USERNAME=$1
NAS=$2
PORT=$3
SECRET=$4
FRAMED_IP=$5

if [ -z "$USERNAME" ] || [ -z "$NAS" ] || [ -z "$PORT" ] || [ -z "$SECRET" ] || [ -z "$FRAMED_IP" ]; then
  echo "Usage: $0 <username> <nas_ip> <port> <secret> <framed_ip>"
  exit 1
fi

echo "User-Name = $USERNAME
Framed-IP-Address = $FRAMED_IP" | /usr/bin/radclient -x "$NAS:$PORT" disconnect "$SECRET"
if [ $? -eq 0 ]; then
  echo "Success for $USERNAME"
  exit 0
fi

echo "Failed to disconnect user."
exit 1
