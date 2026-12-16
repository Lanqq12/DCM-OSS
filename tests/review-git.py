"""Read-only review of all reachable Git history. Never print matched data."""
import re
import subprocess
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]


def git(*args):
    return subprocess.check_output(["git", *args], cwd=ROOT)


blocked = re.compile(
    r"(^|/)(?:wp-config[^/]*|\.env(?:\..*)?|credentials[^/]*|\.htaccess|"
    r"uploads/.*|wp-content/.*|private/.*|[^/]*\.(?:dpapi|sql|sqlite|zip|gz|pem|key|pfx|bak|bundle))$",
    re.I,
)
patterns = {
    "private-key": rb"-----BEGIN (?:RSA |EC |OPENSSH )?PRIVATE KEY-----",
    "API-key": rb"\b(?:c[ks]_[a-f0-9]{40}|AIza[\w-]{35}|re_[A-Za-z0-9_-]{24,}|gh[pousr]_[\w-]{32,})\b",
    "database-secret": rb"""define\s*\(\s*['"](?:DB_PASSWORD|AUTH_KEY|SECURE_AUTH_KEY|NONCE_SALT)['"]\s*,\s*['"][^'"]{6,}""",
    "database-export": rb"(?i)INSERT\s+INTO\s+.\w+_(?:users|wc_orders|woocommerce_order_items|usermeta)\b",
    "personal-mailbox": rb"(?i)[\w.+-]+@(?:gmail|outlook|yahoo|hotmail)\.com\b",
}
issues = set()
seen = set()
changes = git("log", "--all", "--format=%H %as %aE").splitlines()
for line in changes:
    rev = line.split()[0].decode()
    for record in git("ls-tree", "-r", "-z", rev).split(b"\0"):
        if not record:
            continue
        info, raw_path = record.split(b"\t", 1)
        _, kind, oid = info.split()
        path = raw_path.decode(errors="replace")
        if blocked.search(path):
            issues.add(("private-file", rev[:8], path))
        if kind != b"blob" or oid in seen:
            continue
        seen.add(oid)
        data = git("cat-file", "blob", oid.decode())
        for name, pattern in patterns.items():
            if re.search(pattern, data):
                issues.add((name, rev[:8], path))
print("Commits:", len(changes), "unique blobs:", len(seen))
print("Distinct author addresses:", len({r.split()[2].lower() for r in changes}))
print("Dates:", sorted({r.split()[1].decode() for r in changes}))
for issue in sorted(issues):
    print("Review:", *issue)
print("Findings:", len(issues))
raise SystemExit(int(bool(issues)))
