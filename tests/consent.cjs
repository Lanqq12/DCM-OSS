// Run only the local plugin's consent logic. No actual network, cookies or browser.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const php = fs.readFileSync(path.join(__dirname, '../mu-plugins/dcm-analytics.php'), 'utf8');
const script = php.split('<script id="dcm16-consent">')[1].split('</script>')[0];
const id = script.match(/id = '(G-[A-Z0-9]+)'/)[1];
const key = 'dcm.analytics.v1';

function visit({choice, settings = false, existing = false, blocked = false} = {}) {
  const loads = [], removed = [], events = {};
  const buttons = ['no', 'yes'].map(choice => ({
    dataset: {choice}, setAttribute() {}, addEventListener(type, fn) { this[type] = fn; }
  }));
  const box = {querySelectorAll: () => buttons, querySelector: () => ({})};
  const document = {
    referrer: 'https://example.org/user/sample?private=yes',
    getElementById: () => box, querySelector: () => existing, createElement: () => ({}),
    head: {appendChild: tag => loads.push(tag.src)},
    get cookie() { return '_ga=a; _ga_' + id.slice(2) + '=b; cart=keep'; },
    set cookie(value) { removed.push(value.split('=')[0]); }
  };
  const window = {addEventListener(type, fn) { events[type] = fn; }};
  const localStorage = {
    getItem(k) { if (blocked) throw Error('blocked'); assert.equal(k, key); return choice; },
    setItem(k, v) { if (blocked) throw Error('blocked'); assert.equal(k, key); choice = v; }
  };
  const location = new URL('https://example.invalid/item/?query=omit#omit');
  vm.runInNewContext(script.replace(/<\?php .*?\?>/, String(settings)),
    {window, document, localStorage, location, URL}, {timeout: 1000});
  return {loads, removed, window, box, buttons, events, localStorage};
}

const guest = visit();
assert.equal(guest.box.hidden, false);
assert.equal(guest.loads.length, 0);
guest.buttons[0].click();
assert.equal(guest.loads.length, 0);
assert.deepEqual(guest.removed, ['_ga', '_ga_' + id.slice(2)]);
assert.equal(guest.localStorage.getItem(key), 'no');
assert.equal(visit({choice: 'no'}).loads.length, 0);
assert.equal(visit({blocked: true}).loads.length, 0);
assert.equal(visit({choice: 'yes', settings: true}).loads.length, 0);
assert.equal(visit({choice: 'yes', existing: true}).loads.length, 0);
const allowed = visit();
allowed.buttons[1].click();
allowed.events.pageshow({persisted: true});
allowed.events.storage({key});
assert.deepEqual(allowed.loads, ['https://www.googletagmanager.com/gtag/js?id=' + id]);
const config = allowed.window.dataLayer.filter(entry => entry[0] === 'config');
assert.equal(config.length, 1);
assert.equal(config[0][2].page_location, 'https://example.invalid/item/');
assert.equal(config[0][2].page_referrer, 'https://example.org/');
assert.equal(config[0][2].allow_google_signals, false);
allowed.localStorage.setItem(key, 'no');
allowed.events.storage({key});
assert.equal(allowed.window['ga-disable-' + id], true);
assert.equal(allowed.loads.length, 1);
console.log('OK opt-in, refusal, cookie scope, storage restrictions, one tag, URL privacy and revocation');
