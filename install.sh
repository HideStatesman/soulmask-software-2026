#!/bin/sh
set -eu
python -m venv .venv
. .venv/bin/activate
pip install -e .
echo installed soulmask-software-2026
# 4h7t-aded
