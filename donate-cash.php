<?php
require_once __DIR__ . '/includes/functions.php';
$page = 'donate-cash';
$pageTitle = 'Donate Cash';
require __DIR__ . '/includes/header.php';
?>
<section class="pt-24 pb-8 sm:pt-28 sm:pb-10 bg-gradient-to-br from-gold-600 via-brand-600 to-water-600 animate-gradient-x text-white relative overflow-hidden">
  <div class="absolute inset-0 overflow-hidden pointer-events-none">
    <div class="absolute top-10 left-10 w-64 h-64 bg-white/10 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-10 right-10 w-80 h-80 bg-white/5 rounded-full blur-3xl animate-float" style="animation-delay: 2s"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-48 h-48 bg-white/5 rounded-full blur-2xl"></div>
  </div>
  <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
  <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center relative">
    <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm rounded-full px-3 sm:px-4 py-1.5 sm:py-2 text-xs sm:text-sm font-semibold mb-3 sm:mb-4">
      <i data-lucide="banknote" class="w-4 h-4"></i> Cash donation
    </div>
    <h1 class="up d1 text-2xl sm:text-3xl lg:text-4xl font-extrabold">Make a <span class="text-gold-200">cash donation</span></h1>
    <p class="up d2 mt-2 sm:mt-3 text-sm sm:text-base text-gold-100">Fuel our pickups and reach more children. Give via M-Pesa or PayPal — fast and secure.</p>
    <div class="up d3 mt-4 sm:mt-6 flex items-center justify-center gap-3 sm:gap-6 text-xs sm:text-sm text-white/80 flex-wrap">
      <span class="flex items-center gap-1"><i data-lucide="shield-check" class="w-4 h-4"></i> Secure</span>
      <span class="flex items-center gap-1"><i data-lucide="zap" class="w-4 h-4"></i> Instant</span>
      <span class="flex items-center gap-1"><i data-lucide="heart" class="w-4 h-4"></i> Impactful</span>
    </div>
  </div>
</section>

