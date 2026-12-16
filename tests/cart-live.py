"""Test an isolated guest cart only. No checkout submission or external messages."""
from http.cookiejar import CookieJar
import json
import sys
from urllib.request import Request, build_opener, HTTPCookieProcessor, HTTPRedirectHandler

BASE = 'https://danhherlitt.id.vn/'
ROOT = BASE + 'wp-json/wc/store/v1/'

class SameOrigin(HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        if not newurl.startswith(BASE) or req.get_method() != 'GET':
            raise ValueError('Unexpected redirect')
        return super().redirect_request(req, fp, code, msg, headers, newurl)

def check(ok, name):
    if not ok:
        raise RuntimeError(name)
    print('OK', name, flush=True)

def run():
    client = build_opener(SameOrigin, HTTPCookieProcessor(CookieJar()))
    nonce = ''
    def call(route, data=None):
        nonlocal nonce
        headers = {'Accept': 'application/json'}
        if data is not None:
            if not nonce or route not in ('cart/add-item','cart/update-item','cart/apply-coupon','cart/remove-item'):
                raise RuntimeError('Unexpected operation')
            headers.update({'Content-Type':'application/json','Nonce':nonce})
        request = Request(ROOT+route, data=json.dumps(data).encode() if data is not None else None, headers=headers)
        with client.open(request,timeout=25) as res:
            nonce = res.headers.get('Nonce',nonce)
            return json.load(res)
    product = next(p for p in call('products?per_page=50') if p['sku']=='DM-024' and p['is_in_stock'] and p['is_purchasable'])
    check(call('cart')['items_count']==0, 'new empty guest cart')
    try:
        cart = call('cart/add-item',{'id':product['id'],'quantity':1})
        item, = cart['items']
        check(item['id']==product['id'] and item['quantity']==1, 'add DM-024')
        cart = call('cart/update-item',{'key':item['key'],'quantity':2})
        check(cart['items_count']==2, 'change quantity to two')
        cart = call('cart/apply-coupon',{'code':'DCM5'})
        totals = cart['totals']
        price = int(item['prices']['price'])
        discount = int(totals['total_discount'])
        check(totals['currency_code']=='VND' and int(totals['total_items'])==2*price and discount*100==2*price*5,'DCM5 reduces subtotal by 5%')
        print('VND',2*price,discount,2*price-discount)
        check(set(cart['payment_methods'])=={'cod','cheque'}, 'COD and simulated voucher')
        with client.open(BASE+'thanh-toan/',timeout=25) as page:
            html=page.read().decode()
            check(page.url==BASE+'thanh-toan/' and 'dcm16-consent' not in html and 'googletagmanager.com/gtag' not in html,'guest checkout, no direct GA4')
    finally:
        for it in call('cart')['items']:
            if it['id']==product['id']:
                call('cart/remove-item',{'key':it['key']})
        check(call('cart')['items_count']==0,'empty after cleanup')

if __name__=='__main__':
    if sys.argv[1:]!=['--guest-cart']:
        raise SystemExit('Use --guest-cart to create and clear an isolated guest cart.')
    run()
