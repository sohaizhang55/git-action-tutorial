#!/bin/bash
#
# 示例部署脚本：CI 只对它做 bash -n 语法检查，不会真的执行
#
# 用法  bash scripts/deploy.sh <目标目录>

set -euo pipefail

target="${1:-}"
[ -n "$target" ] || { echo "用法: bash $0 <目标目录>" >&2; exit 1; }

echo "[Info] 部署到 ${target}"
