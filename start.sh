#!/bin/bash

docker compose up -d

while [ true ] ; do
    docker ps
    sleep 600
done