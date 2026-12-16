"""Check the published markup against our local opt-in code. No cookies or JS."""
from concurrent.futures import ThreadPoolExecutor
from html.parser import HTMLParser
from pathlib import Path
from urllib.parse import urlsplit
from urllib.request import urlopen
import re

BASE = "https://danhherlitt.id.vn/"
source = (Path(__file__).resolve().parents[1] / "mu-plugins/dcm-analytics.php").read_text(encoding="utf8")
script = source.split('<script id="dcm16-consent">', 1)[1].split("</script>", 1)[0]
pages = {
    "": "public", "cua-hang/": "public", "tin-tuc-cong-nghe/": "public",
    "san-pham/iphone-16-128gb/": "public", "chinh-sach-bao-mat/": "settings",
    "tai-khoan/": "off", "gio-hang/": "off", "thanh-toan/": "off",
    "theo-doi-don-hang/": "off", "lien-he-danh-mobile/": "off",
}


class Tags(HTMLParser):
    def __init__(self):
        super().__init__()
        self.direct = []
        self.blocks = []
        self.current = False

    def handle_starttag(self, name, attrs):
        if name not in ("script", "iframe"):
            return
        fields = dict(attrs)
        host = urlsplit(fields.get("src") or "").hostname or ""
        if host.endswith(("googletagmanager.com", "google-analytics.com")):
            self.direct.append(host)
        self.current = name == "script" and fields.get("id") == "dcm16-consent"
        if self.current:
            self.blocks.append("")

    def handle_data(self, text):
        if self.current:
            self.blocks[-1] += text

    def handle_endtag(self, name):
        if name == "script":
            self.current = False


def check(path):
    with urlopen(BASE + path, timeout=25) as response:
        target = response.url
        if response.status != 200 or target not in ({BASE + path, BASE + "gio-hang/"} if path == "thanh-toan/" else {BASE + path}):
            raise ValueError(f"Unexpected response for {path}")
        html = response.read().decode("utf8")
    tags = Tags()
    tags.feed(html)
    mode = pages[path]
    if tags.direct or len(tags.blocks) != int(mode != "off"):
        raise ValueError(f"Unexpected Google tag or consent block: {path}")
    if tags.blocks:
        expected = re.sub(r"<\?php .*?\?>", "true" if mode == "settings" else "false", script)
        if tags.blocks[0].strip().splitlines() != expected.strip().splitlines():
            raise ValueError(f"Published consent script differs from repository: {path}")
    if len(re.findall(r"\bG-[A-Z0-9]{10}\b", html)) != int(mode != "off"):
        raise ValueError(f"Unexpected GA4 identifier count: {path}")
    print("OK", path or "/", mode, "->", urlsplit(target).path)


if __name__ == "__main__":
    with ThreadPoolExecutor(max_workers=3) as pool:
        list(pool.map(check, pages))
