# SPDX-License-Identifier: GPL-2.0-or-later
"""TV3 · WooCommerce, thanh toán và tra cứu đơn
Nhánh: tv3-woocommerce-don-hang-email
Chạy: python -X utf8 tests/tv3_gio_hang_tra_cuu.py
Commit gợi ý: test(orders): kiểm tra giỏ khách, thanh toán demo và tra cứu đơn

Chỉ gửi GET, không tạo đơn hay gửi email. Thử thêm bằng tay trên trang
Tra cứu đơn hàng: để trống email và kiểm tra thông báo bắt buộc của trình duyệt.
"""

import json
import unittest
from html.parser import HTMLParser
from urllib.parse import urljoin
from urllib.request import urlopen

BASE = "https://danhherlitt.id.vn/"
TRACK = BASE + "theo-doi-don-hang/"


def read(url):
    with urlopen(url, timeout=35) as response:
        if response.status != 200 or response.url != url:
            raise ValueError("Trang DCM trả về địa chỉ hoặc trạng thái không đúng.")
        return response.read().decode("utf-8")


class Tracker(HTMLParser):
    def __init__(self):
        super().__init__()
        self.forms = []
        self.form = None

    def handle_starttag(self, tag, attrs):
        a = dict(attrs)
        if tag == "form":
            self.form = {"attrs": a, "inputs": {}, "submit": False}
            self.forms.append(self.form)
        elif self.form and tag == "input" and a.get("name"):
            self.form["inputs"][a["name"]] = a
        elif self.form and tag == "button" and a.get("type", "submit") == "submit":
            self.form["submit"] = True

    def handle_endtag(self, tag):
        if tag == "form":
            self.form = None


class OrderTests(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        cls.empty_cart = json.loads(read(BASE + "wp-json/wc/store/v1/cart"))

    def test_anonymous_cart(self):
        """Giỏ khách mới không có hàng, mã ưu đãi hay số tiền phải trả."""
        # Không dùng cookie hoặc tài khoản cá nhân. Không in dữ liệu địa chỉ.
        cart = self.empty_cart
        self.assertEqual(cart["items_count"], 0)
        self.assertEqual(len(cart["items"]), 0)
        self.assertEqual(len(cart["coupons"]), 0)
        self.assertEqual(cart["totals"]["currency_code"], "VND")
        self.assertEqual(int(cart["totals"]["total_price"]), 0)
        self.assertEqual(set(cart["payment_methods"]), {"cod", "cheque"})

    def test_order_form(self):
        """Form tra cứu gửi mã đơn và email qua POST về cùng trang."""
        page = Tracker()
        page.feed(read(TRACK))
        page.close()
        matches = [f for f in page.forms if "dcm_order" in f["inputs"]]
        self.assertEqual(len(matches), 1)
        form = matches[0]
        attrs, fields = form["attrs"], form["inputs"]
        self.assertEqual(attrs.get("method", "").lower(), "post")
        self.assertEqual(urljoin(TRACK, attrs.get("action", "")), TRACK)
        self.assertTrue(form["submit"])
        for key in ("dcm_order", "dcm_order_email"):
            self.assertTrue("required" in fields[key], key)
            self.assertFalse(fields[key].get("value"), "Không điền sẵn dữ liệu khách")
        self.assertEqual(fields["dcm_order"].get("inputmode"), "numeric")
        self.assertEqual(fields["dcm_order_email"].get("type"), "email")
        self.assertEqual(fields["dcm_lookup_nonce"].get("type"), "hidden")
        self.assertTrue(fields["dcm_lookup_nonce"].get("value"))

    def test_empty_cart_totals(self):
        """Giỏ khách trống không tự cộng phí, thuế hoặc trừ tiền khuyến mãi."""
        totals = self.empty_cart["totals"]
        self.assertEqual(totals["currency_minor_unit"], 0)
        for field in ("total_items", "total_discount", "total_fees", "total_tax"):
            with self.subTest(field=field):
                self.assertEqual(int(totals[field]), 0)


if __name__ == "__main__":
    unittest.main(verbosity=2)
