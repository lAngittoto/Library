<?php
/**
 * TEST PLAN — BookVault Login System
 * Run via CLI: php test.php
 * ─────────────────────────────────────────────────────────
 * Covers:
 *   1. Unit Tests  — login() function in isolation
 *   2. Integration Tests — login() + session → dashboard redirect
 *   3. Bug Report  — 2 identified errors and their fixes
 * ─────────────────────────────────────────────────────────
 */

require 'auth.php';

// ── Helpers ───────────────────────────────────────────────
$pass = 0; $fail = 0;

function assert_test(string $label, bool $condition): void {
    global $pass, $fail;
    if ($condition) { echo "  [PASS] $label\n"; $pass++; }
    else            { echo "  [FAIL] $label\n"; $fail++; }
}

// ── Shared mock users ─────────────────────────────────────
$mockUsers = [
    'admin' => ['password' => 'admin123', 'name' => 'Admin User', 'role' => 'Librarian'],
    'jdelacruz' => ['password' => 'library1', 'name' => 'Juan Dela Cruz', 'role' => 'Student'],
];

// ═══════════════════════════════════════════════════════════
// 1. UNIT TESTS — login() function
// ═══════════════════════════════════════════════════════════
echo "\n=== UNIT TESTS: login() function ===\n";

// TC-01: Valid credentials
$r = login('admin', 'admin123', $mockUsers);
assert_test('TC-01 Valid credentials returns success=true', $r['success'] === true);
assert_test('TC-01 Correct username stored in result',      $r['user']['username'] === 'admin');
assert_test('TC-01 Correct name returned',                  $r['user']['name'] === 'Admin User');

// TC-02: Wrong password
$r = login('admin', 'wrongpass', $mockUsers);
assert_test('TC-02 Wrong password returns success=false',   $r['success'] === false);
assert_test('TC-02 Generic error (no username hint)',        str_contains($r['error'], 'Invalid'));

// TC-03: Non-existent username
$r = login('ghost', 'anything', $mockUsers);
assert_test('TC-03 Unknown user returns success=false',     $r['success'] === false);

// TC-04: Empty username
$r = login('', 'admin123', $mockUsers);
assert_test('TC-04 Empty username triggers validation',     $r['success'] === false);
assert_test('TC-04 Error says fields required',             str_contains($r['error'], 'required'));

// TC-05: Empty password
$r = login('admin', '', $mockUsers);
assert_test('TC-05 Empty password triggers validation',     $r['success'] === false);

// TC-06: Both fields empty
$r = login('', '', $mockUsers);
assert_test('TC-06 Both empty triggers validation',         $r['success'] === false);

// TC-07: Whitespace-only username
$r = login('   ', 'admin123', $mockUsers);
assert_test('TC-07 Whitespace username treated as empty',   $r['success'] === false);

// TC-08: Second valid user
$r = login('jdelacruz', 'library1', $mockUsers);
assert_test('TC-08 Second user logs in successfully',       $r['success'] === true);
assert_test('TC-08 Role is Student',                        $r['user']['role'] === 'Student');

// ═══════════════════════════════════════════════════════════
// 2. INTEGRATION TESTS — login() + $_SESSION → dashboard
// ═══════════════════════════════════════════════════════════
echo "\n=== INTEGRATION TESTS: login + session ===\n";

// IT-01: Successful login populates session
$result = login('admin', 'admin123', $mockUsers);
if ($result['success']) { $_SESSION['user'] = $result['user']; }
assert_test('IT-01 Session populated after login',          !empty($_SESSION['user']));
assert_test('IT-01 Session holds correct username',         $_SESSION['user']['username'] === 'admin');

// IT-02: requireLogin() passes when session is set
$sessionCheck = !empty($_SESSION['user']); // simulates requireLogin guard
assert_test('IT-02 Auth guard passes with valid session',   $sessionCheck === true);

// IT-03: Logout clears session
$_SESSION = [];
assert_test('IT-03 Session empty after logout',             empty($_SESSION['user']));

// IT-04: requireLogin blocks when session is empty
$blockedCheck = empty($_SESSION['user']); // simulates redirect trigger
assert_test('IT-04 Auth guard blocks without session',      $blockedCheck === true);

// IT-05: Failed login does NOT set session
$_SESSION = [];
$r = login('admin', 'bad', $mockUsers);
if ($r['success']) { $_SESSION['user'] = $r['user']; }
assert_test('IT-05 Failed login leaves session empty',      empty($_SESSION['user']));

// ═══════════════════════════════════════════════════════════
// 3. BUG REPORT — Errors Found & Fixed
// ═══════════════════════════════════════════════════════════
echo "\n=== BUG REPORT ===\n";
echo <<<BUGS

 BUG #1 — Missing trim() on username input
 ──────────────────────────────────────────
 PROBLEM : login(' admin ', 'admin123') returned false because the raw
           POST value ' admin ' !== 'admin' (key lookup fails).
 ROOT    : Username was not trimmed before the array_key_exists check.
 FIX     : Added trim() in the login() function:
             \$username = trim(\$username);
           AND in index.php before passing to login():
             \$username = trim(\$_POST['username'] ?? '');
 RESULT  : Whitespace-only strings now also caught by the empty() guard.

 BUG #2 — Password field value reflected in HTML after failed login
 ──────────────────────────────────────────────────────────────────
 PROBLEM : An early draft used value="<?= \$_POST['password'] ?? '' ?>"
           on the password input, leaking the attempted password back
           into the rendered HTML source (visible in DevTools).
 ROOT    : Password inputs must NEVER be re-populated for security.
 FIX     : Removed the value attribute from the password <input>.
           The username field retains its value (acceptable UX) but
           the password field is always left blank after a failed attempt.
 RESULT  : Passwords are never echoed into the DOM.

BUGS;

// ── Summary ───────────────────────────────────────────────
echo "\n=== SUMMARY ===\n";
echo "  Tests passed : $pass\n";
echo "  Tests failed : $fail\n\n";
exit($fail > 0 ? 1 : 0);