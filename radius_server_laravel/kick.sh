#!/bin/bash
# disconnect_user.sh
# Usage: ./disconnect_user.sh <username> <nas_ip> <port> <secret>

USERNAME=$1
NAS=$2
PORT=$3
SECRET=$4

if [ -z "$USERNAME" ] || [ -z "$NAS" ] || [ -z "$PORT" ] || [ -z "$SECRET" ]; then
  echo "Usage: $0 <username> <nas_ip> <port> <secret>"
  exit 1
fi

echo "User-Name = $USERNAME" | /usr/bin/radclient -x "$NAS:$PORT" disconnect "$SECRET"
if [ $? -eq 0 ]; then
  echo "Success for $USERNAME"
  exit 0
fi

echo "Failed to disconnect user."
exit 1
