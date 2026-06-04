<?php
require_once __DIR__ . '/includes/functions.php';
$page = 'donate-cash';
$pageTitle = 'Donate Cash';
require __DIR__ . '/includes/header.php';
?>
<section class="pt-28 pb-10 bg-gradient-to-br from-sky-600 to-sky-800 text-white">
  <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center">
    <h1 class="up d1 text-3xl sm:text-4xl font-extrabold">Make a cash donation</h1>
    <p class="up d2 mt-3 text-sky-100">Fuel our pickups and reach more children. Give via M-Pesa or PayPal — fast and secure.</p>
  </div>
</section>

<section class="py-12 bg-slate-50">
  <div class="max-w-2xl mx-auto px-4 sm:px-6" x-data="{tab:'mpesa', amount:'1', waiting:false, checkoutId:null}">
    <!-- Amount -->
    <div class="reveal-zoom bg-white rounded-3xl shadow-sm border border-slate-100 p-6 sm:p-8">
      <label class="block text-sm font-semibold text-slate-700 mb-2">Enter amount you want to donate <span class="text-rose-500">*</span></label>
      <div class="relative">
        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm font-medium">KES</span>
        <input type="number" min="10" x-model="amount" placeholder="e.g. 500" class="w-full rounded-xl border-slate-300 border pl-14 pr-4 py-3 text-lg focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none">
      </div>
      <!-- <div class="mt-3 flex flex-wrap gap-2">
        <span class="text-xs text-slate-400 self-center">Suggestions:</span>
        <template x-for="amt in [200,500,1000,2000]" :key="amt">
          <button type="button" @click="amount=amt"
            :class="amount==amt ? 'bg-brand-600 text-white border-brand-600' : 'bg-white text-slate-600 border-slate-200 hover:border-brand-400'"
            class="border rounded-lg px-3 py-1.5 text-sm font-semibold transition" x-text="amt"></button>
        </template>
      </div> -->

      <!-- Tabs -->
      <div class="mt-7 grid grid-cols-3 bg-slate-100 rounded-xl p-1 text-sm font-semibold">
        <button @click="tab='mpesa'"  :class="tab==='mpesa'  ? 'bg-white shadow text-sky-700' : 'text-slate-500'" class="py-2.5 rounded-lg transition flex items-center justify-center gap-1.5"><i data-lucide="smartphone" class="w-4 h-4"></i> M-Pesa</button>
        <button @click="tab='paypal'" :class="tab==='paypal' ? 'bg-white shadow text-sky-700' : 'text-slate-500'" class="py-2.5 rounded-lg transition flex items-center justify-center gap-1.5"><i data-lucide="globe" class="w-4 h-4"></i> PayPal</button>
        <button @click="tab='manual'" :class="tab==='manual' ? 'bg-white shadow text-sky-700' : 'text-slate-500'" class="py-2.5 rounded-lg transition flex items-center justify-center gap-1.5"><i data-lucide="building-2" class="w-4 h-4"></i> Paybill</button>
      </div>

      <!-- M-PESA -->
      <div x-show="tab==='mpesa'" class="mt-6 space-y-4">
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Your name</label>
          <input id="mp_name" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-sky-500 outline-none" placeholder="Full name">
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">M-Pesa phone number</label>
          <input id="mp_phone" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-sky-500 outline-none" placeholder="0712 345 678">
        </div>
        <button id="mp_btn" type="button" class="w-full bg-gradient-to-r from-sky-600 to-sky-700 hover:from-sky-700 hover:to-sky-800 text-white font-semibold py-4 rounded-2xl shadow-lg shadow-sky-900/20 transition flex items-center justify-center gap-2">
          <i data-lucide="smartphone" class="w-5 h-5"></i> <span x-text="amount ? ('Pay KES ' + amount + ' via M-Pesa') : 'Pay via M-Pesa'"></span>
        </button>
        <div id="mp_waiting" x-show="waiting" x-cloak class="mt-4 bg-sky-50 border border-sky-200 rounded-xl p-4 text-center">
          <div class="flex items-center justify-center gap-3">
            <svg class="animate-spin h-5 w-5 text-sky-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span class="text-sky-700 font-medium">Waiting for payment confirmation...</span>
          </div>
          <p class="text-xs text-sky-600 mt-2">Check your phone and enter your M-Pesa PIN to complete the payment.</p>
        </div>
        <p id="mp_msg" class="text-sm text-center"></p>
        <p class="text-xs text-slate-400 text-center">You'll receive an STK push prompt on your phone. Enter your M-Pesa PIN to complete.</p>
      </div>

      <!-- PAYPAL -->
      <div x-show="tab==='paypal'" x-cloak class="mt-6 space-y-4">
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Your name</label>
          <input id="pp_name" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-brand-500 outline-none" placeholder="Full name">
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
          <input id="pp_email" type="email" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-brand-500 outline-none" placeholder="you@example.com">
        </div>
        <p class="text-xs text-slate-500">Amount charged in <?= e(PAYPAL_CURRENCY) ?> (approx. converted from KES).</p>
        <div id="paypal-buttons"></div>
        <p id="pp_msg" class="text-sm text-center"></p>
      </div>

      <!-- MANUAL / PAYBILL -->
      <div x-show="tab==='manual'" x-cloak class="mt-6">
        <div class="bg-brand-50 border border-brand-200 rounded-2xl p-5 space-y-3">
          <p class="font-semibold text-slate-800">Pay manually via M-Pesa Paybill</p>
          <ol class="text-sm text-slate-700 space-y-1.5 list-decimal list-inside">
            <li>Go to <strong>M-Pesa &rarr; Lipa na M-Pesa &rarr; Pay Bill</strong></li>
            <li>Business Number: <strong class="text-brand-700"><?= e(MPESA_PAYBILL) ?></strong></li>
            <li>Account Number: <strong class="text-brand-700"><?= e(MPESA_ACCOUNT) ?></strong></li>
            <li>Enter amount and your M-Pesa PIN</li>
          </ol>
        </div>
        <a href="<?= whatsapp_link(ORG_WHATSAPP, 'Hi, I have donated via Paybill. Here is my M-Pesa code:') ?>" target="_blank" class="mt-4 w-full inline-flex items-center justify-center gap-2 bg-[#25D366] hover:brightness-95 text-white font-semibold py-4 rounded-2xl transition">
          <i data-lucide="message-circle" class="w-5 h-5"></i> Send us your M-Pesa code on WhatsApp
        </a>
      </div>
    </div>

    <p class="text-center text-xs text-slate-400 mt-5 flex items-center justify-center gap-1.5"><i data-lucide="lock" class="w-3.5 h-3.5"></i> Donations are processed securely.</p>
  </div>
