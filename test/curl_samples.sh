#!/usr/bin/env bash
# curl_samples.sh - examples (adjust host/path as needed)
BASE="http://localhost/wbox_security/demo"

echo "Login (form POST)"
curl -i -X POST -d "username=alice&password=pass123" "$BASE/login.php"

echo
echo "Refresh (POST) - requires refresh_token cookie in browser or specify refresh_token param"
curl -i -X POST -d "refresh_token=YOUR_REFRESH_TOKEN_HERE" "$BASE/refresh.php"

echo
echo "Access dashboard with Authorization header"
curl -i -H "Authorization: Bearer YOUR_JWT_HERE" "$BASE/dashboard.php"
