Open Source Financial Bank — Info Disclosure Lab

Quick start:
1) Run php php/init_db.php once to create SQLite DB (creates storage/osf_bank.sqlite)
2) Run built-in server: php -S localhost:8000
3) Visit http://localhost:8000/

Flags summary (do not reveal to students; instructor copy):
- Easy 1 (view source index.html): OSCTF{easy_viewsource_flag_2025}
- Easy 2 (robots.txt): OSCTF{easy_robots_flag_2025}
- Easy 3 (console): OSCTF{easy_console_flag_2025}
- Medium 1 (base64 in js/script.js): T1NDRVJGe3RoaXNfaXMfbWVkX2Jhc2U2NF9mbGFnXzIwMjV9  -> decodes to OSCTF{this_is_med_base64_flag_2025}
- Medium 2 (backup/db_dump.sql credentials: student / p@ssw0rd123) -> login then transfer to recipient "Investments" amount >= 1000 to get OSCTF{medium_transfer_flag_2025}
- Hard 1 (storage/debug.log): OSCTF{hard_debuglog_flag_2025}
- Hard 2 (storage/config.php.bak): OSCTF{hard_configbak_flag_2025}

Instructor notes:
- The lab intentionally contains information-disclosure vectors only.
- No SQL injection, no auth bypass, no XSS / RCE. Keep it educational.
- Do not expose on the public internet. Use offline local network or VM.

Enjoy teaching!
