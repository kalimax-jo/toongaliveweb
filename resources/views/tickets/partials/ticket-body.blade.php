@php
    $seatClasses = $seatClasses ?? $ticket->seats->pluck('seat_class')->filter()->unique()->values();
    $classSummary = $classSummary ?? [];
    $currency = strtoupper($ticket->currency ?? 'RWF');
@endphp
<div class="selection-panel" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:26px;">
  <div class="control-group">
    <label style="font-size:12px;letter-spacing:0.2em;text-transform:uppercase;color:rgba(255,255,255,0.6);">Select class</label>
    <select id="classSelect" class="fancy-select" style="width:100%;border-radius:14px;border:1px solid rgba(243,185,58,0.6);background:#02020b;color:#fff;padding:12px 16px;font-size:14px;">
      <option value="">Choose class</option>
      @foreach($seatClasses as $seatClass)
      <option value="{{ $seatClass }}">{{ ucfirst($seatClass) }}</option>
      @endforeach
    </select>
  </div>
  <div class="control-group">
    <label style="font-size:12px;letter-spacing:0.2em;text-transform:uppercase;color:rgba(255,255,255,0.6);">Seat</label>
    <select id="seatSelect" class="fancy-select" disabled style="width:100%;border-radius:14px;border:1px solid rgba(243,185,58,0.6);background:#02020b;color:#fff;padding:12px 16px;font-size:14px;">
      <option value="">Select seat</option>
    </select>
  </div>
  <div class="control-group">
    <label style="font-size:12px;letter-spacing:0.2em;text-transform:uppercase;color:rgba(255,255,255,0.6);">Zone</label>
    <select id="zoneSelect" class="fancy-select" disabled style="width:100%;border-radius:14px;border:1px solid rgba(243,185,58,0.6);background:#02020b;color:#fff;padding:12px 16px;font-size:14px;">
      <option value="">Choose zone</option>
    </select>
  </div>
</div>
<div class="selection-status" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;margin-bottom:30px;">
  <div>
    <p style="font-size:11px;letter-spacing:0.25em;text-transform:uppercase;color:rgba(255,255,255,0.6);">Seat</p>
    <p id="status-seat" style="font-size:18px;font-weight:600;margin-top:4px;">-</p>
  </div>
  <div>
    <p style="font-size:11px;letter-spacing:0.25em;text-transform:uppercase;color:rgba(255,255,255,0.6);">State</p>
    <div id="status-state" style="margin-top:6px;border-radius:999px;padding:6px 18px;background:rgba(255,255,255,0.08);display:inline-flex;">-</div>
  </div>
  <div>
    <p style="font-size:11px;letter-spacing:0.25em;text-transform:uppercase;color:rgba(255,255,255,0.6);">Price</p>
    <p id="status-price" style="font-size:18px;font-weight:600;margin-top:4px;">-</p>
  </div>
  <div>
    <p style="font-size:11px;letter-spacing:0.25em;text-transform:uppercase;color:rgba(255,255,255,0.6);">Action</p>
    <button id="actionButton" type="button" disabled style="margin-top:6px;padding:12px 26px;border-radius:999px;border:none;background:linear-gradient(135deg,#f3b93a,#f59e0b);color:#05010f;font-weight:700;letter-spacing:0.2em;text-transform:uppercase;">Pay now</button>
  </div>
</div>
<div class="class-summary-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:14px;margin-bottom:30px;">
  @foreach($classSummary as $className => $summary)
    <div style="border-radius:20px;padding:18px;background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.08);">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
        <p style="font-size:13px;letter-spacing:0.2em;text-transform:uppercase;color:#f3b93a;margin:0;">{{ ucfirst($className) }}</p>
        <p style="font-size:13px;color:rgba(255,255,255,0.6);margin:0;">{{ $summary['available'] > 0 ? "{$summary['available']} remaining" : 'Not available' }}</p>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;">
        <p style="margin:0;font-size:12px;color:rgba(255,255,255,0.6);">Total seats: {{ $summary['total'] }}</p>
        <p style="margin:0;font-size:12px;color:{{ $summary['available'] > 0 ? '#f3b93a' : '#c2410c' }};">{{ $summary['available'] > 0 ? 'Available' : 'Sold out' }}</p>
      </div>
    </div>
  @endforeach
