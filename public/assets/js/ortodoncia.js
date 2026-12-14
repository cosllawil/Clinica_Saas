(function initOrtodoncia() {
  const dropzone = document.getElementById("orto-dropzone");
  const fileInput = document.getElementById("orto-file-input");
  const previewContainer = document.getElementById("orto-preview-container");

  if (!dropzone || !fileInput || !previewContainer) return;

  const cfg=JSON.parse(document.getElementById('atencion-config-data')?.dataset.config || '{}');
  const readOnly=Boolean(cfg.isReadOnly);
  window.ortodonciaFiles = [];
  window.ortodonciaSaved = [...(cfg.especializados?.ortodoncia?.fotos || [])];
  fileInput.disabled=readOnly;
  for(const uri of window.ortodonciaSaved) renderPreview(uri,()=>{const i=window.ortodonciaSaved.indexOf(uri);if(i>=0)window.ortodonciaSaved.splice(i,1);});

  ["dragenter", "dragover", "dragleave", "drop"].forEach((eventName) => {
    dropzone.addEventListener(eventName, preventDefaults, false);
  });

  function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
  }

  ["dragenter", "dragover"].forEach((eventName) => {
    dropzone.addEventListener(eventName, highlight, false);
  });

  ["dragleave", "drop"].forEach((eventName) => {
    dropzone.addEventListener(eventName, unhighlight, false);
  });

  function highlight(e) {
    dropzone.classList.add("border-blue-500", "bg-blue-100");
    dropzone.classList.remove("border-blue-300", "bg-slate-50");
  }

  function unhighlight(e) {
    dropzone.classList.remove("border-blue-500", "bg-blue-100");
    dropzone.classList.add("border-blue-300", "bg-slate-50");
  }

  dropzone.addEventListener("drop", handleDrop, false);

  function handleDrop(e) {
    const dt = e.dataTransfer;
    const files = dt.files;
    handleFiles(files);
  }

  fileInput.addEventListener("change", function () {
    handleFiles(this.files);

    this.value = "";
  });

  function handleFiles(files) {
    if(readOnly)return;
    [...files].forEach((file) => {
      if(window.ortodonciaFiles.length+window.ortodonciaSaved.length>=6){alert("Máximo 6 fotografías.");return;}
      if (!['image/jpeg','image/png','image/webp'].includes(file.type)) {
        alert(`El archivo ${file.name} no es una imagen válida.`);
        return;
      }

      if (file.size > 2 * 1024 * 1024) {
        alert(
          `El archivo ${file.name} es demasiado grande. El máximo permitido es 2MB.`,
        );
        return;
      }

      window.ortodonciaFiles.push(file);
      previewFile(file);
    });
  }

  function previewFile(file) {
    const reader = new FileReader();
    reader.readAsDataURL(file);
    reader.onload = function () {renderPreview(reader.result,()=>{const i=window.ortodonciaFiles.indexOf(file);if(i>=0)window.ortodonciaFiles.splice(i,1);});};
  }
  function renderPreview(uri,remove){
      const div = document.createElement("div");
      div.className =
        "relative group rounded-lg overflow-hidden border border-slate-200 aspect-square bg-slate-100 flex items-center justify-center shadow-sm";

      const img = document.createElement("img");
      img.src = uri;
      img.className =
        "object-cover w-full h-full transform transition-transform group-hover:scale-105";

      const btnDelete = document.createElement("button");
      btnDelete.className =
        "absolute top-1.5 right-1.5 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity shadow-md hover:bg-red-600";
      btnDelete.innerHTML =
        '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';
      btnDelete.title = "Eliminar foto";

      btnDelete.onclick = function (e) {
        e.preventDefault();

        if(readOnly)return;
        remove();

        div.style.opacity = "0";
        setTimeout(() => div.remove(), 200);
      };

      div.appendChild(img);
      if(!readOnly)div.appendChild(btnDelete);
      previewContainer.appendChild(div);
  }
})();
