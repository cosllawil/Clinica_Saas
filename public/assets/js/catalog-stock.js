(()=>{'use strict';
 function create(value, minimum=null, display=null, reference=false){
  if(value===null||value===undefined||value===''||!Number.isFinite(Number(value)))return document.createTextNode(display??'—');
  const n=Number(value), limit=minimum!==null&&minimum!==undefined&&minimum!==''&&Number.isFinite(Number(minimum))?Math.max(0,Number(minimum)):1;
  const span=document.createElement('span');
  span.className='badge catalog-stock '+(n<=0?'stock-zero':reference?'stock-reference':n<=limit?'stock-one':'stock-many');
  span.textContent=display??String(n);return span;
 }
 window.CatalogStock=Object.freeze({create});
})();
