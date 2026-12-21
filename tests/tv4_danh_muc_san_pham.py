# SPDX-License-Identifier: GPL-2.0-or-later
"""TV4 · Danh mục, bộ lọc giá và so sánh điện thoại
Nhánh: tv4-san-pham-loc-so-sanh
Chạy: python -X utf8 tests/tv4_danh_muc_san_pham.py
Commit gợi ý: test(catalog): đối chiếu SKU, giá, ảnh và bộ lọc WooCommerce

Chỉ đọc Store API. Mở thêm trang So sánh để kiểm tra trực tiếp hai mẫu
DM-005 và DM-009. Bài thử tự động không điều khiển giao diện trình duyệt.
"""

import json
import unittest
from collections import Counter
from urllib.parse import urlencode, urlsplit
from urllib.request import urlopen

API = "https://danhherlitt.id.vn/wp-json/wc/store/v1/products"


def products(**filters):
    url = API + "?" + urlencode({"per_page": 50, **filters})
    with urlopen(url, timeout=35) as response:
        if response.status != 200 or response.url != url:
            raise ValueError("Không đọc được Store API.")
        rows = json.load(response)
        if not isinstance(rows, list) or int(response.headers.get("X-WP-TotalPages", "1")) > 1:
            raise ValueError("Cần kiểm tra dữ liệu trả về hoặc lấy thêm trang.")
        return rows


def price(item):
    return int(item["prices"]["price"])


class CatalogTests(unittest.TestCase):
    @classmethod
    def setUpClass(cls):
        cls.rows = products()
        cls.by_sku = {item["sku"]: item for item in cls.rows}

    def test_demo_inventory(self):
        """Đối chiếu 24 mã và sáu nhóm sản phẩm của bộ dữ liệu demo."""
        expected = {f"DM-{n:03d}" for n in range(1, 25)}
        self.assertEqual(len(self.rows), len(expected))
        self.assertEqual(set(self.by_sku), expected)
        self.assertEqual(len({p["id"] for p in self.rows}), 24)
        groups = Counter(c["slug"] for p in self.rows for c in p["categories"])
        for group in ("iphone", "samsung", "xiaomi", "oppo", "laptop", "phu-kien"):
            self.assertEqual(groups[group], 4, group)

    def test_price_and_image(self):
        """Giá hợp lệ theo VND, ảnh đại diện WebP có mô tả và lưu trên DCM."""
        for item in self.rows:
            with self.subTest(sku=item["sku"]):
                prices = item["prices"]
                self.assertEqual(prices["currency_code"], "VND")
                self.assertEqual(prices["currency_minor_unit"], 0)
                self.assertGreater(price(item), 0)
                self.assertLessEqual(price(item), int(prices["regular_price"]))
                if item["on_sale"]:
                    self.assertEqual(price(item), int(prices["sale_price"]))
                    self.assertLess(price(item), int(prices["regular_price"]))
                self.assertGreater(len(item["images"]), 0)
                image = item["images"][0]
                src = urlsplit(image["src"])
                self.assertEqual((src.scheme, src.hostname), ("https", "danhherlitt.id.vn"))
                self.assertTrue(src.path.lower().endswith(".webp"))
                self.assertTrue(image["alt"].strip())

    def test_budget_filter(self):
        """Kết quả lọc đến 5 triệu đồng phải khớp với danh mục và tăng dần theo giá."""
        budget = 5_000_000
        expected = {p["sku"] for p in self.rows if price(p) <= budget}
        filtered = products(max_price=budget, orderby="price", order="asc")
        self.assertCountEqual([p["sku"] for p in filtered], expected)
        self.assertEqual([price(p) for p in filtered],
                         sorted(price(self.by_sku[sku]) for sku in expected))
        self.assertTrue({"DM-005", "DM-009"} <= expected)
        a, b = (self.by_sku[sku] for sku in ("DM-005", "DM-009"))
        print(f'{a["name"]} và {b["name"]} chênh {abs(price(a) - price(b)):,} VND.')

    def test_distinct_images(self):
        """Mỗi SKU có đường dẫn ảnh đại diện riêng, bỏ qua tham số URL."""
        paths = [urlsplit(p["images"][0]["src"]).path for p in self.rows]
        self.assertEqual(len(set(paths)), len(self.rows), "Nhiều SKU dùng chung một ảnh")


if __name__ == "__main__":
    unittest.main(verbosity=2)