<section class="py-8 sm:py-12 bg-gradient-to-b from-slate-50 via-white to-slate-50 relative overflow-hidden">
  <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
    <div class="absolute top-20 right-20 w-72 h-72 bg-gold-100/30 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-20 left-20 w-64 h-64 bg-water-100/30 rounded-full blur-3xl animate-float" style="animation-delay: 2s"></div>
  </div>
  <div class="absolute inset-0 opacity-5 pointer-events-none" style="background-image: radial-gradient(circle at 1px 1px, #0f172a 1px, transparent 0); background-size: 50px 50px;"></div>
  <div class="max-w-2xl mx-auto px-4 sm:px-6 relative" x-data="{tab:'mpesa', amount:'1', waiting:false, checkoutId:null, checking:true, success:false}">
    <!-- Amount -->
    <div class="reveal-zoom glass-card rounded-3xl shadow-lg border border-white/60 p-5 sm:p-6 lg:p-8 relative overflow-hidden">
      <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-gold-500/5 to-water-500/5 rounded-full blur-2xl"></div>
      <div class="relative">
        <div class="flex items-center gap-3 mb-4 sm:mb-6">
          <div class="grid place-items-center w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-gradient-to-br from-gold-500 to-brand-500 text-white shadow-lg">
            <i data-lucide="banknote" class="w-5 h-5 sm:w-6 sm:h-6"></i>
          </div>
          <div>
            <h3 class="text-lg sm:text-xl font-bold text-slate-900">Donation amount</h3>
            <p class="text-xs sm:text-sm text-slate-500">Choose how much to give</p>
          </div>
        </div>
        <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1 sm:mb-2">Enter amount you want to donate <span class="text-rose-500">*</span></label>
        <div class="relative">
          <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm font-medium">KES</span>
          <input type="number" min="10" x-model="amount" placeholder="e.g. 500" class="w-full rounded-xl border-slate-300 border pl-14 pr-4 py-2.5 sm:py-3 text-base sm:text-lg focus:ring-2 focus:ring-gold-500 focus:border-gold-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-gold-500/20">
        </div>
        <div class="mt-2 sm:mt-3 flex flex-wrap gap-2">
          <span class="text-xs text-slate-400 self-center">Quick amounts:</span>
          <template x-for="amt in [200,500,1000,2000]" :key="amt">
            <button type="button" @click="amount=amt"
              :class="amount==amt ? 'bg-gradient-to-r from-gold-500 to-brand-500 text-white border-transparent' : 'bg-white text-slate-600 border-slate-200 hover:border-gold-400'"
              class="border rounded-lg px-2 sm:px-3 py-1 sm:py-1.5 text-xs sm:text-sm font-semibold transition hover:scale-105 transform duration-200" x-text="amt"></button>
          </template>
        </div>

        <!-- Tabs -->
        <div class="mt-5 sm:mt-7 grid grid-cols-3 bg-slate-100 rounded-xl p-1 text-xs sm:text-sm font-semibold">
          <button @click="tab='mpesa'"  :class="tab==='mpesa'  ? 'bg-white shadow-lg text-brand-700' : 'text-slate-500 hover:text-slate-700'" class="py-2 sm:py-2.5 rounded-lg transition-all duration-300 flex items-center justify-center gap-1 sm:gap-1.5 hover:bg-white/50"><i data-lucide="smartphone" class="w-4 h-4"></i> M-Pesa</button>
          <button @click="tab='paypal'" :class="tab==='paypal' ? 'bg-white shadow-lg text-brand-700' : 'text-slate-500 hover:text-slate-700'" class="py-2 sm:py-2.5 rounded-lg transition-all duration-300 flex items-center justify-center gap-1 sm:gap-1.5 hover:bg-white/50"><i data-lucide="globe" class="w-4 h-4"></i> PayPal</button>
          <button @click="tab='manual'" :class="tab==='manual' ? 'bg-white shadow-lg text-brand-700' : 'text-slate-500 hover:text-slate-700'" class="py-2 sm:py-2.5 rounded-lg transition-all duration-300 flex items-center justify-center gap-1 sm:gap-1.5 hover:bg-white/50"><i data-lucide="building-2" class="w-4 h-4"></i> Paybill</button>
        </div>
      </div>
    </div>

      <!-- M-PESA -->
      <div x-show="tab==='mpesa'" class="mt-6 space-y-4">
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Your name</label>
          <input id="mp_name" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-brand-500/20" placeholder="Full name">
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">M-Pesa phone number</label>
          <input id="mp_phone" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-sky-500/20" placeholder="0712 345 678">
        </div>
        <button id="mp_btn" type="button" class="w-full bg-gradient-to-r from-brand-600 to-brand-700 hover:from-brand-700 hover:to-brand-800 text-white font-semibold py-4 rounded-2xl shadow-lg shadow-brand-500/30 hover:shadow-xl hover:shadow-brand-500/40 transition-all duration-300 hover:scale-[1.02] flex items-center justify-center gap-2">
          <i data-lucide="smartphone" class="w-5 h-5"></i> <span x-text="amount ? ('Pay KES ' + amount + ' via M-Pesa') : 'Pay via M-Pesa'"></span>
        </button>
        <div id="mp_waiting" x-show="waiting" x-cloak class="mt-4 glass bg-brand-50/80 border border-brand-200 rounded-xl p-4 text-center">
          <div x-show="checking" class="flex items-center justify-center gap-3">
            <svg class="animate-spin h-5 w-5 text-brand-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span class="text-brand-700 font-medium">Checking payment status...</span>
          </div>
          <div x-show="success" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100">
            <div class="grid place-items-center w-12 h-12 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 mx-auto mb-3 shadow-lg shadow-emerald-500/30">
              <svg class="w-6 h-6 text-white animate-bounce-slow" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
              </svg>
            </div>
            <p class="text-emerald-700 font-semibold">Payment successful!</p>
            <p class="text-xs text-emerald-600 mt-1">Thank you for your donation.</p>
          </div>
          <p x-show="checking" class="text-xs text-brand-600 mt-2">Check your phone and enter your M-Pesa PIN to complete the payment.</p>
        </div>
        <p id="mp_msg" class="text-sm text-center"></p>
        <p class="text-xs text-slate-400 text-center">You'll receive an STK push prompt on your phone. Enter your M-Pesa PIN to complete.</p>
      </div>

      <!-- PAYPAL -->
      <div x-show="tab==='paypal'" x-cloak class="mt-6 space-y-4">
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Your name</label>
          <input id="pp_name" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-brand-500/20" placeholder="Full name">
        </div>
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
          <input id="pp_email" type="email" class="w-full rounded-xl border-slate-300 border px-4 py-3 focus:ring-2 focus:ring-sky-500 focus:border-sky-500 outline-none transition-all duration-300 focus:shadow-lg focus:shadow-sky-500/20" placeholder="you@example.com">
        </div>
        <p class="text-xs text-slate-500">Amount charged in <?= e(PAYPAL_CURRENCY) ?> (approx. converted from KES).</p>
        <div id="paypal-buttons"></div>
        <p id="pp_msg" class="text-sm text-center"></p>
      </div>

      <!-- MANUAL / PAYBILL -->
      <div x-show="tab==='manual'" x-cloak class="mt-6">
        <div class="glass bg-brand-50/80 border border-brand-200 rounded-2xl p-5 space-y-3">
          <p class="font-semibold text-slate-800">Pay manually via M-Pesa Paybill</p>
          <ol class="text-sm text-slate-700 space-y-1.5 list-decimal list-inside">
            <li>Go to <strong>M-Pesa &rarr; Lipa na M-Pesa &rarr; Pay Bill</strong></li>
            <li>Business Number: <strong class="text-brand-700"><?= e(MPESA_PAYBILL) ?></strong></li>
            <li>Account Number: <strong class="text-brand-700"><?= e(MPESA_ACCOUNT) ?></strong></li>
            <li>Enter amount and your M-Pesa PIN</li>
          </ol>
        </div>
        <a href="<?= whatsapp_link(ORG_WHATSAPP, 'Hi, I have donated via Paybill. Here is my M-Pesa code:') ?>" target="_blank" class="mt-4 w-full inline-flex items-center justify-center gap-2 bg-[#25D366] hover:brightness-95 text-white font-semibold py-4 rounded-2xl shadow-lg shadow-green-500/30 hover:shadow-xl hover:shadow-green-500/40 transition-all duration-300 hover:scale-[1.02]">
          <i data-lucide="message-circle" class="w-5 h-5"></i> Send us your M-Pesa code on WhatsApp
        </a>
      </div>
    </div>

    <p class="text-center text-xs text-slate-400 mt-5 flex items-center justify-center gap-1.5"><i data-lucide="lock" class="w-3.5 h-3.5"></i> Donations are processed securely with end-to-end encryption.</p>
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
      msg.className='text-sm text-center text-brand-700 font-medium'; msg.textContent = data.message;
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
        // Show success animation using Alpine.js state
        alpineData.checking = false;
        alpineData.success = true;
        
        // Redirect after 2 seconds
        setTimeout(() => {
          window.location.href = BASE + '/index.php';
        }, 2000);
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
