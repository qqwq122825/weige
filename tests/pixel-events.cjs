const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const path = require('node:path');

const source = fs.readFileSync(path.join(__dirname, '..', 'public', 'assets', 'landing.js'), 'utf8');

function field(value = '', checked = false) {
  return { value, checked, focus() {}, addEventListener() {} };
}

async function runScenario({ submitOk = true, preview = false, kakao = 'synthetic_kakao.01' } = {}) {
  const fields = {
    Name: field('테스트'),
    Age: field('37'),
    Phone2: field('01012345678'),
    KakaoID: field(kakao),
    consent: field('', true),
    sensitive_consent: field('', false),
    company_website: field('')
  };
  const error = { hidden: true, textContent: '' };
  const success = { hidden: true };
  const healthConsent = { hidden: true };
  const submitButton = { disabled: false, textContent: '제출' };
  const resetButton = { addEventListener() {} };
  let submitHandler;
  const form = {
    elements: { namedItem: name => fields[name] },
    querySelectorAll: selector => selector === '[name="症状"]' ? [] : [],
    querySelector(selector) {
      return ({ '.form-error': error, '.form-success': success, '[data-health-consent]': healthConsent, '.submit-button': submitButton, '.reset-form': resetButton })[selector];
    },
    addEventListener(type, handler) { if (type === 'submit') submitHandler = handler; },
    reset() {}
  };
  const insertedScripts = [];
  const scriptAnchor = { parentNode: { insertBefore(node) { insertedScripts.push(node.src); } } };
  const dialog = { showModal() {}, close() {}, addEventListener() {} };
  const closeButton = { addEventListener() {} };
  const document = {
    body: { dataset: { pixelId: '123456789012345', preview: preview ? '1' : '0', demo: '0' } },
    createElement: () => ({}),
    getElementsByTagName: () => [scriptAnchor],
    querySelectorAll: selector => selector === '.consult-form' ? [form] : [],
    querySelector: selector => selector === '#privacy-dialog' ? dialog : closeButton
  };
  let id = 0;
  const fetchCalls = [];
  const submittedPayloads = [];
  const context = {
    document,
    crypto: { randomUUID: () => `event-${++id}` },
    location: { search: '', replace() {} },
    URLSearchParams,
    fetch: async (url, options) => {
      fetchCalls.push(url);
      if (options?.body) submittedPayloads.push(JSON.parse(options.body));
      if (url.includes('form_token')) return { ok: true, status: 200, json: async () => ({ token: 'token' }) };
      return { ok: submitOk, status: submitOk ? 200 : 500, json: async () => submitOk ? ({ ok: true }) : ({ message: 'failed' }) };
    }
  };
  context.window = context;
  vm.runInNewContext(source, context, { filename: 'landing.js' });
  const queueBeforeSubmit = context.fbq ? JSON.parse(JSON.stringify(Array.from(context.fbq.queue, args => Array.from(args)))) : [];
  if (!preview) await submitHandler({ preventDefault() {} });
  const queueAfterSubmit = context.fbq ? JSON.parse(JSON.stringify(Array.from(context.fbq.queue, args => Array.from(args)))) : [];
  return { queueBeforeSubmit, queueAfterSubmit, insertedScripts, fetchCalls, submittedPayloads, success, error };
}

(async () => {
  const passed = await runScenario({ submitOk: true });
  assert.deepEqual(passed.insertedScripts, ['https://connect.facebook.net/en_US/fbevents.js']);
  assert.deepEqual(passed.queueBeforeSubmit.slice(0, 2), [
    ['init', '123456789012345'],
    ['track', 'PageView']
  ]);
  assert.deepEqual(passed.queueAfterSubmit[2], ['track', 'Lead', {}, { eventID: 'event-1' }]);
  assert.equal(passed.success.hidden, false);
  assert.equal(passed.submittedPayloads[0].KakaoID, 'synthetic_kakao.01');
  const optional = await runScenario({ kakao: '' });
  assert.equal(optional.success.hidden, false);
  assert.equal(optional.submittedPayloads[0].KakaoID, '');
  const tooLong = await runScenario({ kakao: 'x'.repeat(51) });
  assert.equal(tooLong.submittedPayloads.length, 0);
  assert.equal(tooLong.error.hidden, false);

  const failed = await runScenario({ submitOk: false });
  assert.equal(failed.queueAfterSubmit.some(args => args[1] === 'Lead'), false);
  assert.equal(failed.error.hidden, false);

  const preview = await runScenario({ preview: true });
  assert.deepEqual(preview.queueBeforeSubmit, []);
  assert.deepEqual(preview.insertedScripts, []);

  console.log('PASS PageView fires once after Pixel init');
  console.log('PASS Lead fires only after successful form response with eventID');
  console.log('PASS failed submissions and preview mode do not fire Lead');
  console.log('PASS Kakao field included in form payload; empty optional succeeds; oversized input blocked');
})().catch(error => {
  console.error(error);
  process.exitCode = 1;
});
