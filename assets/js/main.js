/* LankaShare Hub — main.js */

function checkAvailability() {
  const itemId    = document.getElementById('item_id')?.value;
  const startDate = document.getElementById('start_date')?.value;
  const endDate   = document.getElementById('end_date')?.value;
  const indicator = document.getElementById('avail-indicator');
  const submitBtn = document.getElementById('book-btn');
  const calcBox   = document.getElementById('price-calc');
  if (!itemId || !startDate || !endDate) return;
  if (startDate >= endDate) {
    showIndicator(indicator,'error','⚠ End date must be after start date.');
    if (submitBtn) submitBtn.disabled = true; return;
  }
  showIndicator(indicator,'check','Checking availability…');
  fetch('/lankashare/api/check-availability.php', {
    method:'POST', headers:{'Content-Type':'application/json'},
    body: JSON.stringify({item_id:itemId,start_date:startDate,end_date:endDate})
  })
  .then(r=>r.json())
  .then(data=>{
    if (data.available) {
      showIndicator(indicator,'ok','✓ Available for your dates!');
      if (submitBtn) submitBtn.disabled = false;
      if (calcBox && data.days) {
        document.getElementById('calc-days').textContent  = data.days+' day'+(data.days>1?'s':'');
        document.getElementById('calc-price').textContent = 'LKR '+Number(data.total).toLocaleString('en-LK',{minimumFractionDigits:2});
        document.getElementById('calc-deposit').textContent='LKR '+Number(data.deposit).toLocaleString('en-LK',{minimumFractionDigits:2});
        calcBox.style.display='block';
      }
    } else {
      showIndicator(indicator,'no','✗ Not available for those dates.');
      if (submitBtn) submitBtn.disabled = true;
      if (calcBox) calcBox.style.display='none';
    }
  }).catch(()=>showIndicator(indicator,'check','Unable to check — try again.'));
}

function showIndicator(el,type,msg) {
  if (!el) return;
  el.className='availability-indicator '+(type==='ok'?'avail-ok':type==='no'?'avail-no':'avail-check');
  el.innerHTML=msg; el.style.display='flex';
}

const today=new Date().toISOString().split('T')[0];
const sd=document.getElementById('start_date');
const ed=document.getElementById('end_date');
if(sd){sd.min=today;sd.addEventListener('change',()=>{if(ed)ed.min=sd.value;checkAvailability();});}
if(ed){ed.min=today;ed.addEventListener('change',checkAvailability);}

const imgInput=document.getElementById('img-upload');
if(imgInput){imgInput.addEventListener('change',()=>{
  const preview=document.getElementById('img-preview');
  if(!preview)return;
  const file=imgInput.files[0];
  if(file){preview.src=URL.createObjectURL(file);preview.style.display='block';}
});}

document.querySelectorAll('.alert').forEach(a=>{
  setTimeout(()=>{a.style.opacity='0';a.style.transition='opacity 0.4s';},4000);
});

document.querySelectorAll('[data-confirm]').forEach(el=>{
  el.addEventListener('click',e=>{if(!confirm(el.dataset.confirm))e.preventDefault();});
});

function openModal(id){document.getElementById(id)?.classList.remove('hidden');}
function closeModal(id){document.getElementById(id)?.classList.add('hidden');}
document.querySelectorAll('.modal-close').forEach(btn=>{
  btn.addEventListener('click',()=>btn.closest('.modal-backdrop').classList.add('hidden'));
});
document.querySelectorAll('.modal-backdrop').forEach(bd=>{
  bd.addEventListener('click',e=>{if(e.target===bd)bd.classList.add('hidden');});
});

const searchInput=document.getElementById('item-search');
if(searchInput){searchInput.addEventListener('input',()=>{
  const q=searchInput.value.toLowerCase();
  document.querySelectorAll('.item-card').forEach(card=>{
    card.style.display=(card.dataset.name?.toLowerCase()||'').includes(q)?'':'none';
  });
});}
