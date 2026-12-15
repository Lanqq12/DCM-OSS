"""Kiểm tra dữ liệu DCM. --live chỉ đọc tài nguyên công khai của website."""
import csv
import json
from pathlib import Path
import sys
import urllib.request as http
from xml.etree import ElementTree as xml

ROOT = Path(__file__).resolve().parents[1]
BASE = "https://danhherlitt.id.vn/"


def check(ok, label):
    if not ok:
        raise ValueError(label)
    print("OK", label)


def rows(name):
    with (ROOT / name).open(encoding="utf-8-sig", newline="") as source:
        return list(csv.DictReader(source))


articles = rows("kiem-tra-20-bai.csv")
products = rows("nguon-anh-san-pham.csv")
urls = {row["URL"] for row in articles}
check(len(articles) == len(urls) == 20 and all(u.startswith(BASE) for u in urls), "20 article URLs")
check(len({row["Ảnh gốc"] for row in articles}) == 20, "20 separate image sources")
check(len(products) == len({row["Sản phẩm"] for row in products}) == 24, "24 product names")
check(all(row["Liên kết gốc"].startswith("https://") and row["Giấy phép"] for row in products), "product sources recorded")
for row in articles:
    check(row["H1"] == "1" and int(row["H2"]) > 0 and row["URL chuẩn khớp"] == "True"
          and int(row["Ký tự mô tả"]) > 0 and int(row["Liên kết nội bộ"]) > 0
          and row["Bài liên quan"] == "True" and row["HTTP ảnh"] == "200"
          and all(row[k].strip() for k in ("ALT", "Ảnh gốc", "Ghi công", "Giấy phép")), row["URL"])
print("Unverified product licenses:", sum(not r["Giấy phép"].startswith("https://") for r in products))


def fetch(path):
    with http.urlopen(BASE + path, timeout=25) as res:
        check(res.status == 200 and res.url.startswith(BASE), path or "HTTPS")
        return res.read()


class Redirect(http.HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        check(code in (301, 308) and newurl == BASE, "permanent redirect to HTTPS")
        return super().redirect_request(req, fp, code, msg, headers, newurl)


if "--live" in sys.argv:
    with http.build_opener(Redirect()).open(BASE.replace("https:", "http:"), timeout=25) as page:
        check(page.url == BASE and page.status == 200, "HTTPS home")
        home = page.read().decode()
        check("zalo.me/" in home and "facebook.com/" in home, "social links")
    check(b"Sitemap:" in fetch("robots.txt"), "robots sitemap directive")
    index = xml.fromstring(fetch("sitemap_index.xml"))
    check(any(loc.text == BASE + "post-sitemap.xml" for loc in index.findall(".//{*}loc")), "post sitemap listed")
    posts = xml.fromstring(fetch("post-sitemap.xml"))
    check(urls <= {loc.text for loc in posts.findall(".//{*}loc")}, "20 articles in sitemap")
    items = json.loads(fetch("wp-json/wc/store/v1/products?per_page=50"))
    check(len({p["id"] for p in items}) == 24, "24 public products")
    check('id="dcm-license-list"' in fetch("nguon-tu-lieu/").decode(), "credits on public page")
    check(b"<form" in fetch("lien-he/"), "contact page form")
