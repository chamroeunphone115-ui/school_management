<style>
:root {
  --sidebar-w: 230px;
  --bg-app: #f8fafc;
  --bg-surface: #ffffff;
  --bg-subtle: #f1f5f9;
  --ink-900: #0f172a;
  --ink-700: #334155;
  --ink-500: #64748b;
  --ink-400: #94a3b8;
  --brand-600: #2563eb;
  --brand-700: #1d4ed8;
  --brand-50: #eff6ff;
  --danger-600: #dc2626;
  --danger-700: #b91c1c;
  --success-700: #15803d;
  --success-50: #f0fdf4;
  --border-100: #f1f5f9;
  --border-200: #e2e8f0;
  --border-300: #cbd5e1;
  --shadow-card: 0 1px 2px rgba(15, 23, 42, 0.04), 0 6px 16px -4px rgba(15, 23, 42, 0.06);
  --shadow-float: 0 12px 24px -6px rgba(15, 23, 42, 0.12);
}

* {
  box-sizing: border-box;
}

body {
  margin: 0;
  background: var(--bg-app) !important;
  color: var(--ink-900) !important;
  font-family: "Inter", "Segoe UI", Roboto, "Noto Sans Khmer", sans-serif !important;
  font-size: 14px;
  line-height: 1.55;
  -webkit-font-smoothing: antialiased;
}

/* Sidebar វិជ្ជាជីវៈ */
aside, .sidebar, nav[class*="side"] {
  background: linear-gradient(180deg, #0b1324 0%, #111c33 100%) !important;
  border-right: 1px solid rgba(148, 163, 184, 0.14) !important;
  box-shadow: 4px 0 20px rgba(2, 6, 23, 0.08) !important;
}

aside a, .sidebar a, nav[class*="side"] a {
  border-radius: 8px !important;
  transition: background-color 0.16s ease, color 0.16s ease, transform 0.16s ease;
}

aside a:hover, .sidebar a:hover, nav[class*="side"] a:hover {
  background: rgba(59, 130, 246, 0.16) !important;
  color: #ffffff !important;
}

/* Top header bar */
header, .topbar, [class*="topbar"] {
  background: var(--bg-surface) !important;
  border-bottom: 1px solid var(--border-200) !important;
}

/* Headings */
h1 {
  font-size: 24px !important;
  font-weight: 700 !important;
  letter-spacing: -0.02em;
  color: var(--ink-900) !important;
  margin-top: 0 !important;
  margin-bottom: 6px !important;
}

.muted {
  color: var(--ink-500) !important;
  font-size: 13.5px;
}

/* Cards & Panels */
.panel, .card, [class*="card"], [class*="panel"] {
  background: var(--bg-surface) !important;
  border: 1px solid var(--border-200) !important;
  border-radius: 14px !important;
  box-shadow: var(--shadow-card) !important;
  transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
}

.panel:hover, .card:hover {
  border-color: var(--border-300) !important;
  box-shadow: var(--shadow-float) !important;
}

/* Quick actions links ឱ្យមើលទៅដូចប៊ូតុងស្អាត */
main a[href*="students/add"],
main a[href*="attendance"],
.panel a[href] {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  text-decoration: none;
  font-weight: 600;
  font-size: 13px;
  color: var(--brand-700) !important;
  background: var(--brand-50);
  border: 1px solid #bfdbfe;
  padding: 6px 12px;
  border-radius: 8px;
  margin-top: 6px;
  transition: all 0.15s ease;
}

main a[href*="students/add"]:hover,
main a[href*="attendance"]:hover,
.panel a[href]:hover {
  background: var(--brand-600) !important;
  color: #ffffff !important;
  border-color: var(--brand-600);
}

/* Form Inputs & Selects */
label {
  font-size: 12.5px;
  font-weight: 600;
  color: var(--ink-700);
  margin-bottom: 4px;
  display: inline-block;
}

input[type="text"],
input[type="email"],
input[type="password"],
input[type="number"],
input[type="date"],
select,
textarea {
  height: 38px;
  padding: 0 12px !important;
  border: 1px solid var(--border-300) !important;
  border-radius: 9px !important;
  background: var(--bg-surface) !important;
  color: var(--ink-900) !important;
  font-size: 13.5px !important;
  transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

textarea {
  height: auto;
  padding: 10px 12px !important;
}

input:focus, select:focus, textarea:focus {
  outline: none !important;
  border-color: var(--brand-600) !important;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14) !important;
}

/* Primary Buttons */
button, .btn, input[type="submit"] {
  height: 38px;
  padding: 0 16px !important;
  border: none !important;
  border-radius: 9px !important;
  background: var(--brand-600) !important;
  color: #ffffff !important;
  font-size: 13.5px !important;
  font-weight: 600 !important;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  transition: background-color 0.15s ease, transform 0.12s ease, box-shadow 0.15s ease;
}

button:hover, .btn:hover, input[type="submit"]:hover {
  background: var(--brand-700) !important;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(29, 78, 216, 0.25);
}

button:active, .btn:active, input[type="submit"]:active {
  transform: translateY(0);
}

/* Delete Buttons */
form[onsubmit*="confirm"] button,
form[onsubmit*="លុប"] button,
button[class*="delete"],
a[class*="delete"] {
  height: 32px;
  padding: 0 12px !important;
  font-size: 12.5px !important;
  border-radius: 7px !important;
  background: var(--danger-600) !important;
}

form[onsubmit*="confirm"] button:hover,
form[onsubmit*="លុប"] button:hover,
button[class*="delete"]:hover {
  background: var(--danger-700) !important;
  box-shadow: 0 4px 10px rgba(185, 28, 28, 0.22);
}

/* Tables */
.tablewrap {
  overflow-x: auto;
}

table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
}

th {
  background: var(--bg-subtle) !important;
  color: var(--ink-700) !important;
  font-size: 11.5px !important;
  font-weight: 700 !important;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  padding: 12px 16px !important;
  border-bottom: 1px solid var(--border-200) !important;
  text-align: left;
}

td {
  padding: 12px 16px !important;
  border-bottom: 1px solid var(--border-100) !important;
  color: var(--ink-700);
  vertical-align: middle;
}

tr:last-child td {
  border-bottom: none !important;
}

tr:hover td {
  background: #f8faff !important;
  color: var(--ink-900);
}

/* Alerts */
.alert.success {
  background: var(--success-50) !important;
  color: var(--success-700) !important;
  border: 1px solid #bbf7d0 !important;
  border-radius: 10px !important;
  padding: 11px 16px !important;
  margin-bottom: 14px !important;
  font-weight: 500;
}

.alert.error {
  background: #fef2f2 !important;
  color: var(--danger-700) !important;
  border: 1px solid #fecaca !important;
  border-radius: 10px !important;
  padding: 11px 16px !important;
  margin-bottom: 14px !important;
  font-weight: 500;
}

/* Footer ស្អាត និងមិនជាប់ Sidebar */
footer {
  margin-left: var(--sidebar-w);
  padding: 14px 24px !important;
  color: var(--ink-400) !important;
  font-size: 12.5px;
  border-top: 1px solid var(--border-200);
  background: var(--bg-app);
}

@media (max-width: 768px) {
  footer {
    margin-left: 0;
    text-align: center;
  }
}
</style>
</section>
<footer>School Management System</footer>
</main>
<script src="/school_management/assets/js/script.js"></script>
</body>

</html>