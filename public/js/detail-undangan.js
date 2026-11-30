(() => {
 const root = document.getElementById('sdPage'); if (!root) return;
 const $ = id => document.getElementById(id), data = JSON.parse($('sdData').textContent);
 const labels = {...data.sections,...data.extras}, initial = Object.keys(data.sections);
 const screen = $('sdScreen'), full = $('sdFullScreen'), dialog = $('sdDialog'), audio = $('sdAudio');
 const coverSrc = $('sdCoverSource').content.querySelector('img').getAttribute('src');
 const icons = {cover:'envelope-heart',profile:'person-heart',schedule:'calendar-event',location:'geo-alt',gallery:'images',guest:'chat-heart',gift:'credit-card',countdown:'clock',story:'quote',card:'credit-card-2-front',video:'play-btn',note:'journal-text'};
 const namesDefault = $('sdNames').value; let order = [...initial], active = 'cover', dragKey = null, photos = [], video = '', audioUrl = '', guests = [];
 const el = (tag, text, cls) => { const n = document.createElement(tag); if(text != null) n.textContent = text; if(cls) n.className = cls; return n; };
 const icon = key => el('i',null,'bi bi-'+(icons[key] || 'plus-circle'));
 const value = id => $(id).value.trim();
 const date = () => value('sdDate') ? new Date(value('sdDate')+'T12:00:00').toLocaleDateString('id-ID',{dateStyle:'long'}) : 'Tanggal acara contoh';
 const button = (text,fn) => {const b=el('button',text); b.type='button'; b.addEventListener('click',fn); return b;};
 const scrollToKey = (key,target=screen) => {const item=[...target.children].find(n=>n.dataset.key===key); if(item) { if(target===screen) target.scrollTo({top:target.scrollTop+item.getBoundingClientRect().top-target.getBoundingClientRect().top,behavior:'smooth'}); else dialog.scrollTo({top:dialog.scrollTop+item.getBoundingClientRect().top-dialog.getBoundingClientRect().top-55,behavior:'smooth'}); } if(target===screen){active=key; highlight();}};
 function highlight(){ root.querySelectorAll('.sd-thumb').forEach(b=>{b.classList.toggle('active',b.dataset.key===active);b.setAttribute('aria-pressed',String(b.dataset.key===active));}); }
 function section(key,target){
  const s=el('section',null,'sd-invite-section');s.dataset.key=key;s.style.setProperty('--invite-accent',value('sdColor'));
  const add=(tag,t,cls)=>{const n=el(tag,t,cls);s.append(n);return n;};
  if(key==='cover'){
   add('p',data.label || 'Undangan Digital');const img=add('img',null,'sd-demo-cover');img.src=coverSrc;img.alt='Desain template';add('h3',value('sdNames')||namesDefault);add('p',date());s.append(button('Buka Undangan',()=>{playMusic();scrollToKey(order[1]||'cover',target);}));return s;
  }
  s.append(icon(key));add('h3',labels[key]);
  switch(key){
   case 'profile':add('p',value('sdNames')||namesDefault);add('p','Dengan bahagia kami mengundang Anda untuk hadir pada acara kami.');break;
   case 'schedule':add('p',date());add('p','10.00 – 12.00 WITA (contoh)');add('p',value('sdPlace'));break;
   case 'location':add('p',value('sdPlace'));{const a=add('a','Cari lokasi di Google Maps');a.href='https://www.google.com/maps/search/?api=1&query='+encodeURIComponent(value('sdPlace'));a.target='_blank';a.rel='noopener noreferrer';}break;
   case 'gallery':{const wrap=add('div',null,'sd-gallery-wrap');if(!photos.length)add('p','Tambahkan foto melalui editor untuk melihat galeri.','sd-demo-notice');photos.forEach(src=>{const im=el('img',null,'sd-gallery-photo');im.src=src;im.alt='Foto galeri demo';wrap.append(im);});}break;
   case 'guest':{const input=add('input');input.placeholder='Nama tamu';input.setAttribute('aria-label','Nama tamu demo');const message=add('textarea');message.placeholder='Tulis ucapan';message.setAttribute('aria-label','Ucapan demo');const rsvp=add('select');rsvp.setAttribute('aria-label','Konfirmasi kehadiran');['Hadir','Tidak hadir','Belum pasti'].forEach(v=>rsvp.add(new Option(v,v)));s.append(button('Kirim Ucapan Demo',()=>{if(!input.value.trim()||!message.value.trim())return;guests.push([input.value.trim(),message.value.trim(),rsvp.value]);render();}));guests.forEach(g=>{add('strong',g[0]+' · '+g[2]);add('p',g[1]);});add('p','Ucapan hanya tersimpan selama halaman ini dibuka.','sd-demo-notice');}break;
   case 'gift':case 'card':{const c=add('div',null,'sd-bank-card');c.append(el('strong',value('sdBank')||'BANK CONTOH'),el('p',value('sdAccount')||'0000 0000 0000'),el('p',value('sdNames')||namesDefault));add('p','Demo tampilan rekening, bukan tujuan transfer.','sd-demo-notice');}break;
   case 'countdown':{const d=value('sdDate'); const days=d?Math.max(0,Math.ceil((new Date(d+'T00:00:00')-Date.now())/86400000)):null;add('h3',days===null?'Pilih tanggal acara':days+' hari');add('p','Menuju hari istimewa');}break;
   case 'story':case 'note':add('p',value('sdStory')||'Tuliskan kisah atau pesan istimewamu di editor.');break;
   case 'video':if(video){const v=add('video');v.src=video;v.controls=true;v.playsInline=true;}else add('p','Pilih video dari perangkat melalui editor.');break;
  }return s;
 }
 function render(){const pos=screen.scrollTop, fpos=dialog.scrollTop;screen.replaceChildren(...order.map(k=>section(k,screen)));screen.scrollTop=pos;if(dialog.open){full.replaceChildren(...order.map(k=>section(k,full)));dialog.scrollTop=fpos;}renderThumbs();}
 function renderThumbs(){const wrap=$('sdThumbs');wrap.replaceChildren();order.forEach(k=>{const b=el('button',null,'sd-thumb');b.type='button';b.dataset.key=k;const mini=el('div',null,'sd-thumb-preview');if(k==='cover'){const img=el('img');img.src=coverSrc;img.alt='';mini.append(img);}else mini.append(icon(k),el('strong',labels[k]));b.append(mini,el('span',labels[k]));b.addEventListener('click',()=>scrollToKey(k));wrap.append(b);});highlight();}
 function orderList(){const wrap=$('sdOrderList');wrap.replaceChildren();order.forEach((k,i)=>{const row=el('div',null,'sd-order-row');row.draggable=i>0;row.dataset.key=k;row.append(el('i',null,'bi bi-grip-vertical'),el('span',labels[k]));if(i>0){const up=button('↑',()=>move(i,i-1));up.disabled=i===1;up.setAttribute('aria-label','Naikkan '+labels[k]);const down=button('↓',()=>move(i,i+1));down.disabled=i===order.length-1;down.setAttribute('aria-label','Turunkan '+labels[k]);const rm=button('×',()=>{order=order.filter(x=>x!==k);if(active===k)active='cover';update();});rm.setAttribute('aria-label','Hapus '+labels[k]);row.append(up,down,rm);row.addEventListener('dragstart',e=>{dragKey=k;e.dataTransfer.setData('text/plain',k);});row.addEventListener('dragover',e=>e.preventDefault());row.addEventListener('drop',e=>{e.preventDefault();const from=order.indexOf(dragKey);if(from>0)move(from,i);dragKey=null;});}wrap.append(row);});root.querySelectorAll('[data-extra]').forEach(b=>{b.disabled=order.includes(b.dataset.extra);});}
 function move(from,to){if(from<1||to<1||to>=order.length)return;const [k]=order.splice(from,1);order.splice(to,0,k);update();}
 function update(){render();orderList();}
 function tab(name){root.querySelectorAll('[data-tab]').forEach(b=>{const on=b.dataset.tab===name;b.classList.toggle('active',on);b.setAttribute('aria-pressed',String(on));});root.querySelectorAll('[data-panel]').forEach(p=>p.hidden=p.dataset.panel!==name);}
 function custom(){tab('custom');$('sdCustom').scrollIntoView({behavior:'smooth',block:'start'});}
 async function playMusic(){try{await audio.play();}catch{alert('Musik belum dapat diputar. Pastikan file audio tersedia atau pilih file musik sendiri.');}}
 root.querySelectorAll('[data-music]').forEach(b=>b.addEventListener('click',()=>audio.paused?playMusic():audio.pause()));
 ['play','pause'].forEach(evt=>audio.addEventListener(evt,()=>root.querySelectorAll('[data-music]').forEach(b=>{b.setAttribute('aria-label',audio.paused?'Putar musik demo':'Jeda musik demo');b.setAttribute('aria-pressed',String(!audio.paused));b.querySelector('i').className='bi bi-'+(audio.paused?'music-note-beamed':'pause-fill');})));
 root.querySelectorAll('[data-step]').forEach(b=>b.addEventListener('click',()=>{const i=Math.max(0,order.indexOf(active));scrollToKey(order[(i+Number(b.dataset.step)+order.length)%order.length]);}));
 screen.addEventListener('scroll',()=>{const top=screen.getBoundingClientRect().top;let closest=[...screen.children].sort((a,b)=>Math.abs(a.getBoundingClientRect().top-top)-Math.abs(b.getBoundingClientRect().top-top))[0];if(closest){active=closest.dataset.key;highlight();}},{passive:true});
 root.querySelectorAll('[data-tab]').forEach(b=>b.addEventListener('click',()=>tab(b.dataset.tab)));
 root.querySelectorAll('[data-custom]').forEach(b=>b.addEventListener('click',custom));
 root.querySelectorAll('[data-extra]').forEach(b=>b.addEventListener('click',()=>{if(!order.includes(b.dataset.extra))order.push(b.dataset.extra);update();custom();}));
 ['sdNames','sdDate','sdPlace','sdColor','sdBank','sdAccount','sdStory'].forEach(id=>$(id).addEventListener('input',render));
 $('sdAudioFile').addEventListener('change',()=>{if(audioUrl)URL.revokeObjectURL(audioUrl);const f=$('sdAudioFile').files[0];audioUrl=f?URL.createObjectURL(f):'';audio.src=audioUrl||audio.dataset.defaultSrc;});audio.dataset.defaultSrc=audio.getAttribute('src');
 $('sdPhotoFile').addEventListener('change',()=>{photos.forEach(URL.revokeObjectURL);photos=Array.from($('sdPhotoFile').files).slice(0,12).map(f=>URL.createObjectURL(f));render();});
 $('sdVideoFile').addEventListener('change',()=>{if(video)URL.revokeObjectURL(video);const f=$('sdVideoFile').files[0];video=f?URL.createObjectURL(f):'';render();});
 $('sdFullscreen').addEventListener('click',()=>{full.replaceChildren(...order.map(k=>section(k,full)));dialog.showModal();dialog.scrollTop=0;});$('sdClose').addEventListener('click',()=>dialog.close());
 $('sdBackPreview').addEventListener('click',()=>{root.querySelector('.sd-visual').scrollIntoView({behavior:'smooth',block:'center'});scrollToKey('cover');});
 $('sdReset').addEventListener('click',()=>{order=[...initial];active='cover';$('sdNames').value=namesDefault;$('sdPlace').value='Lokasi acara contoh';$('sdColor').value='#3779ae';['sdDate','sdBank','sdAccount','sdStory','sdPhotoFile','sdAudioFile','sdVideoFile'].forEach(id=>$(id).value='');photos.forEach(URL.revokeObjectURL);photos=[];if(video)URL.revokeObjectURL(video);video='';if(audioUrl)URL.revokeObjectURL(audioUrl);audioUrl='';audio.pause();audio.src=audio.dataset.defaultSrc;guests=[];update();scrollToKey('cover');});
 root.querySelectorAll('[data-order]').forEach(b=>b.addEventListener('click',()=>{if(!root.dataset.wa)return;const msg=['Halo SatuMasa, saya tertarik dengan template '+root.dataset.template,'Nama acara: '+value('sdNames'),'Tanggal: '+date(),'Lokasi: '+value('sdPlace'),'Urutan bagian: '+order.map(k=>labels[k]).join(', '),'Warna aksen: '+value('sdColor'),'Mohon informasi paket dan pemesanan.'].join('\n');window.open('https://wa.me/'+root.dataset.wa+'?text='+encodeURIComponent(msg),'_blank','noopener,noreferrer');}));
 update();tab('about');
})();