</div>
<div id="ticketPaymentModal" class="modal-overlay" aria-hidden="true">
  <div class="modal-card">
    <button id="modalClose" class="modal-close" type="button" aria-label="Close">×</button>
    <h3 style="margin-bottom:8px;color:#fff;font-size:24px;">Confirm ticket purchase</h3>
    <p style="color:rgba(255,255,255,0.7);margin-bottom:18px;">Review the seat and pay with your mobile money account.</p>
    <div style="margin-bottom:12px;">
      <strong style="font-size:13px;color:rgba(255,255,255,0.7);letter-spacing:0.3em;text-transform:uppercase;">Seat</strong>
      <p id="modalSeatLabel" style="margin:4px 0 0;font-size:20px;font-weight:600;">—</p>
      <p id="modalSeatClass" style="margin:2px 0;color:#f3b93a;font-size:12px;text-transform:uppercase;letter-spacing:0.3em;">Class</p>
      <p id="modalSeatZone" style="margin:0;color:rgba(255,255,255,0.6);">Zone · Row</p>
    </div>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
      <div>
        <p style="margin:0;font-size:12px;color:rgba(255,255,255,0.6);letter-spacing:0.2em;text-transform:uppercase;">Price</p>
        <p id="modalSeatPrice" style="margin:4px 0 0;font-size:24px;font-weight:700;">—</p>
      </div>
      <div style="flex:1;margin-left:20px;">
        <label for="modalPaymentMsisdn" style="display:block;font-size:12px;color:rgba(255,255,255,0.6);letter-spacing:0.2em;text-transform:uppercase;">Mobile money</label>
        <input id="modalPaymentMsisdn" type="tel" placeholder="MSISDN" style="width:100%;border-radius:12px;border:1px solid rgba(255,255,255,0.25);background:rgba(0,0,0,0.3);color:#fff;padding:10px 14px;font-size:14px;" />
      </div>
    </div>
    <div id="modalMessage" style="min-height:32px;font-size:14px;color:#fff;margin-bottom:10px;"></div>
    <a id="modalStatusUrl" href="#" target="_blank" rel="noopener" style="display:none;font-size:13px;color:#f3b93a;">Track payment status</a>
    <button id="modalPayButton" type="button" class="modal-pay-btn" style="width:100%;margin-top:10px;padding:14px;border-radius:14px;border:none;font-weight:700;letter-spacing:0.3em;text-transform:uppercase;background:linear-gradient(135deg,#f3b93a,#f59e0b);color:#05010f;">Pay</button>
  </div>
