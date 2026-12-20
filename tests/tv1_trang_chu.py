# SPDX-License-Identifier: GPL-2.0-or-later
"""TV1 · Giao diện và trang chủ
Nhánh: tv1-giao-dien-trang-chu
Chạy: python -X utf8 tests/tv1_trang_chu.py
Commit gợi ý: test(home): đối chiếu các nút mua và lưu trên từng thẻ sản phẩm

Chỉ đọc HTML. Mở thêm trang chủ ở 390 và 1440 px để kiểm tra số cột
và xem nút liên hệ có che giá không. HTML không phản ánh kích thước thật.
"""

import unittest
from html.parser import HTMLParser
from urllib.parse import parse_qs, urljoin, urlsplit
from urllib.request import urlopen

HOME = "https://danhherlitt.id.vn/"


class HomePage(HTMLParser):
    def __init__(self):
        super().__init__()
        self.tags = []
        self.search_fields = {}
        self.in_search = False

    def handle_starttag(self, tag, attrs):
        a = dict(attrs)
        self.tags.append((tag, a))
        if tag == "form":
            self.in_search = "dcm-store-search" in a.get("class", "").split()
        if self.in_search and tag == "input":
            self.search_fields[a.get("name")] = a

    def handle_endtag(self, tag):
        if tag == "form":
            self.in_search = False

    def by_class(self, name):
        return [a for _, a in self.tags if name in a.get("class", "").split()]


class HomepageTests(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        cls.page = HomePage()
        with urlopen(HOME, timeout=35) as res:
            if res.url != HOME or res.status != 200:
                raise ValueError("Trang chủ không trả đúng địa chỉ HTTPS.")
            cls.page.feed(res.read().decode("utf-8"))
        cls.page.close()

    def test_viewport_and_banner(self):
        """Trang chủ có cấu hình màn hình di động và banner chính."""
        viewport = [a.get("content", "") for tag, a in self.page.tags
                    if tag == "meta" and a.get("name") == "viewport"]
        self.assertEqual(len(viewport), 1)
        self.assertIn("width=device-width", viewport[0].replace(" ", ""))
        self.assertTrue(self.page.by_class("dcm-festival-cover"))

    def test_search(self):
        """Ô tìm kiếm gửi từ khóa vào danh mục sản phẩm."""
        form, = self.page.by_class("dcm-store-search")
        self.assertEqual(form.get("method", "get").lower(), "get")
        self.assertEqual(urljoin(HOME, form.get("action", "")), HOME)
        self.assertEqual(self.page.search_fields["s"]["type"], "search")
        self.assertEqual(self.page.search_fields["post_type"]["value"], "product")

    def test_product_actions(self):
        """Sáu thẻ có mã trùng khớp giữa Thêm vào giỏ, Mua ngay và Yêu thích."""
        cart = self.page.by_class("add_to_cart_button")
        ids = [a["data-product_id"] for a in cart]
        self.assertEqual(len(ids), 6)
        self.assertEqual(len(set(ids)), 6)
        self.assertEqual(len(self.page.by_class("woocommerce-loop-product__title")), 6)
        saved = [a["data-dcm-save"] for a in self.page.by_class("dcm-save")]
        self.assertEqual(saved, ids)
        buy = self.page.by_class("dcm-buy-now")
        self.assertEqual(len(buy), len(cart))
        # Chỉ phân tích liên kết, không mở URL thêm hàng vào giỏ.
        for product_id, add, quick in zip(ids, cart, buy):
            with self.subTest(product_id=product_id):
                self.assertTrue(product_id.isdecimal())
                for link in (add, quick):
                    target = urlsplit(urljoin(HOME, link["href"]))
                    self.assertEqual((target.scheme, target.netloc), ("https", urlsplit(HOME).netloc))
                    query = parse_qs(target.query)
                    self.assertEqual(query.get("add-to-cart"), [product_id])
                    if link is quick:
                        self.assertEqual(query.get("dcm_buy_now"), ["1"])

    def test_navigation(self):
        """Từ trang chủ có thể tới tài khoản, tin, tra cứu và nguồn tư liệu."""
        links = {urljoin(HOME, a["href"]) for tag, a in self.page.tags
                 if tag == "a" and a.get("href")}
        for slug in ("tai-khoan/", "tin-tuc-cong-nghe/", "theo-doi-don-hang/", "nguon-tu-lieu/"):
            with self.subTest(slug=slug):
                self.assertIn(urljoin(HOME, slug), links)


if __name__ == "__main__":
    unittest.main(verbosity=2)
