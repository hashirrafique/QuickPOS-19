#!/usr/bin/env bash
# End-to-end smoke test: serves the site with PHP's built-in server and checks
# the landing page and the whole contact-form flow over real HTTP.
#
# Run locally:  bash tests/http-smoke.sh
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
PORT="${PORT:-8085}"
BASE="http://127.0.0.1:${PORT}"
JAR="$(mktemp)"
LOG="$(mktemp)"

php -S "127.0.0.1:${PORT}" -t "$ROOT" >"$LOG" 2>&1 &
SERVER_PID=$!
trap 'kill "$SERVER_PID" 2>/dev/null || true; rm -f "$JAR" "$LOG"' EXIT

for _ in $(seq 1 40); do
  curl -s -o /dev/null "$BASE/" && break
  sleep 0.25
done

failures=0
check() {
  local name="$1" condition="$2"
  if eval "$condition"; then
    echo "  PASS  $name"
  else
    echo "  FAIL  $name"
    failures=$((failures + 1))
  fi
}

# 1. Landing page renders every section.
page="$(curl -s -c "$JAR" -b "$JAR" "$BASE/index.php")"
for id in top hero features pricing contact; do
  check "landing page has #$id" 'grep -q "id=\"$id\"" <<<"$page"'
done
check "pricing shows Basic, Pro and Enterprise" 'grep -q ">Basic<" <<<"$page" && grep -q ">Pro<" <<<"$page" && grep -q ">Enterprise<" <<<"$page"'

token="$(grep -o 'name="csrf_token" value="[^"]*"' <<<"$page" | sed 's/.*value="//; s/"$//')"
check "form carries a CSRF token" '[ -n "$token" ]'

# 2. Empty submission is rejected with all three messages.
status="$(curl -s -o /dev/null -w '%{http_code} %{redirect_url}' -c "$JAR" -b "$JAR" \
  --data-urlencode "csrf_token=$token" --data-urlencode "name=" --data-urlencode "email=" --data-urlencode "message=" \
  "$BASE/contact.php")"
check "empty submit redirects back to the form (303)" '[[ "$status" == "303 "*"index.php#contact" ]]'
page="$(curl -s -c "$JAR" -b "$JAR" "$BASE/index.php")"
check "shows 'Please enter your name.'" 'grep -q "Please enter your name." <<<"$page"'
check "shows 'Please enter your email address.'" 'grep -q "Please enter your email address." <<<"$page"'
check "shows 'Please enter a message.'" 'grep -q "Please enter a message." <<<"$page"'

# 3. Invalid email is rejected and the typed name is kept.
token="$(grep -o 'name="csrf_token" value="[^"]*"' <<<"$page" | sed 's/.*value="//; s/"$//')"
curl -s -o /dev/null -c "$JAR" -b "$JAR" \
  --data-urlencode "csrf_token=$token" --data-urlencode "name=Usman Bal" --data-urlencode "email=usman.example.com" \
  --data-urlencode "message=Please call me about the Pro plan." "$BASE/contact.php"
page="$(curl -s -c "$JAR" -b "$JAR" "$BASE/index.php")"
check "invalid email shows the format message" 'grep -q "Please enter a valid email address" <<<"$page"'
check "previously typed name is kept" 'grep -q "value=\"Usman Bal\"" <<<"$page"'

# 4. Valid submission goes to the thank-you page.
token="$(grep -o 'name="csrf_token" value="[^"]*"' <<<"$page" | sed 's/.*value="//; s/"$//')"
status="$(curl -s -o /dev/null -w '%{http_code} %{redirect_url}' -c "$JAR" -b "$JAR" \
  --data-urlencode "csrf_token=$token" --data-urlencode "name=Usman Bal" --data-urlencode "email=usman@example.com" \
  --data-urlencode "message=Please call me about the Pro plan." --data-urlencode "plan=pro" "$BASE/contact.php")"
check "valid submit redirects to thank-you.php (303)" '[[ "$status" == "303 "*"thank-you.php" ]]'
thanks="$(curl -s -c "$JAR" -b "$JAR" "$BASE/thank-you.php")"
check "thank-you page greets the visitor by name" 'grep -q "Thanks, Usman!" <<<"$thanks"'

# 5. Thank-you page cannot be opened directly, and GET on contact.php is refused.
status="$(curl -s -o /dev/null -w '%{http_code}' -c "$JAR" -b "$JAR" "$BASE/thank-you.php")"
check "thank-you.php without a submission redirects" '[ "$status" = "303" ]'
status="$(curl -s -o /dev/null -w '%{http_code}' "$BASE/contact.php")"
check "GET contact.php redirects to the form" '[ "$status" = "303" ]'

# 6. Missing CSRF token is refused.
curl -s -o /dev/null -c "$JAR" -b "$JAR" --data-urlencode "name=Usman Bal" --data-urlencode "email=usman@example.com" \
  --data-urlencode "message=Please call me about the Pro plan." "$BASE/contact.php"
page="$(curl -s -c "$JAR" -b "$JAR" "$BASE/index.php")"
check "missing CSRF token is refused" 'grep -q "Your session expired" <<<"$page"'

echo
if [ "$failures" -gt 0 ]; then
  echo "Smoke test failed: $failures check(s) failed."
  echo "--- server log ---"
  cat "$LOG"
  exit 1
fi
echo "Smoke test passed."