</div>
<script>
  (function(){
    const data = window.__TICKET_DATA__ || {};
    const seatData = data.seatData || [];
    const classSelect = document.getElementById('classSelect');
    const seatSelect = document.getElementById('seatSelect');
    const zoneSelect = document.getElementById('zoneSelect');
    const statusSeat = document.getElementById('status-seat');
    const statusState = document.getElementById('status-state');
    const statusPrice = document.getElementById('status-price');
    const actionButton = document.getElementById('actionButton');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const modalOverlay = document.getElementById('ticketPaymentModal');
    const modalClose = document.getElementById('modalClose');
    const modalSeatLabel = document.getElementById('modalSeatLabel');
    const modalSeatClass = document.getElementById('modalSeatClass');
    const modalSeatZone = document.getElementById('modalSeatZone');
    const modalSeatPrice = document.getElementById('modalSeatPrice');
    const modalMsisdn = document.getElementById('modalPaymentMsisdn');
    const modalPayButton = document.getElementById('modalPayButton');
    const modalMessage = document.getElementById('modalMessage');
    const modalStatusLink = document.getElementById('modalStatusUrl');

    let selectedSeat = null;

    function resetSelect(select, label = 'Select') {
      select.innerHTML = `<option value="">${label}</option>`;
      select.disabled = true;
    }
    function formatCurrency(value) {
      const currency = data.currency ?? 'RWF';
      return currency + ' ' + Number(value).toLocaleString();
    }
    function setStatus(seat) {
      selectedSeat = seat;
      if (!seat) {
        statusSeat.textContent = '-';
        statusState.textContent = '-';
        statusState.style.background = 'rgba(255,255,255,0.08)';
        statusPrice.textContent = '-';
        actionButton.disabled = true;
        return;
      }
      statusSeat.textContent = seat.label;
      statusPrice.textContent = formatCurrency(seat.price);
      statusState.textContent = seat.state.charAt(0).toUpperCase() + seat.state.slice(1);
      statusState.style.background = seat.state === 'available' ? '#1fb269' : seat.state === 'sold' ? '#c2410c' : '#f59e0b';
      actionButton.disabled = seat.state !== 'available';
    }
    function populateSeatOptions(seats) {
      seatSelect.innerHTML = '<option value="">Select seat</option>';
      seats.forEach(seat => {
        const opt = document.createElement('option');
        opt.value = seat.id;
        opt.textContent = `${seat.label} · ${seat.zone || 'Zone'} · ${seat.row || '-'}`;
        seatSelect.appendChild(opt);
      });
      seatSelect.disabled = !seats.length;
    }
    function populateZones(seats) {
      const zones = [...new Set(seats.map(s => s.zone || ''))].filter(Boolean);
      zoneSelect.innerHTML = '<option value="">Choose zone</option>';
      zones.forEach(zone => {
        const opt = document.createElement('option');
        opt.value = zone;
        opt.textContent = zone;
        zoneSelect.appendChild(opt);
      });
      zoneSelect.disabled = !zones.length;
    }
    function findSeatById(id) {
      return seatData.find(s => String(s.id) === String(id));
    }
    function openModal() {
      if (!selectedSeat) return;
      if (!data.isAuthenticated) {
        window.location.href = `${data.loginUrl}?redirect=${encodeURIComponent(window.location.pathname)}`;
        return;
      }
      modalSeatLabel.textContent = selectedSeat.label;
      modalSeatClass.textContent = selectedSeat.class || 'Standard';
      modalSeatZone.textContent = `${selectedSeat.zone || '-'} · Row ${selectedSeat.row || '-'}`;
      modalSeatPrice.textContent = formatCurrency(selectedSeat.price);
      if (modalMsisdn) {
        modalMsisdn.value = data.defaultMsisdn || '';
      }
      modalMessage.textContent = '';
      if (modalStatusLink) {
        modalStatusLink.style.display = 'none';
        modalStatusLink.href = '#';
      }
      modalOverlay.classList.add('active');
    }
    function closeModal() {
      modalOverlay.classList.remove('active');
    }

    classSelect?.addEventListener('change', () => {
      const cls = classSelect.value;
      const filtered = seatData.filter(seat => seat.class === cls);
      populateSeatOptions(filtered);
      resetSelect(zoneSelect, 'Choose zone');
      setStatus(null);
    });

    seatSelect?.addEventListener('change', () => {
      const seat = findSeatById(seatSelect.value);
      if (!seat) {
        resetSelect(zoneSelect, 'Choose zone');
        setStatus(null);
        return;
      }
      const sameClass = seatData.filter(s => s.class === seat.class);
      populateZones(sameClass);
      setStatus(seat);
    });

    zoneSelect?.addEventListener('change', () => {
      const zone = zoneSelect.value;
      const seat = seatData.find(s => s.zone === zone && s.class === classSelect.value && s.state === 'available');
      setStatus(seat || seatData.find(s => s.zone === zone) || null);
    });

    actionButton?.addEventListener('click', () => {
      if (actionButton.disabled) {
        return;
      }
      openModal();
    });

    modalClose?.addEventListener('click', closeModal);
    modalOverlay?.addEventListener('click', (event) => {
      if (event.target === modalOverlay) {
        closeModal();
      }
    });

    modalPayButton?.addEventListener('click', async () => {
      if (!selectedSeat) return;
      modalPayButton.disabled = true;
      modalPayButton.textContent = 'Sending...';
      modalMessage.textContent = 'Initiating payment...';
      if (modalStatusLink) {
        modalStatusLink.style.display = 'none';
      }
      const payload = { seat_id: selectedSeat.id };
      const msisdnInput = modalMsisdn?.value.trim();
      if (msisdnInput) {
        payload.msisdn = msisdnInput;
      }

      try {
        const response = await fetch(data.ticketPayUrl, {
          method: 'POST',
          credentials: 'same-origin',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: JSON.stringify(payload),
        });
        const result = await response.json().catch(() => ({}));
        if (!response.ok) {
          throw new Error(result?.message || 'Unable to start payment.');
        }
        modalMessage.textContent = result?.message || 'Payment request sent. Approve the prompt on your phone.';
        if (modalStatusLink && result?.status_url) {
          modalStatusLink.href = result.status_url;
          modalStatusLink.style.display = 'inline-block';
        }
      } catch (error) {
        modalMessage.textContent = error.message || 'Payment failed. Please try again.';
      } finally {
        modalPayButton.disabled = false;
        modalPayButton.textContent = 'Pay';
      }
    });
  })();
</script>
