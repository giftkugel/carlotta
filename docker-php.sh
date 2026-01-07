#!/usr/bin/env bash

docker run --rm -p 9080:80 -v "$PWD/php/src/":/var/www/html php:8.5-apache
