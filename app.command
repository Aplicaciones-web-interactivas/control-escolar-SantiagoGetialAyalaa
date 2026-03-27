#!/bin/bash
cd "$(dirname "$0")"
./frankenphp php-server -r public/
