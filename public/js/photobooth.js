(() => {
    'use strict';
    const page = document.getElementById('pbPage');
    if (!page) return;
    const get = id => document.getElementById(id);
    const filters = [...page.querySelectorAll('[data-filter]')];
    const frames = [...page.querySelectorAll('.pb-frame')];
    filters.forEach(button => button.addEventListener('click', () => {
        filters.forEach(item => {
            const active = item === button;
            item.classList.toggle('active', active);
            item.setAttribute('aria-pressed', String(active));
        });
        frames.forEach(frame => frame.hidden = button.dataset.filter !== 'Semua' && frame.dataset.category !== button.dataset.filter);
        get('pbEmpty').hidden = frames.some(frame => !frame.hidden);
    }));
    const dialog = get('pbEditor');
    const canvas = get('pbCanvas');
    const ctx = canvas.getContext('2d');
    let photos = Array(4).fill(null), logo = null;
    let photoVersion = [0,0,0,0], logoVersion = 0;
    const slots = [...dialog.querySelectorAll("[data-photo-slot]")];
    const logoInput = get("pbLogo");
    let pending = 0;
    function syncSlots() {
        const n = Number(get("pbLayout").value);
        slots.forEach((slot,i) => {
            slot.hidden = i >= n;
            slot.querySelector("[data-remove]").disabled = !photos[i];
        });
        get("pbRemoveLogo").disabled = !logo;
        get("pbSave").disabled = pending > 0;
    }
    const themes = {floral:'#f5e3d7',graduation:'#253b66',birthday:'#f8cbdc',corporate:'#e6d8c7',friends:'#d9eaff'};
    function cover(img,x,y,w,h) {
        const scale = Math.max(w/img.naturalWidth,h/img.naturalHeight);
        const sw = w/scale, sh = h/scale;
        ctx.drawImage(img,(img.naturalWidth-sw)/2,(img.naturalHeight-sh)/2,sw,sh,x,y,w,h);
    }
    function draw() {
        const color = get('pbColor').value;
        const n = Number(get('pbLayout').value);
        const decor = get('pbDecor').value;
        ctx.fillStyle = color;
        ctx.fillRect(0,0,600,1000);
        const cols = n === 4 ? 2 : 1, rows = n === 4 ? 2 : n;
        const gap = 22, w = (500-gap*(cols-1))/cols, h = (725-gap*(rows-1))/rows;
        for (let i=0;i<n;i++) {
            const x = 50+(i%cols)*(w+gap), y = 65+Math.floor(i/cols)*(h+gap);
            ctx.fillStyle = '#ffffff'; ctx.fillRect(x-7,y-7,w+14,h+14);
            if (photos[i]) cover(photos[i],x,y,w,h);
            else {
                ctx.fillStyle = '#e8edf3'; ctx.fillRect(x,y,w,h);
                ctx.fillStyle = '#54657c'; ctx.font = '24px Arial'; ctx.textAlign='center';
                ctx.fillText(`Foto ${i+1}`,x+w/2,y+h/2);
            }
        }
        const rgb = color.slice(1).match(/../g).map(x=>parseInt(x,16));
        ctx.fillStyle = (rgb[0]*.299+rgb[1]*.587+rgb[2]*.114)<135 ? '#fff' : '#102c59';
        ctx.textAlign='center'; ctx.font='bold 34px Georgia';
        ctx.fillText(get('pbText').value || 'Momen Spesial',300,863,530);
        ctx.font='25px Georgia'; ctx.fillText(decor,30,45); ctx.fillText(decor,570,45); ctx.fillText(decor,30,972); ctx.fillText(decor,570,972);
        if (logo) {
            const scale=Math.min(150/logo.naturalWidth,75/logo.naturalHeight);
            const w=logo.naturalWidth*scale,h=logo.naturalHeight*scale;
            ctx.drawImage(logo,300-w/2,885,w,h);
        } else { ctx.font='20px Arial'; ctx.fillText('SatuMasa Photobooth',300,925); }
    }
    function load(file) {
        return new Promise(resolve => {
            const img = new Image();
            const url = URL.createObjectURL(file);
            img.onload = () => { URL.revokeObjectURL(url); resolve(img); };
            img.onerror = () => { URL.revokeObjectURL(url); resolve(null); };
            img.src=url;
        });
    }
    function open(frame) {
        if (frame) {
            get('pbText').value=frame.dataset.title;
            get('pbColor').value=themes[frame.dataset.frame] || '#d9eaff';
            get('pbOriginal').src=frame.querySelector('img').src;
            get('pbOriginal').hidden=false;
            get('pbDecor').value=frame.dataset.frame==='graduation'?'✦':frame.dataset.frame==='floral'?'❀':'♡';
        } else get('pbOriginal').hidden=true;
        draw(); if (!dialog.open) dialog.showModal();
    }
    frames.forEach(frame=>frame.addEventListener('click',()=>open(frame)));
    get('pbCustom').addEventListener('click',()=>open());
    get('pbClose').addEventListener('click',()=>dialog.close());
    ['pbText','pbColor','pbLayout','pbDecor'].forEach(id=>get(id).addEventListener('input',()=>{syncSlots();draw();}));
    slots.forEach((slot,i) => {
        const input = slot.querySelector('input');
        const status = slot.querySelector('[data-status]');
        input.addEventListener('change', async () => {
            const file = input.files[0];
            if (!file) return;
            const version = ++photoVersion[i];
            pending++; syncSlots();
            const loaded = await load(file);
            pending--;
            if (version === photoVersion[i]) {
                if (loaded) { photos[i] = loaded; status.textContent = file.name; }
                else { status.textContent = 'Gambar gagal dibuka. Foto sebelumnya dipertahankan.'; }
                input.value = '';
            }
            syncSlots(); draw();
        });
        slot.querySelector('[data-remove]').addEventListener('click', () => {
            photoVersion[i]++; photos[i] = null; input.value = '';
            status.textContent = 'Belum ada foto'; syncSlots(); draw();
        });
    });
    logoInput.addEventListener('change', async () => {
        const file = logoInput.files[0];
        if (!file) return;
        const version = ++logoVersion;
        pending++; syncSlots();
        const loaded = await load(file);
        pending--;
        if (version === logoVersion) {
            if (loaded) { logo = loaded; get('pbLogoStatus').textContent = file.name; }
            else get('pbLogoStatus').textContent = 'Logo gagal dibuka. Logo sebelumnya dipertahankan.';
            logoInput.value = '';
        }
        syncSlots(); draw();
    });
    get('pbRemoveLogo').addEventListener('click', () => {
        logoVersion++; logo = null; logoInput.value = '';
        get('pbLogoStatus').textContent = 'Belum ada logo'; syncSlots(); draw();
    });
    get('pbResetPhotos').addEventListener('click', () => {
        slots.forEach((slot,i) => {
            photoVersion[i]++; photos[i] = null;
            slot.querySelector('input').value = '';
            slot.querySelector('[data-status]').textContent = 'Belum ada foto';
        });
        logoVersion++; logo = null; logoInput.value = '';
        get('pbLogoStatus').textContent = 'Belum ada logo'; syncSlots(); draw();
    });
    get('pbSave').addEventListener('click',()=>{
        draw(); canvas.toBlob(blob=>{
            if (!blob) return;
            const url=URL.createObjectURL(blob), a=document.createElement('a');
            a.href=url; a.download='satumasa-photobooth-custom.png'; a.click();
            setTimeout(()=>URL.revokeObjectURL(url),1000);
        },'image/png');
    });
    syncSlots(); draw();
})();
