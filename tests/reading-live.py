"""Đối chiếu mục lục công khai với 20 bài được giao. Chỉ gửi yêu cầu GET."""
import csv
import sys
from concurrent.futures import ThreadPoolExecutor
from html.parser import HTMLParser
from pathlib import Path
from urllib.parse import urljoin, urlsplit
from urllib.request import urlopen

BASE = "https://danhherlitt.id.vn/"
NEWS = BASE + "tin-tuc-cong-nghe/"
ROOT = Path(__file__).resolve().parents[1]


class Content(HTMLParser):
    def __init__(self):
        super().__init__()
        self.inside = False
        self.guides = self.groups = self.h1 = 0
        self.links = []
        self.main = False
        self.article_links = []
        self.canonical = ""
        self.noindex = self.consent = False

    def handle_starttag(self, tag, attrs):
        a = dict(attrs)
        if tag == "main":
            self.main = True
        if self.main and tag == "a" and a.get("href"):
            self.article_links.append(a["href"])
        if tag == "nav" and a.get("id") == "dcm-reading":
            self.guides += 1
            self.inside = True
        if self.inside and tag == "a":
            self.links.append(a.get("href", ""))
        if self.inside and tag == "h3":
            self.groups += 1
        if tag == "link" and a.get("rel") == "canonical":
            self.canonical = a.get("href", "")
        if tag == "meta" and a.get("name") in ("robots", "googlebot"):
            self.noindex |= "noindex" in a.get("content", "").lower()
        if tag == "script" and a.get("id") == "dcm16-consent":
            self.consent = True
        if tag == "h1":
            self.h1 += 1

    def handle_endtag(self, tag):
        if tag == "main":
            self.main = False
        if tag == "nav":
            self.inside = False


def read(url):
    if not url.startswith(BASE):
        raise ValueError("Unexpected host")
    page = Content()
    with urlopen(url, timeout=30) as res:
        if res.status != 200 or res.url != url:
            raise ValueError(urlsplit(url).path)
        page.feed(res.read().decode("utf-8"))
        page.noindex |= "noindex" in res.headers.get("X-Robots-Tag", "").lower()
    return page


def verify(url):
    p = read(url)
    if p.noindex or p.h1 != 1 or p.canonical != url or not p.consent or p.guides != 0:
        raise ValueError(urlsplit(url).path)
    return url, {urljoin(url, a) for a in p.article_links}


if __name__ == "__main__":
    with (ROOT / "kiem-tra-20-bai.csv").open(encoding="utf-8-sig", newline="") as source:
        expected = {r["URL"] for r in csv.DictReader(source)}
    with (ROOT / "nguon-noi-dung-20-bai.csv").open(encoding="utf-8-sig", newline="") as source:
        refs = {r["URL"]: {r["URL 1"], r["URL 2"]} - {""} for r in csv.DictReader(source)}
    if refs.keys() != expected or any(not links for links in refs.values()):
        raise ValueError("Source list differs from the article list")
    news = read(NEWS)
    if (news.guides, news.groups, len(news.links)) != (1, 4, 20) or set(news.links) != expected:
        raise ValueError("Unexpected reading guide")
    with ThreadPoolExecutor(3) as pool:
        checked = list(pool.map(verify, news.links))
    for url, links in checked:
        if not refs[url].issubset(links):
            raise ValueError("Missing citation or tracker link on " + urlsplit(url).path)
    print("OK published sources and order tracker across 20 posts")
    print("OK 4 groups,", len(checked), "unique live articles with H1, canonical, consent and no noindex")
    short = {BASE + urlsplit(u).path.rstrip("/").split("/")[-1] + "/" for u in expected} - expected
    indirect = [(src, link) for src, links in checked for link in short & links]
    print("Short internal links:", len(indirect), "distinct destinations:", len({b for a, b in indirect}))
    if "--direct" in sys.argv:
        if indirect or any(not (links & (expected - {url})) for url, links in checked):
            raise ValueError("Check links between articles")
        print("OK direct links between articles")
    for query in ["?dcm_page=2", "?dcm_topic=tu-van", "?dcm_q=RAM"]:
        if read(NEWS + query).guides:
            raise ValueError("Reading guide duplicated with " + query)
    print("OK pagination, topic and search do not repeat the reading guide")
