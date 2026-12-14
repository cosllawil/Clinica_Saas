'use strict';
window.RecipePdfViewer=(()=>{
 const jobs=new WeakMap();
 function clear(container){const j=jobs.get(container);if(!j)return;if(j.panel){j.panel.style.maxWidth=j.oldWidth;j.panel.style.height=j.oldHeight;}if(j.oldOverflow!==undefined)container.style.overflow=j.oldOverflow;j.abort.abort();if(j.url)URL.revokeObjectURL(j.url);jobs.delete(container);}
 async function open(container,loading,print,url,title,format,options={}){
  clear(container);const job={abort:new AbortController(),url:null,frame:null,ready:false};jobs.set(container,job);
  if(format==='ticket'){const panel=container.closest('#ticket-modal')?.firstElementChild;if(panel){job.panel=panel;job.oldWidth=panel.style.maxWidth;job.oldHeight=panel.style.height;panel.style.maxWidth='min(640px, calc(100vw - 32px))';panel.style.height='min(94dvh, 1000px)';}}
  const current=()=>jobs.get(container)===job;
  container.replaceChildren();loading.classList.toggle('hidden',options.showLoading===false);loading.classList.toggle('flex',options.showLoading!==false);print.disabled=true;print.title="Imprimir documento";
  try{
   const response=await fetch(url,{signal:job.abort.signal,credentials:'same-origin',cache:'no-store'});
   if(!response.ok||!response.headers.get('content-type')?.startsWith('application/pdf'))throw Error('PDF');
   const blob=await response.blob();if(await blob.slice(0,5).text()!=='%PDF-')throw Error('PDF');if(!current())return;
   job.url=URL.createObjectURL(blob);const frame=document.createElement('iframe');frame.title=title+' — visor PDF';frame.style.cssText='display:block;width:100%;height:100%;border:0';job.frame=frame;
   // Citas: recortar únicamente la barra inferior del visor PDF nativo.
   // Todos los accesos al ticket utilizan este mismo visor.
   if(format==='ticket' && title==='Ticket de cita'){
    const probe=document.createElement('div');
    probe.style.cssText='position:absolute;visibility:hidden;width:100px;height:100px;overflow:scroll;pointer-events:none';
    document.body.appendChild(probe);
    const size=probe.offsetHeight-probe.clientHeight;
    probe.remove();
    job.oldOverflow=container.style.overflow;
    container.style.overflow='hidden';
    frame.style.height=`calc(100% + ${size}px)`;
    frame.style.flexShrink='0';
   }
   frame.addEventListener('load',()=>{if(!current())return;job.ready=true;print.disabled=false;},{once:true});frame.src=job.url+'#page=1&toolbar=1&navpanes=0'+(['ticket','afiliacion','a4'].includes(format)?'&zoom=100':'&view=FitH');container.replaceChildren(frame);
  }catch(e){if(!current()||e.name==='AbortError')return;if(options.onError){options.onError();return;}const message=document.createElement('p');message.className='text-white text-center p-6';message.textContent='No se pudo generar el documento PDF. Revise la configuración del servidor.';container.replaceChildren(message);}
  finally{if(current()){loading.classList.add('hidden');loading.classList.remove('flex');}}
 }
 // Imprimir exclusivamente el PDF del iframe, desde el clic del usuario.
 // No abrir pestañas ni imprimir la ventana principal.
 function print(container){
  const job=jobs.get(container);if(!job)return false;
  if(!job.ready||!job.frame?.isConnected)return true;
  try{const target=job.frame.contentWindow;if(!target)throw Error('Visor no disponible');target.focus();target.print();}
  catch(error){window.alert('El navegador no permite iniciar la impresión desde este botón. Use el icono de impresora de la barra del visor PDF, sin salir del modal.');}
  return true;
 }
 function active(container){return jobs.has(container);}
 function configureFormat(chooser, isRecipe, pageFormat='a5'){
  const button=chooser.querySelector('[data-page-format]') || chooser.querySelector('[data-receta-format="a4"], [data-receta-format="a5"]');
  if(!button)return;
  const format=pageFormat==='a4'?'a4':'a5';
  button.dataset.recetaFormat=format;
  const label=button.querySelector('[data-page-format-label]');
  if(label)label.textContent='Imprimir '+format.toUpperCase();
  else {const icon=button.querySelector('svg,i');button.replaceChildren(...(icon?[icon]:[]),document.createTextNode(' Imprimir '+format.toUpperCase()));}
 }
 return {open,clear,print,active,configureFormat};
})();
