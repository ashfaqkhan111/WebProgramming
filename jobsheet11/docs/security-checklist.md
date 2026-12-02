# SIMPUS-Mini Security Audit Checklist (Jobsheet 11)

Comprehensive security audit covering Jobsheets 7–10, verifying and hardening 5 core web security vulnerabilities.

## Security Audit Summary

| # | Vulnerability | Found in | Before | After (Repair) |
|---|---|---|---|---|
| 1 | **SQL Injection** | `books/*.php`, `members/*.php`, `auth/proses_login.php`, `auth/proses_register.php` | All database queries already used PDO prepared statements (`$pdo->prepare()` + `:parameter` placeholders) since Jobsheet 8. | Re-audited and confirmed safe — no query concatenates `$_POST` or `$_GET` directly into SQL. Verified with classic payload `' OR '1'='1` on `auth/login.php`: login rejected with `"Username or password is incorrect."`. |
| 2 | **XSS (Cross-Site Scripting)** | `books/list.php`, `books/editbook.php`, `members/list.php`, `members/editMember.php`, `includes/header.php`, `includes/footer.php`, `auth/login.php`, `auth/register.php`, `index.php` | In Jobsheets 7–9, database fields (`title`, `author`, `name`, `address`, `phone_number`), `$_GET['q']` search input, flash messages, and `$_SESSION['name']` were echoed directly into HTML without escaping. | Added reusable `e($value)` helper in `includes/helpers.php` using `htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8')` and loaded via `includes/header.php`. All user-supplied / DB / `$_GET` / `$_SESSION` outputs are now wrapped with `e()`. Verified by saving `<script>alert(1)</script>` as a book title: rendered as literal text without executing JavaScript. |
| 3 | **CSRF (Cross-Site Request Forgery)** | All POST forms and handlers: `auth/login.php`, `auth/proses_login.php`, `auth/register.php`, `auth/proses_register.php`, `books/addBook.php`, `books/addBook_process.php`, `books/editbook.php`, `books/process_editbook.php`, `books/list.php`, `books/hapus.php`, `members/addMember.php`, `members/addMember_process.php`, `members/editMember.php`, `members/process_editMember.php`, `members/list.php`, `members/deleteMember.php` | Forms checked `$_SERVER['REQUEST_METHOD'] === 'POST'` only, without verifying request origin or a per-session secret token. | Added `includes/csrf.php` providing `csrf_token()` (`bin2hex(random_bytes(32))`), `csrf_field()`, and `csrf_verify()` (`hash_equals()` + HTTP `403`). Inserted `csrf_field()` into every POST form and enforced `csrf_verify()` at the start of every POST handler before touching the database. Verified: submitting a POST request without `csrf_token` returns HTTP `403 Forbidden`. |
| 4 | **Input Validation & Sanitation** | `books/addBook_process.php`, `books/editbook.php`, `books/process_editbook.php`, `books/hapus.php`, `members/addMember_process.php`, `members/editMember.php`, `members/process_editMember.php`, `members/deleteMember.php`, `auth/proses_register.php` | Server-side required checks and integer validation existed, but record IDs in hidden inputs and handlers were not consistently cast to `(int)`. | Re-audited all required-field, integer (`FILTER_VALIDATE_INT`), non-negative stock, password length (`strlen($password) < 6`), and duplicate checks. Added explicit `(int)` type casting on all `id`, `year`, and `stock` values in hidden inputs, edit links, and handlers. |
| 5 | **Session Fixation** | `auth/proses_login.php` | Prior to hardening, keeping the pre-login session ID after authentication could allow an attacker who knew the pre-login session ID to hijack the authenticated session. | Called `session_regenerate_id(true)` immediately after `password_verify()` succeeds and before storing `$_SESSION['user_id']`, `$_SESSION['name']`, and `$_SESSION['role']`, invalidating the old session ID on the server. |

---

## Implementation Notes

- **Guard Order (`auth.php` before `csrf.php`)**: On all protected POST handlers (`books/addBook_process.php`, `books/process_editbook.php`, `books/hapus.php`, `members/addMember_process.php`, `members/process_editMember.php`, `members/deleteMember.php`), `require __DIR__ . '/../includes/auth.php';` always runs **before** `includes/csrf.php` and `includes/connection.php`. Unauthenticated users are immediately redirected (`HTTP 302`) to `../auth/login.php` without triggering CSRF checks or database queries.
- **CSRF Before Database**: On every POST handler, `csrf_verify()` runs **before** `includes/connection.php` and any SQL statements, ensuring forged requests fail fast with `HTTP 403`.
- **GET Search Form**: The search form in `books/list.php` uses `method="get"` (read-only lookup) and intentionally omits a CSRF token.

---

## How to Test

1. **XSS Test**:
   - Log in as an officer, go to `books/addBook.php`, and add a book with title `<script>alert(1)</script>`.
   - Open `books/list.php`: the title displays as literal text `<script>alert(1)</script>` with no JavaScript popup.
2. **CSRF Test (`curl`)**:
   - While logged in (using your session cookie from DevTools), send a POST request without `csrf_token`:
     ```bash
     curl -i -X POST http://localhost:8000/books/addBook_process.php \
       -H "Cookie: PHPSESSID=<your-session-id>" \
       -d "title=Test&author=Test&year=2025&stock=1&category=fiction"
     ```
   - Expected response: `HTTP/1.1 403 Forbidden` with `Request denied: CSRF token invalid or expired.`
3. **Auth Guard Order Test**:
   - Without logging in (or after clicking Logout), open `http://localhost:8000/books/addBook.php` or send an unauthenticated POST to `http://localhost:8000/books/addBook_process.php`.
   - Expected response: `HTTP 302` redirect to `../auth/login.php` (not HTTP 403 and not a DB error).
4. **SQL Injection Test**:
   - On `http://localhost:8000/auth/login.php`, enter username `' OR '1'='1` with any password.
   - Expected result: rejected with `"Username or password is incorrect."`.