</section>

<script src="https://www.paypal.com/sdk/js?client-id=<?= rawurlencode(PAYPAL_CLIENT_ID) ?>&currency=<?= rawurlencode(PAYPAL_CURRENCY) ?>"></script>
<script>
const BASE = "<?= BASE_URL ?>";

// ----- M-PESA STK -----
document.getElementById('mp_btn').addEventListener('click', async function () {
  const btn = this, msg = document.getElementById('mp_msg');
  const name = document.getElementById('mp_name').value.trim();
  const phone = document.getElementById('mp_phone').value.trim();
  const amount = document.querySelector('[x-model="amount"]')?.value || document.querySelector('input[type=number]').value;
  msg.textContent = '';
  if (!amount || parseFloat(amount) < 10) { msg.className='text-sm text-center text-rose-600'; msg.textContent='Please enter an amount (min KES 10).'; return; }
  if (!name || !phone) { msg.className='text-sm text-center text-rose-600'; msg.textContent='Please enter your name and phone.'; return; }
  btn.disabled = true; const original = btn.innerHTML; btn.innerHTML = 'Sending prompt...';
  try {
    const res = await fetch(BASE + '/api/mpesa-stk.php', {
      method:'POST', headers:{'Content-Type':'application/json'},
      body: JSON.stringify({ name, phone, amount })
    });
    const data = await res.json();
    if (data.success) {
      msg.className='text-sm text-center text-sky-700 font-medium'; msg.textContent = data.message;
      // Show waiting animation and start polling
      const alpineData = document.querySelector('[x-data]').__x.$data;
      alpineData.waiting = true;
      alpineData.checkoutId = data.checkoutRequestID;
      startPolling(data.checkoutRequestID);
    }
    else { msg.className='text-sm text-center text-rose-600'; msg.textContent = data.message || 'Could not start payment.'; }
  } catch (err) {
    // On network error, still show waiting animation as callback may still work
    const alpineData = document.querySelector('[x-data]').__x.$data;
    alpineData.waiting = true;
    msg.className='text-sm text-center text-amber-600'; msg.textContent = 'Network error checking status, but payment may still complete. Please check your phone.';
  } finally { btn.disabled = false; btn.innerHTML = original; lucide.createIcons(); }
});

