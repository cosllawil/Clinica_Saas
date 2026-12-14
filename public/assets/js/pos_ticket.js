"use strict";
(() => {
 const $=id=>document.getElementById(id);
 let generation=0;
 function preview(path,token,title,format,key, directUrl=null){
  const modal=$('ticket-modal'),container=$('ticket-content-container'),loading=$('ticket-loading'),print=$('btn-print-ticket');
  if(!modal||!container||!loading||!print)return;
  const current=++generation,isPagedDocument=format!=='ticket',panel=modal.firstElementChild;
  panel.classList.toggle('max-w-4xl',isPagedDocument);panel.classList.toggle('max-w-[460px]',!isPagedDocument);
  const previewTitle=isPagedDocument?title+' - '+format.toUpperCase():title;
  modal.querySelector('h3').textContent=previewTitle;
  modal.classList.remove('hidden','opacity-0');modal.classList.add('flex','opacity-100');container.replaceChildren();loading.classList.remove('hidden');print.disabled=true;
  {
   print.title='Abrir PDF para imprimir desde el visor';
   window.RecipePdfViewer.open(container,loading,print,directUrl ?? (path+'?'+new URLSearchParams({[key]:token,formato:format,pdf:'1'})),previewTitle,format,directUrl ? {showLoading:false,onError:()=>{close();window.ClinicaValidation?.show('Validación','No se pudo generar el documento PDF.',null,'error');}} : undefined);
   print.onclick=()=>{if(!print.disabled)window.RecipePdfViewer.print(container);};
   const onEscape=e=>{if(e.key==='Escape')close();};
   const close=()=>{document.removeEventListener('keydown',onEscape);generation++;window.RecipePdfViewer.clear(container);modal.classList.add('hidden','opacity-0');modal.classList.remove('flex','opacity-100');container.replaceChildren();print.disabled=true;};
   modal.querySelectorAll('.btn-close-ticket').forEach(b=>b.onclick=close);modal.onclick=e=>{if(e.target===modal)close();};document.addEventListener('keydown',onEscape);modal.querySelector('.btn-close-ticket')?.focus();return;
  }

 }
 window.PosTicket={previewUrl(url,title,format='a4'){preview(null,null,title,format,'token',url);},open(path,token,title,key='token',pageFormat='a5'){
  const chooser=$('receta-format-modal');if(!chooser)return;
  window.RecipePdfViewer.configureFormat(chooser,/\/(?:recetas-medicas|farmacia\/recetas)\/ticket$/.test(path),pageFormat);
  const previous=document.activeElement;
  const close=()=>{chooser.classList.remove('is-visible');document.removeEventListener('keydown',keys,true);previous?.focus();};
  const keys=e=>{if(e.key==='Escape'){e.preventDefault();e.stopImmediatePropagation();close();}else if(e.key==='Tab'){const buttons=[...chooser.querySelectorAll('button')],index=buttons.indexOf(document.activeElement);e.preventDefault();e.stopImmediatePropagation();buttons[(index+(e.shiftKey?-1:1)+buttons.length)%buttons.length].focus();}};
  chooser.querySelectorAll('[data-receta-format]').forEach(b=>b.onclick=()=>{close();preview(path,token,title,b.dataset.recetaFormat,key);});
  chooser.querySelector('#receta-format-cancel').onclick=close;
  chooser.onclick=e=>{if(e.target===chooser)close();};
  document.addEventListener('keydown',keys,true);chooser.classList.add('is-visible');chooser.querySelector('[data-receta-format]')?.focus();
 }};
})();
