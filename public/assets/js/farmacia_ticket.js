function stamp(){
 const el=document.getElementById('print-date');
 if(!el)return;
 const parts=new Intl.DateTimeFormat('es-PE',{timeZone:'America/Lima',day:'2-digit',month:'2-digit',year:'numeric',hour:'2-digit',minute:'2-digit',second:'2-digit',hourCycle:'h23'}).formatToParts(new Date());
 const p=Object.fromEntries(parts.map(x=>[x.type,x.value]));
 el.textContent=`${p.day}/${p.month}/${p.year} ${p.hour}:${p.minute}:${p.second}`;
}
stamp();window.addEventListener('beforeprint',stamp);