// Poll for payment status
function startPolling(checkoutId) {
  const alpineData = document.querySelector('[x-data]').__x.$data;
  const msg = document.getElementById('mp_msg');
  let pollCount = 0;
  const maxPolls = 30; // Poll for up to 2.5 minutes (5 seconds * 30)
  
  const pollInterval = setInterval(async () => {
    pollCount++;
    if (pollCount > maxPolls) {
      clearInterval(pollInterval);
      alpineData.waiting = false;
      msg.className = 'text-sm text-center text-amber-600';
      msg.textContent = 'Payment confirmation timed out. Please check your M-Pesa messages or contact us.';
      return;
    }
    
    try {
      const res = await fetch(BASE + '/api/check-mpesa-status.php?checkoutId=' + encodeURIComponent(checkoutId));
      const data = await res.json();
      
      if (data.status === 'completed') {
        clearInterval(pollInterval);
        alpineData.waiting = false;
        msg.className = 'text-sm text-center text-emerald-600 font-semibold';
        msg.textContent = 'Payment successful! Thank you for your donation.';
        // Optionally redirect or show success
      } else if (data.status === 'failed') {
        clearInterval(pollInterval);
        alpineData.waiting = false;
        msg.className = 'text-sm text-center text-rose-600';
        msg.textContent = 'Payment failed. Please try again or use the Paybill option.';
      }
      // If still pending, continue polling
    } catch (err) {
      // Silently continue polling on network errors
    }
  }, 5000); // Poll every 5 seconds
}

// ----- PAYPAL -----
if (window.paypal) {
  const ppMsg = document.getElementById('pp_msg');
  paypal.Buttons({
    style:{ shape:'pill', color:'gold', layout:'vertical', label:'donate' },
    onClick: (data, actions) => {
      const kes = parseFloat(document.querySelector('input[type=number]').value) || 0;
      if (kes < 10) {
        ppMsg.className='text-sm text-center text-rose-600';
        ppMsg.textContent='Please enter an amount (min KES 10) before paying.';
        return actions.reject();
      }
      ppMsg.textContent='';
      return actions.resolve();
    },
    createOrder: (data, actions) => {
      const kes = parseFloat(document.querySelector('input[type=number]').value) || 0;
      const usd = Math.max(1, (kes / 130)).toFixed(2); // rough KES->USD
      return actions.order.create({ purchase_units: [{ amount: { value: usd }, description: 'Timsy Touch donation' }] });
    },
    onApprove: async (data, actions) => {
      const details = await actions.order.capture();
      await fetch(BASE + '/api/paypal-record.php', {
        method:'POST', headers:{'Content-Type':'application/json'},
        body: JSON.stringify({
          name: document.getElementById('pp_name').value.trim() || details.payer?.name?.given_name || 'PayPal donor',
          email: document.getElementById('pp_email').value.trim() || details.payer?.email_address || '',
          amount: details.purchase_units[0].amount.value,
          reference: details.id
        })
      });
      ppMsg.className='text-sm text-center text-brand-700 font-medium';
      ppMsg.textContent = 'Thank you, ' + (details.payer?.name?.given_name || '') + '! Your donation was received.';
    },
    onError: () => { ppMsg.className='text-sm text-center text-rose-600'; ppMsg.textContent='PayPal error. Please try again or use M-Pesa.'; }
  }).render('#paypal-buttons');
} else {
  document.getElementById('paypal-buttons').innerHTML = '<p class="text-sm text-rose-600 text-center">PayPal unavailable. Configure PAYPAL_CLIENT_ID in config.</p>';
}
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
