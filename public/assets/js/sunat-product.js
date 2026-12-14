(function($){
 'use strict'; if(!$ || !$.fn.select2) return;
 const init = el => {
   if (!el || el.dataset.sunatReady) return;
   el.dataset.sunatReady='1'; const field=$(el); const label=el.closest('div')?.parentElement?.parentElement?.querySelector('label'); if(label && !el.closest('#sunat-assignment-page'))label.htmlFor=el.id; if(field.data('select2'))field.select2('destroy');
   const modal=el.closest('.modal, [role="dialog"], dialog');
   const serviceOptional = el.dataset.sunatOptional==='1' && el.form?.id==='form-servicio';
   const clearChoice = '__clear_sunat_code__';
   field.select2({theme:'perfil-select',width:'100%',placeholder:'Buscar código o descripción...',allowClear:el.dataset.sunatOptional==='1' && !serviceOptional,minimumInputLength:serviceOptional?0:2,language:{inputTooShort:args=>`Ingresa al menos ${args.minimum} caracteres para buscar.`,noResults:()=> 'No se encontraron registros.',searching:()=> 'Buscando…',loadingMore:()=> 'Cargando más resultados…',errorLoading:()=> 'No se pudieron cargar los resultados.'},...(modal?{dropdownParent:$(modal)}:{}),ajax:{url:'/Clinica_Saas/api/sunat-productos',dataType:'json',delay:250,data:p=>({q:p.term||'',page:p.page||1}),processResults:data=>data,cache:true,...(serviceOptional?{transport:(params,success,failure)=>{if((params.data.q||'').trim().length<2){success({results:[{id:clearChoice,text:'Sin código SUNAT'}],pagination:{more:false}});return {abort(){}};}const request=$.ajax(params);request.then(success);request.fail(failure);return request;}}:{})}});
   if(serviceOptional) field.on('select2:selecting.sunatOptional',event=>{if(event.params.args.data.id!==clearChoice)return;event.preventDefault();field.val('').trigger('change');field.select2('close');});
   el.form?.addEventListener('reset',()=>setTimeout(()=>field.trigger('change.select2'),0));
 };
 window.ClinicaSunatProduct = {init};
 document.querySelectorAll('select[data-sunat-product]:not([data-sunat-ready])').forEach(init);
})(window.jQuery);
