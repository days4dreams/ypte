#!/usr/bin/env bash
# Checks the site before it's uploaded: PHP must be valid, the homepage must
# load with no PHP messages, and old addresses must redirect to the homepage.
# Run by GitHub Actions; you can also run it yourself: bash dev/check.sh
set -euo pipefail
cd "$(git rev-parse --show-toplevel)"

echo "Checking PHP syntax..."
git ls-files '*.php' | xargs -n1 php -l > /dev/null

echo "Checking pages..."
PORT=8099
php -d display_errors=1 -d error_reporting=-1 -S 127.0.0.1:$PORT router.php > /tmp/ypte-check.log 2>&1 &
SERVER=$!
trap 'kill $SERVER 2>/dev/null' EXIT
sleep 1

failed=0
check() { # path, expected status
  body=$(curl -s -w '\n%{http_code}' "http://127.0.0.1:$PORT$1")
  code=$(tail -n1 <<< "$body")
  if [ "$code" != "$2" ]; then
    echo "  FAIL $1 returned $code (expected $2)"; failed=1
  elif grep -qiE '(Deprecated|Warning|Notice|Fatal error|Parse error)</?b?>?:' <<< "$body"; then
    echo "  FAIL $1 shows a PHP message"; failed=1
  else
    echo "  ok   $1"
  fi
}
check / 200
check /css/site.css 200
check /images/logo.webp 200
check /about 301
check /services/property 301
check /.deploy-manifest 404

if grep -qiE 'Deprecated|Warning|Notice|Fatal' /tmp/ypte-check.log; then
  echo "PHP reported problems:"; grep -iE 'Deprecated|Warning|Notice|Fatal' /tmp/ypte-check.log | head; failed=1
fi
exit $failed
