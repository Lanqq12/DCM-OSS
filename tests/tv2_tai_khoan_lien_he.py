# SPDX-License-Identifier: GPL-2.0-or-later
"""TV2 · Tài khoản và liên hệ
Nhánh: tv2-tai-khoan-lien-he
Chạy: python -X utf8 tests/tv2_tai_khoan_lien_he.py
Commit gợi ý: test(account): kiểm tra biểu mẫu tài khoản và kênh liên hệ

Chạy như khách chưa đăng nhập. Không nhập mật khẩu hoặc gửi biểu mẫu.
Kiểm tra thêm bằng bàn phím xem phím Tab có đi qua các trường theo thứ tự.
"""

import unittest
from html.parser import HTMLParser
from urllib.parse import urljoin, urlsplit
from urllib.request import urlopen

BASE = "https://danhherlitt.id.vn/"


class Page(HTMLParser):
    def __init__(self):
        super().__init__()
        self.forms = []
        self.links = set()
        self.form = None

    def handle_starttag(self, tag, attrs):
        a = dict(attrs)
        if tag == "form":
            self.form = (a, {})
            self.forms.append(self.form)
        elif tag in ("input", "textarea", "button") and self.form and a.get("name"):
            self.form[1][a["name"]] = a
        elif tag == "a" and a.get("href"):
            self.links.add(urljoin(self.url, a["href"]))

    def handle_endtag(self, tag):
        if tag == "form":
            self.form = None


def read(path):
    page = Page()
    page.url = BASE + path
    with urlopen(page.url, timeout=35) as res:
        if res.status != 200 or res.url != page.url:
            raise ValueError("Không mở được trang " + path)
        page.feed(res.read().decode("utf-8"))
    page.close()
    return page


class AccountTests(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        cls.account = read("tai-khoan/")
        cls.contact = read("lien-he-danh-mobile/")

    def form_fields(self, page, name, action, nonce):
        matches = [(a, fields) for a, fields in page.forms
                   if name in a.get("class", "").split()]
        self.assertEqual(len(matches), 1, name)
        attrs, fields = matches[0]
        self.assertEqual(attrs.get("method", "").lower(), "post")
        self.assertEqual(urljoin(page.url, attrs.get("action", "")), action)
        # Kiểm tra sự hiện diện, không ghi giá trị nonce vào nhật ký.
        self.assertEqual(fields[nonce].get("type"), "hidden")
        self.assertTrue(fields[nonce].get("value"))
        return fields

    def test_login(self):
        """Đăng nhập có trường bắt buộc, mật khẩu ẩn và đường dẫn quên mật khẩu."""
        fields = self.form_fields(self.account, "woocommerce-form-login",
                                  self.account.url, "woocommerce-login-nonce")
        self.assertTrue(all("required" in fields[n] for n in ("username", "password")))
        self.assertEqual(fields["password"].get("type"), "password")
        self.assertEqual(fields["login"].get("type"), "submit")
        self.assertIn(self.account.url + "lost-password/", self.account.links)

    def test_registration(self):
        """Tạo tài khoản yêu cầu email."""
        fields = self.form_fields(self.account, "woocommerce-form-register",
                                  self.account.url, "woocommerce-register-nonce")
        self.assertEqual(fields["email"].get("type"), "email")
        self.assertTrue("required" in fields["email"])
        self.assertEqual(fields["register"].get("type"), "submit")

    def test_contact(self):
        """Liên hệ yêu cầu tên và nội dung, có đường dẫn Zalo và Facebook."""
        fields = self.form_fields(self.contact, "dcm-contact",
                                  BASE + "wp-admin/admin-post.php", "dcm_nonce")
        for field in ("dcm_name", "dcm_message"):
            self.assertTrue("required" in fields[field], field)
        targets = {urlsplit(link).hostname for link in self.contact.links
                   if link.startswith("https://") and urlsplit(link).path.strip("/")}
        self.assertIn("zalo.me", targets)
        self.assertTrue(targets & {"facebook.com", "www.facebook.com"})

    def test_contact_shortcuts(self):
        """Nút liên hệ ở trang chủ dẫn tới cùng đích trên trang Liên hệ."""
        def channels(page):
            return {link.rstrip("/") for link in page.links
                    if urlsplit(link).scheme == "https"
                    and urlsplit(link).hostname in {"zalo.me", "facebook.com", "www.facebook.com"}
                    and urlsplit(link).path.strip("/")}
        expected = channels(self.contact)
        actual = channels(read(""))
        self.assertGreaterEqual(len(expected), 2)
        self.assertEqual(actual, expected)


if __name__ == "__main__":
    unittest.main(verbosity=2)
