/* BS Date Picker - Nepali date conversion & calendar widget */
(function(){
const BS_MONTHS = ['Baisakh','Jestha','Ashad','Shrawan','Bhadra','Ashwin','Kartik','Mangsir','Poush','Magh','Falgun','Chaitra'];
const BS_DAYS = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
const BS_MAP = window._BS_DATA;
const REF_AD = new Date(1943,3,14);
const REF_BS_YY = 2000, REF_BS_MM = 0, REF_BS_DD = 1;

let pickerOpen = null;

function bsMonthDays(yy, mm) {
    if(!BS_MAP||!BS_MAP[yy]) return 30;
    return BS_MAP[yy][mm]||30;
}

function adToBsDate(ad) {
    if(!BS_MAP) return null;
    let d = new Date(ad.getFullYear(),ad.getMonth(),ad.getDate());
    let diff = Math.round((d-REF_AD)/(86400000));
    let by=REF_BS_YY, bm=REF_BS_MM, bd=REF_BS_DD;
    while(diff>0){
        let mdays = bsMonthDays(by,bm);
        let remain = mdays-bd+1;
        if(diff<remain){bd+=diff; diff=0;}
        else{bd=1; diff-=remain; bm++; if(bm>11){bm=0; by++;}}
    }
    while(diff<0){
        bm--; if(bm<0){bm=11; by--;}
        let mdays = bsMonthDays(by,bm);
        bd += mdays; diff++;
    }
    return {year:by, month:bm, day:bd, monthName:BS_MONTHS[bm], dayName:BS_DAYS[d.getDay()]};
}

function bsToAd(by, bm, bd) {
    if(!BS_MAP) return null;
    let ad = new Date(REF_AD);
    let cy=REF_BS_YY, cm=REF_BS_MM, cd=REF_BS_DD;
    while(cy<by||(cy==by&&cm<bm)||(cy==by&&cm==bm&&cd<bd)){
        cd++;
        let mdays = bsMonthDays(cy,cm);
        if(cd>mdays){cd=1; cm++; if(cm>11){cm=0; cy++;}}
    }
    ad.setDate(ad.getDate()+(cd-REF_BS_DD));
    return ad;
}

function renderPicker(input, container) {
    let now = new Date();
    let bs = adToBsDate(now)||{year:2080,month:0,day:1};
    let cy=bs.year, cm=bs.month;

    function redraw(){
        let firstDow = new Date(bsToAd(cy,cm,1)).getDay();
        let days = bsMonthDays(cy,cm);
        let html='<div class="bs-picker-header"><button class="bs-picker-nav" data-action="prev">&laquo;</button><span class="bs-picker-ym">'+BS_MONTHS[cm]+' '+cy+'</span><button class="bs-picker-nav" data-action="next">&raquo;</button></div>';
        html+='<table class="bs-picker-table"><tr>'+BS_DAYS.map(d=>'<th>'+d+'</th>').join('')+'</tr>';
        let d=1;
        for(let r=0; r<6; r++){
            html+='<tr>';
            for(let c=0; c<7; c++){
                if((r==0&&c<firstDow)||d>days){html+='<td></td>';}
                else{
                    let sel = input._bsValue&&input._bsValue.day===d&&input._bsValue.month===cm&&input._bsValue.year===cy?' class="selected"':'';
                    html+='<td data-day="'+d+'"'+sel+'>'+d+'</td>';
                    d++;
                }
            }
            html+='</tr>';
            if(d>days) break;
        }
        html+='</table>';
        container.innerHTML=html;
    }

    container.addEventListener('click',function(e){
        let td=e.target.closest('td[data-day]');
        if(td){
            let day=parseInt(td.dataset.day);
            let bsVal={year:cy,month:cm,day:day,monthName:BS_MONTHS[cm],dayName:BS_DAYS[new Date(bsToAd(cy,cm,day)).getDay()]};
            input._bsValue=bsVal;
            let ad = bsToAd(cy,cm,day);
            if(ad && input.type==='date'){
                input.value = ad.getFullYear()+'-'+String(ad.getMonth()+1).padStart(2,'0')+String(ad.getDate()).padStart(2,'0');
            }
            let bsDisplay = input.closest('[data-bs-picker]')?.querySelector('.bs-display');
            if(bsDisplay) bsDisplay.textContent = bsVal.dayName+', '+bsVal.monthName+' '+bsVal.day+', '+bsVal.year;
            container.style.display='none';
            pickerOpen=null;
            input.dispatchEvent(new Event('change',{bubbles:true}));
            return;
        }
        let btn=e.target.closest('.bs-picker-nav');
        if(btn){
            if(btn.dataset.action==='prev'){cm--; if(cm<0){cm=11; cy--;}}
            else{cm++; if(cm>11){cm=0; cy++;}}
            redraw();
        }
    });
    redraw();
}

function initPicker(el){
    let wrap = document.createElement('div');
    wrap.style.position='relative';
    el.parentNode.insertBefore(wrap,el);
    wrap.appendChild(el);

    let bsDisplay = document.createElement('small');
    bsDisplay.className='bs-display text-muted ms-2';
    bsDisplay.style.cssText='cursor:pointer;white-space:nowrap;';
    let icon = document.createElement('i');
    icon.className='fas fa-calendar-alt me-1';
    bsDisplay.appendChild(icon);
    let span = document.createElement('span');
    span.textContent='BS';
    bsDisplay.appendChild(span);
    wrap.appendChild(bsDisplay);

    let container = document.createElement('div');
    container.className='bs-picker-dropdown';
    container.style.cssText='display:none;position:absolute;top:100%;left:0;z-index:9999;background:#fff;border:1px solid #ccc;border-radius:8px;box-shadow:0 4px 16px rgba(0,0,0,.15);padding:10px;width:260px;font-size:.8rem;';
    wrap.appendChild(container);

    el.addEventListener('focus',function(){
        container.style.display='block';
        if(pickerOpen&&pickerOpen!==container) pickerOpen.style.display='none';
        pickerOpen=container;
        renderPicker(el,container);
    });

    bsDisplay.addEventListener('click',function(){
        container.style.display=container.style.display==='none'?'block':'none';
        if(container.style.display==='block'){
            if(pickerOpen&&pickerOpen!==container) pickerOpen.style.display='none';
            pickerOpen=container;
            renderPicker(el,container);
        }
    });

    document.addEventListener('click',function(e){
        if(!wrap.contains(e.target)){container.style.display='none'; pickerOpen=null;}
    });
}

document.addEventListener('DOMContentLoaded',function(){
    document.querySelectorAll('[data-bs-picker]').forEach(initPicker);
    if(typeof BS_MAP!=='undefined'&&BS_MAP){
        let els = document.querySelectorAll('[data-bs-date]');
        els.forEach(function(el){
            let adVal = el.dataset.bsDate;
            if(adVal){
                let parts = adVal.split('-');
                if(parts.length===3){
                    let d = new Date(parseInt(parts[0]),parseInt(parts[1])-1,parseInt(parts[2]));
                    let bs = adToBsDate(d);
                    if(bs) el.textContent = bs.dayName+', '+bs.monthName+' '+bs.day+', '+bs.year;
                }
            }
        });
    }
});
window.adToBsDate = adToBsDate;
window.bsToAd = bsToAd;
})();
