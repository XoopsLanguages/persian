#!/usr/bin/env bash
#
# qa.sh — one-command quality gate for a XOOPS language pack.
# Runs, in order: NUL scan -> encoding check -> php -l syntax -> cross-language
# lint -> (optional) orphan report. Prints PASS/FAIL per stage and a final verdict.
#
# Usage:
#   bash tools/qa.sh <target_dir> [--codebase <xoops_htdocs>] [--lang <name>]
#   bash tools/qa.sh .                      # QA the whole 271/ staging tree
#   bash tools/qa.sh . --codebase /path/to/XoopsCore27   # also run orphan check
#
# Exit 0 = all gates passed, 1 = at least one failed. Suitable for CI or a
# pre-release checklist. Requires php on PATH for syntax/lint stages.

set -uo pipefail
DIR="${1:-.}"; shift || true
CODEBASE=""; LANGFILTER=""
while [ $# -gt 0 ]; do
  case "$1" in
    --codebase) CODEBASE="$2"; shift 2;;
    --lang)     LANGFILTER="--lang=$2"; shift 2;;
    *) echo "unknown arg: $1"; exit 2;;
  esac
done

HERE="$(cd "$(dirname "$0")" && pwd)"
PHP="$(command -v php || true)"
fail=0
run() { echo; echo "=== $1 ==="; shift; "$@"; local rc=$?; if [ $rc -ne 0 ]; then echo ">> FAIL"; fail=1; else echo ">> PASS"; fi; }

run "NUL bytes"      "$PHP" "$HERE/find_nul_bytes.php" "$DIR"
run "Encoding"       "$PHP" "$HERE/check_encoding.php" "$DIR"
if [ -n "$PHP" ]; then
  echo; echo "=== PHP syntax (php -l) ==="
  errs=0
  while IFS= read -r f; do
    "$PHP" -l "$f" >/dev/null 2>&1 || { echo "SYNTAX: $f"; "$PHP" -l "$f" 2>&1 | sed 's/^/   /'; errs=1; }
  done < <(find "$DIR" -type f -name '*.php' -not -path '*/tools/*' -not -path '*/.git/*')
  if [ $errs -ne 0 ]; then echo ">> FAIL"; fail=1; else echo "ok"; echo ">> PASS"; fi
else
  echo "!! php not found — skipping syntax + lint stages"
fi

if [ -n "$PHP" ]; then
  run "Cross-language lint" "$PHP" "$HERE/lint_language.php" "$DIR" --skip-untranslated $LANGFILTER
fi

if [ -n "$CODEBASE" ] && [ -n "$PHP" ]; then
  echo; echo "=== Orphan constants (against $CODEBASE) ==="
  "$PHP" "$HERE/find_orphan_constants.php" "$CODEBASE" --lang=english | tail -5
  echo "(review only — never auto-delete)"
fi

echo; echo "==================================================="
if [ $fail -eq 0 ]; then echo "QA RESULT: ✅ ALL GATES PASSED"; else echo "QA RESULT: ❌ FAILURES ABOVE — fix before release"; fi
exit $fail
