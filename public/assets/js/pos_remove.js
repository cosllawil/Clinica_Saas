'use strict';
(()=>{
 const $=id=>document.getElementById(id),modal=$('fp-remove-modal'),content=$('fp-remove-content');
 if(!modal||!content)return;
 let pending=null,focus=null;
 const title=$('fp-remove-title'),description=$('fp-remove-description'),note=$('fp-remove-note'),label=$('fp-remove-label'),cancelLabel=$('fp-remove-cancel-label');
 const original={title:title.textContent,description:description.textContent,note:note.textContent,label:label.textContent,cancel:'Cancelar'};
 function configure(options=original){title.textContent=options.title;description.textContent=options.description;if(options.productName){const product=document.createElement('strong');product.className='block mt-4';product.textContent=options.productName;description.appendChild(product);}note.textContent=options.note;label.textContent=options.label;cancelLabel.textContent=options.cancel||'Volver';}
 function close(){pending=null;modal.classList.add('hidden','opacity-0');modal.classList.remove('flex');content.classList.add('scale-95','opacity-0');content.classList.remove('scale-100','opacity-100');if(focus?.isConnected)focus.focus();}
 function open(fn,blocked,options=original){if(pending||blocked())return;configure(options);pending={fn,blocked};focus=document.activeElement;modal.classList.remove('hidden','opacity-0');modal.classList.add('flex');content.classList.remove('scale-95','opacity-0');content.classList.add('scale-100','opacity-100');$('fp-remove-cancel').focus();}
 $('fp-remove-cancel').addEventListener('click',close);
 $('fp-remove-confirm').addEventListener('click',()=>{const target=pending;close();if(target&&!target.blocked())target.fn();});
 modal.addEventListener('click',e=>{if(e.target===modal)close();});
 modal.addEventListener('keydown',e=>{if(e.key==='Escape'){e.preventDefault();close();}if(e.key==='Tab'){e.preventDefault();(document.activeElement===$('fp-remove-cancel')?$('fp-remove-confirm'):$('fp-remove-cancel')).focus();}});
 window.PosRemove={confirmDelete(fn,blocked=()=>false,options){
 const name=String(options?.productName??'').trim();
 if(options && Object.prototype.hasOwnProperty.call(options,'productName')){
  open(fn,blocked,{...original,productName:name});
 }else open(fn,blocked,options);
 },confirmReset(action,isCaja,fn,blocked=()=>false){
 const noun=isCaja?'cobro':'venta',article=isCaja?'el':'la';
 const fresh=action==='new',next=isCaja?'Nuevo cobro':'Nueva venta';
 open(fn,blocked,{title:fresh?`¿Iniciar ${isCaja?'un nuevo cobro':'una nueva venta'}?`:`¿Cancelar ${article} ${noun}?`,description:fresh?`Se iniciará ${isCaja?'un nuevo cobro':'una nueva venta'} y se limpiarán los datos ingresados.`:`Se descartarán los datos de ${article} ${noun} actual sin registrar la operación.`,note:fresh?'Se limpiarán el paciente, los conceptos y los datos de pago. Los registros ya guardados no se modificarán.':'Los datos ingresados se perderán. Esta acción no anula operaciones ya registradas.',label:fresh?next:`Cancelar ${noun}`,cancel:'Volver'});
 },button(fn,blocked=()=>false){const b=document.createElement('button');b.type='button';b.className='fp-action fp-action-remove';b.textContent='Retirar';b.disabled=blocked();
const ns='http://www.w3.org/2000/svg',icon=document.createElementNS(ns,'svg');for(const [k,v] of Object.entries({viewBox:'0 0 24 24',width:'16',height:'16',fill:'none',stroke:'currentColor','stroke-width':'2','stroke-linecap':'round','stroke-linejoin':'round','aria-hidden':'true'}))icon.setAttribute(k,v);for(const d of ['M3 6h18','M19 6v14a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V6','M8 6V3h8v3','M10 10v7','M14 10v7']){const path=document.createElementNS(ns,'path');path.setAttribute('d',d);icon.append(path);}b.prepend(icon);
 b.onclick=()=>open(fn,blocked);return b;}};
})();
