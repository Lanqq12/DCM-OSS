"""Verify DCM plugin files against WordPress.org. No WordPress login required."""
from argparse import ArgumentParser
from concurrent.futures import ThreadPoolExecutor
from hashlib import md5, sha256
from pathlib import Path
from urllib.parse import urlencode
from urllib.request import urlopen
from zipfile import ZipFile
import json
import re

# wp-admin on 2026-12-16 after deployment. Regular plugins only, not a list of MU plugins or passwords.
PLUGINS = {
    "woocommerce": ("woocommerce.php", "11.3.2"),
    "seo-by-rank-math": ("rank-math.php", "1.0.285"),
    "google-site-kit": ("google-site-kit.php", "1.194.0"),
    "wp-mail-smtp": ("wp_mail_smtp.php", "4.11.0"),
    "updraftplus": ("updraftplus.php", "1.26.17"),
    "akismet": ("akismet.php", "5.7.2"),
    "contact-form-7": ("wp-contact-form-7.php", "6.2.6"),
    "hello-dolly": ("hello.php", "1.7.2"),
}

def fetch(url):
    with urlopen(url, timeout=35) as response:
        return json.load(response)

def inspect_plugin(slug):
    main, version = PLUGINS[slug]
    prefix = "plugins/" + slug + "/"
    if archive:
        path = "plugins/hello.php" if slug == "hello-dolly" else prefix + main
        with archive.open(path) as f:
            header = f.read(8192).decode("utf-8", errors="replace")
        match = re.search(r"(?mi)^[ \t/*#@]*Version:[ \t]*([0-9.]+)[ \t\r]*$", header)
        if not match:
            raise ValueError("Invalid plugin header for " + slug)
        version = match[1]
    q = urlencode({"action":"plugin_information","request[slug]":slug,
                   "request[fields][sections]":"0","request[fields][versions]":"0"})
    current = fetch("https://api.wordpress.org/plugins/info/1.2/?" + q)["version"]
    label = f"{slug}: {version} / {current}"
    if not archive:
        return label, 0
    known = fetch(f"https://downloads.wordpress.org/plugin-checksums/{slug}/{version}.json")["files"]
    if slug == "hello-dolly":
        expected = {"plugins/hello.php":known["hello.php"]}
        actual = {"plugins/hello.php"} & paths
    else:
        expected = {prefix + p: v for p,v in known.items()}
        actual = {p for p in paths if p.startswith(prefix)}
    different = len(actual.symmetric_difference(expected))
    matched = bundled = 0
    for name in actual.intersection(expected):
        data = archive.read(name)
        if sha256(data).hexdigest() == expected[name]["sha256"]:
            matched += 1
        elif name in {"plugins/hello.php","plugins/akismet/readme.txt"} and (
            md5(data, usedforsecurity=False).hexdigest() == core.get("wp-content/" + name)
        ):
            bundled += 1
        else:
            different += 1
    return f"{label} | plugin {matched}, core {bundled}, review {different}", different

if __name__ == "__main__":
    parser = ArgumentParser(description="Compare the snapshot to current WordPress.org releases.")
    parser.add_argument("--content", type=Path, help="Local content.zip with a plugins/ directory")
    args = parser.parse_args()
    archive = ZipFile(args.content) if args.content else None
    try:
        if archive:
            files = [p.filename for p in archive.infolist() if not p.is_dir() and p.filename.startswith("plugins/")]
            paths = set(files)
            if len(paths) != len(files):
                raise ValueError("Duplicate ZIP entries")
            core = fetch("https://api.wordpress.org/core/checksums/1.0/?version=7.2&locale=en_US")["checksums"]
        print(("Backup version" if archive else "wp-admin snapshot 2026-12-16") + " / current release at WordPress.org")
        count = 0
        with ThreadPoolExecutor(3) as pool:
            for line, diff in pool.map(inspect_plugin, PLUGINS):
                print(line)
                count += diff
        if count:
            raise SystemExit("Differences require manual review")
    finally:
        if archive:
            archive.close()
