const iconStylesheet = document.createElement('link');
iconStylesheet.rel = 'stylesheet';
iconStylesheet.href = '/Clinica_Saas/public/assets/css/wizard-icons.css?v=2';
document.head.appendChild(iconStylesheet);
document.querySelectorAll('.auth-form input, .auth-form select').forEach((control) => {
    control.autocomplete = control.type === 'password' ? 'new-password' : 'off';
});
document.querySelectorAll('input[name="nombres"], input[name="apellidos"]').forEach((input) => {
    input.pattern = '[A-Za-zÁÉÍÓÚáéíóúÑñÜü ]+';
    input.addEventListener('input', () => {
        input.value = input.value
            .replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñÜü ]/g, '')
            .toLocaleLowerCase('es-PE')
            .replace(/(^|\s)([a-záéíóúñü])/g, (_, separator, letter) => `${separator}${letter.toLocaleUpperCase('es-PE')}`);
    });
});
document.querySelectorAll('input[name="razon_social"], input[name="nombre_comercial"], input[name="direccion"]').forEach((input) => {
    input.addEventListener('input', () => {
        input.value = input.value
            .toLocaleLowerCase('es-PE')
            .replace(/(^|\s)(\p{L})/gu, (_, separator, letter) => `${separator}${letter.toLocaleUpperCase('es-PE')}`);
    });
});

let rucLookupTimer;
let rucLookupController;

const buildRucAddress = (data) => {
    const street = [data.desc_tipvia, data.ddp_nomvia, data.ddp_numer1]
        .map((value) => String(value || '').trim())
        .filter((value) => value && value !== '-')
        .join(' ');
    const zone = [data.desc_tipzon, data.ddp_nomzon]
        .map((value) => String(value || '').trim())
        .filter((value) => value && value !== '-')
        .join(' ');
    return [street, zone, data.desc_dist, data.desc_prov, data.desc_dep]
        .map((value) => String(value || '').trim())
        .filter((value) => value && value !== '-')
        .join(', ');
};

const lookupRuc = async (ruc) => {
    rucLookupController?.abort();
    rucLookupController = new AbortController();
    const wizardCard = document.querySelector('.wizard-card');
    let lookupOverlay = wizardCard?.querySelector('.ruc-lookup-overlay');
    if (!lookupOverlay && wizardCard) {
        lookupOverlay = document.createElement('div');
        lookupOverlay.className = 'ruc-lookup-overlay';
        lookupOverlay.innerHTML = '<div class="ruc-lookup-card" role="status"><span class="ruc-lookup-spinner" aria-hidden="true"></span><span>Buscando RUC...</span></div>';
        wizardCard.appendChild(lookupOverlay);
    }
    try {
        const response = await fetch('/Clinica_Saas/api/consulta-ruc', {
            method: 'POST',
            signal: rucLookupController.signal,
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ ruc: ruc })
        });
        if (!response.ok) return;
        const jsonResponse = await response.json();
        if (!jsonResponse.success || !jsonResponse.data) return;
        const data = jsonResponse.data;
        if (data.ddp_numruc && String(data.ddp_numruc) !== ruc) return;
        const razonSocialInput = document.querySelector('input[name="ruc"]')?.form?.querySelector('input[name="razon_social"]');
        const direccionInput = document.querySelector('input[name="ruc"]')?.form?.querySelector('input[name="direccion"]');
        const nombreComercialInput = document.querySelector('input[name="ruc"]')?.form?.querySelector('input[name="nombre_comercial"]');
        if (!data.ddp_nombre) return;
        if (razonSocialInput) razonSocialInput.value = String(data.ddp_nombre).trim();
        if (direccionInput) {
            const address = buildRucAddress(data);
            if (address) direccionInput.value = address;
        }
        razonSocialInput?.dispatchEvent(new Event('input', { bubbles: true }));
        direccionInput?.dispatchEvent(new Event('input', { bubbles: true }));
        nombreComercialInput?.focus();
    } catch (error) {
        if (error.name !== 'AbortError') console.warn('No se pudo consultar el RUC', error);
    } finally {
        lookupOverlay?.remove();
    }
};

document.addEventListener('input', (event) => {
    const rucInput = event.target;
    if (!(rucInput instanceof HTMLInputElement) || rucInput.name !== 'ruc') return;
    const ruc = rucInput.value.replace(/\D/g, '').slice(0, 11);
    clearTimeout(rucLookupTimer);
    if (!ruc) {
        rucLookupController?.abort();
        rucInput.form?.querySelectorAll('input:not([type="hidden"])').forEach((input) => {
            if (input !== rucInput) input.value = '';
        });
        document.querySelector('.ruc-lookup-overlay')?.remove();
        return;
    }
    if (ruc.length !== 11) return;
    rucLookupTimer = setTimeout(() => lookupRuc(ruc), 350);
});
document.querySelectorAll('input[name="telefono"], input[name="clinica_telefono"]').forEach((input) => {
    input.inputMode = 'numeric';
    input.maxLength = 9;
    input.pattern = '\\d{9}';
    input.addEventListener('input', () => { input.value = input.value.replace(/\\D/g, '').slice(0, 9); });
});
document.addEventListener('input', (event) => {
    const input = event.target;
    if (input instanceof HTMLInputElement && (input.name === 'telefono' || input.name === 'clinica_telefono')) {
        input.value = input.value.replace(/\D/g, '').slice(0, 9);
    }
    if (input instanceof HTMLInputElement && input.name === 'ruc') {
        input.value = input.value.replace(/\D/g, '').slice(0, 11);
    }
    if (input instanceof HTMLInputElement && ['razon_social', 'nombre_comercial', 'direccion'].includes(input.name)) {
        input.value = input.value
            .replace(/[^\p{L} ]/gu, '')
            .toLocaleLowerCase('es-PE')
            .replace(/(^|\s)(\p{L})/gu, (_, separator, letter) => `${separator}${letter.toLocaleUpperCase('es-PE')}`);
    }
    if (input instanceof HTMLInputElement && ['razon_social', 'nombre_comercial'].includes(input.name)) {
        input.value = input.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñÜü ]/g, '');
    }
});
const hideStepImages = document.createElement('style');
hideStepImages.textContent = '.wizard-card .registration-image,.wizard-card .verification-image,.wizard-card .clinic-registration-image{display:none!important}.wizard-card .step-icon:has(.verification-image){display:none!important}';
document.head.appendChild(hideStepImages);
const loginSpacingStyles = document.createElement('style');
loginSpacingStyles.textContent = '.wizard-card .auth-form label{margin-bottom:21px!important}.wizard-card .auth-form label>input,.wizard-card .auth-form label>select{margin-top:7px!important}.wizard-card .clinic-fields{row-gap:21px!important;column-gap:12px!important}';
const step3ButtonSpacing = document.createElement('style');
step3ButtonSpacing.textContent = '.wizard-card .auth-form.step-3 .wizard-button-row{margin-top:20px!important}.wizard-card .auth-form.step-3 .wizard-button,.wizard-card .auth-form.step-3 .wizard-back{margin-top:0!important}';
document.head.appendChild(step3ButtonSpacing);
document.head.appendChild(loginSpacingStyles);
const firstStepLayoutStyles = document.createElement('style');
firstStepLayoutStyles.textContent = '.wizard-card .auth-form.step-1>.wizard-grid{display:grid!important;grid-template-columns:minmax(0,1fr) minmax(0,1fr)!important;gap:12px!important;width:100%!important}.wizard-card .auth-form.step-1>.wizard-grid>label{min-width:0!important;width:auto!important}.wizard-card .auth-form.step-1>.wizard-grid>label>input{min-width:0!important;width:100%!important}.wizard-card .auth-form.step-1>.wizard-grid:has(input[name="email"]){display:block!important}.wizard-card .auth-form.step-1>.wizard-grid:has(input[name="email"])>label{display:block!important;width:100%!important;margin-bottom:21px!important}.wizard-card .auth-form.step-1>.wizard-grid:has(input[name="email"])>label:last-child{margin-bottom:0!important}.wizard-card .auth-form.step-1>.wizard-grid:last-of-type>label{margin-bottom:0!important}@media(max-width:600px){.wizard-card .auth-form.step-1>.wizard-grid{grid-template-columns:minmax(0,1fr)!important}}';
document.head.appendChild(firstStepLayoutStyles);
const noScrollStyles = document.createElement('style');
noScrollStyles.textContent = 'html,body{height:100%;overflow:hidden!important}.wizard-shell{height:100dvh;min-height:100dvh;box-sizing:border-box;overflow:hidden!important;padding:18px 15px!important}.wizard-card{max-height:calc(100dvh - 36px);box-sizing:border-box;overflow:hidden!important}';
noScrollStyles.textContent += '@media(max-width:600px){html,body{overflow-y:auto!important}.wizard-shell{height:auto;min-height:100dvh;overflow:visible!important}.wizard-card{max-height:none;overflow:visible!important}}';
noScrollStyles.textContent += 'html,body,.wizard-shell,.wizard-card,.wizard-card .auth-form{overflow-x:hidden!important;max-width:100%!important}';
noScrollStyles.textContent += '.wizard-card:has(.auth-form.step-1),.wizard-card:has(.auth-form.step-2){max-height:none!important;overflow:visible!important;padding-bottom:12px!important}';
noScrollStyles.textContent += '.wizard-card:has(.auth-form.step-3){padding-bottom:12px!important}';
noScrollStyles.textContent += '.wizard-card:has(.auth-form.step-1)>.auth-form{transform:translateY(-22px)!important}';
noScrollStyles.textContent += 'body:has(.auth-form.step-1),.wizard-shell:has(.auth-form.step-1){height:auto!important;min-height:100dvh!important;overflow-y:auto!important;overflow-x:hidden!important}';

noScrollStyles.textContent += '.wizard-shell:has(.auth-form.step-1)>.wizard-card{transform:translateY(-4px)!important}';
noScrollStyles.textContent += '.wizard-card:has(.auth-form.step-3)>h1,.wizard-card:has(.auth-form.step-3)>.wizard-subtitle,.wizard-card:has(.auth-form.step-3)>.auth-form{transform:translateY(-10px)!important}';
noScrollStyles.textContent += '.wizard-shell{justify-content:flex-start!important;padding-top:24px!important}.wizard-shell>.wizard-card{transform:none!important}';
document.head.appendChild(noScrollStyles);

const cardPositionStyles = document.createElement('style');
cardPositionStyles.textContent = '.wizard-shell>.wizard-card{transform:translateY(12px)}';
document.head.appendChild(cardPositionStyles);
document.addEventListener('contextmenu', (event) => event.preventDefault());

const firstStepForm = document.querySelector('.auth-form.step-1');
if (firstStepForm) {
    const emailLabel = firstStepForm.querySelector('label:has(input[name="email"])');
    const phoneLabel = firstStepForm.querySelector('label:has(input[name="telefono"])');
    if (emailLabel && phoneLabel && emailLabel.parentElement === phoneLabel.parentElement && emailLabel.parentElement.classList.contains('wizard-grid')) {
        const groupedFields = emailLabel.parentElement;
        groupedFields.parentNode.insertBefore(emailLabel, groupedFields);
        groupedFields.parentNode.insertBefore(phoneLabel, emailLabel.nextSibling);
        if (!groupedFields.children.length) groupedFields.remove();
    }
    const firstStepFields = [...firstStepForm.querySelectorAll('input:not([type="hidden"])')];
    firstStepFields[0]?.focus();
}
const trialNoteStyles = document.createElement('style');
trialNoteStyles.textContent = '.wizard-card .trial-card-note{margin:10px 0 0;color:#63748e;font-size:12px;text-align:left}';
document.head.appendChild(trialNoteStyles);
const backButtonStyles = document.createElement('style');
backButtonStyles.textContent = '.wizard-back{background:#dc2626!important;color:#fff!important;border-color:#dc2626!important}.wizard-back:hover{background:#b91c1c!important;color:#fff!important}';
backButtonStyles.textContent += '.wizard-back{gap:10px}.wizard-back span{display:inline-block;font-family:inherit;font-size:22px;font-weight:600;line-height:1;vertical-align:-2px;transition:transform .2s ease}.wizard-back:hover span{transform:translateX(-6px)}.wizard-card input[name="verification_code"]{background:#fff url("/Clinica_Saas/public/assets/img/icon-email.svg") 15px center/22px no-repeat!important;padding-left:45px!important;text-align:center}.code-digits{display:flex;justify-content:center;gap:6px;margin-top:8px}.code-digit{width:46px!important;height:50px!important;padding:0!important;border:1px solid #dfe5ee!important;border-radius:8px!important;background:#fff!important;color:#193b68!important;text-align:center!important;font-size:20px!important;font-weight:500!important}.code-digit:focus{border-color:#1765c0!important;outline:2px solid rgba(23,101,192,.12)}.verification-actions{display:flex;justify-content:center;gap:10px;margin:4px 0 16px;color:#526783;font-size:13px;font-weight:400}.verification-actions a{color:#1765c0;font-weight:500;font-size:13px;text-decoration:none!important}.verification-actions a:hover{text-decoration:none!important}.verification-actions a[data-disabled="true"]{pointer-events:none;color:#8ca0bf}.verification-actions a.is-ready{cursor:pointer}';
document.head.appendChild(backButtonStyles);
const verificationLabelStyles = document.createElement('style');
verificationLabelStyles.textContent = '.wizard-card .step-2>label{text-align:center}.wizard-card .step-2>label>.code-digits{justify-content:center}';
document.head.appendChild(verificationLabelStyles);
const mailIconStyles = document.createElement('style');
mailIconStyles.textContent = '.wizard-card .step-icon{width:104px;height:104px;margin:24px auto 20px;display:grid;place-items:center;border-radius:50%;background:linear-gradient(145deg,#f4f9ff,#e4f0ff);border:14px solid #edf5ff;color:#1765c0;font-size:48px;line-height:1;box-shadow:0 0 0 1px #dbeaff,0 10px 24px rgba(23,101,192,.12)}.wizard-card .step-2>label{font-size:17px!important;font-weight:500!important}.wizard-card .step-2 h1{font-size:30px}.wizard-card .step-2 .wizard-subtitle{font-size:17px;margin-bottom:24px}.wizard-card .step-2 .wizard-subtitle strong{color:#1765c0;font-weight:700}.wizard-card .step-2 .code-digit{width:78px!important;height:70px!important;border-radius:12px!important;font-size:24px!important}.wizard-card .step-2 .code-digits{gap:12px;margin-top:10px}.wizard-card .step-2 .verification-actions{margin:28px 0 22px;padding:18px 20px;border:1px solid #e1ebf8;border-radius:14px;background:#f7faff;font-size:16px;gap:14px}.wizard-card .step-2 .verification-actions a{font-size:16px}.wizard-card .step-2 .wizard-back,.wizard-card .step-2 .wizard-button{height:52px!important;font-size:16px}.wizard-card .step-2 .wizard-back{background:#fff!important;color:#253c5d!important;border-color:#cfdbea!important}.wizard-card .step-2 .wizard-back:hover{background:#f5f9ff!important}';
document.head.appendChild(mailIconStyles);
const verificationImageStyles = document.createElement('style');
verificationImageStyles.textContent = '.wizard-card .verification-image{display:block;width:190px;height:125px;object-fit:contain;margin:-28px auto -18px}.wizard-card .step-icon:has(.verification-image){width:220px;height:135px;border:0;background:transparent;box-shadow:none;border-radius:0}';
verificationImageStyles.textContent += '.wizard-card .step-icon:has(.verification-image){background:transparent!important;border:0!important;box-shadow:none!important;margin:8px auto 24px!important}.wizard-card .verification-image{mix-blend-mode:multiply;margin:-18px auto 0}';
document.head.appendChild(verificationImageStyles);
const registrationImageStyles = document.createElement('style');
registrationImageStyles.textContent = '.wizard-card .registration-image{display:block;width:190px;height:125px;object-fit:contain;margin:-14px auto 4px;mix-blend-mode:multiply}.wizard-card .registration-image+h1{margin-top:0!important}';
document.head.appendChild(registrationImageStyles);
const clinicRegistrationImageStyles = document.createElement('style');
clinicRegistrationImageStyles.textContent = '.wizard-card .clinic-registration-image{display:block;width:190px;height:125px;object-fit:contain;margin:-14px auto 4px;mix-blend-mode:multiply}.wizard-card .clinic-registration-image+h1{margin-top:0!important}';
document.head.appendChild(clinicRegistrationImageStyles);
const clinicFieldsStyles = document.createElement('style');
clinicFieldsStyles.textContent = '.wizard-card .clinic-fields{display:grid;grid-template-columns:repeat(6,1fr);row-gap:21px;column-gap:12px;margin-top:4px}.wizard-card .clinic-fields label{grid-column:span 3;margin-bottom:0!important}.wizard-card .clinic-fields label:has(input[name="direccion"]){grid-column:1/-1}.wizard-card .clinic-fields label:has(select[name="tipo_establecimiento"]){grid-column:span 4}.wizard-card .clinic-fields label:has(select[name="departamento"]),.wizard-card .clinic-fields label:has(select[name="provincia"]),.wizard-card .clinic-fields label:has(select[name="distrito"]){grid-column:span 2}.wizard-card .clinic-fields label:has(input[name="clinica_telefono"]){grid-column:span 2}.wizard-card .clinic-fields label:has(input[name="clinica_email"]){grid-column:span 4}.wizard-card .clinic-fields label:has(select[name="zona_horaria"]),.wizard-card .clinic-fields label:has(select[name="moneda"]),.wizard-card .clinic-fields label:has(input[name="logo_clinica"]){grid-column:span 2}.wizard-card .clinic-fields input,.wizard-card .clinic-fields select{height:45px;width:100%;box-sizing:border-box;border:1px solid #d2d9e3;border-radius:9px;padding:0 13px;margin-top:7px;background:#fff;color:#243b5e;font:inherit}.wizard-card .clinic-fields input[type="file"]{padding:10px 8px;font-size:12px}@media(max-width:600px){.wizard-card .clinic-fields label{grid-column:1/-1!important}}';
clinicFieldsStyles.textContent += '.wizard-card .clinic-fields input,.wizard-card .clinic-fields select{background-repeat:no-repeat;background-position:14px center;background-size:20px;padding-left:43px}.wizard-card .clinic-fields input[name="nombre_comercial"],.wizard-card .clinic-fields input[name="razon_social"]{background-image:url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%23627b9f\' stroke-width=\'1.8\'%3E%3Ccircle cx=\'12\' cy=\'8\' r=\'3.5\'/%3E%3Cpath d=\'M4.5 20c.7-3.4 3.1-5.2 7.5-5.2s6.8 1.8 7.5 5.2\'/%3E%3C/svg%3E")}.wizard-card .clinic-fields input[name="ruc"]{background-image:url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%23627b9f\' stroke-width=\'1.8\'%3E%3Crect x=\'5\' y=\'3\' width=\'14\' height=\'18\' rx=\'2\'/%3E%3Cpath d=\'M8 7h8M8 11h8M8 15h5\'/%3E%3C/svg%3E")}.wizard-card .clinic-fields select[name="tipo_establecimiento"]{background-image:url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%23627b9f\' stroke-width=\'1.8\'%3E%3Cpath d=\'M3 21h18M5 21V8l7-4 7 4v13M9 21v-7h6v7M8 10h.01M12 10h.01M16 10h.01\'/%3E%3C/svg%3E")}.wizard-card .clinic-fields input[name="direccion"]{background-image:url("data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'%23627b9f\' stroke-width=\'1.8\'%3E%3Cpath d=\'M12 21s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12Z\'/%3E%3Ccircle cx=\'12\' cy=\'9\' r=\'2.2\'/%3E%3C/svg%3E")}';
clinicFieldsStyles.textContent += '.wizard-card .clinic-fields input,.wizard-card .clinic-fields select{background-repeat:no-repeat!important;background-position:14px center!important;background-size:20px 20px!important;padding-left:43px!important}.wizard-card .clinic-fields label:has(input[name="ruc"]){grid-column:span 3!important;order:0}.wizard-card .clinic-fields label:has(input[name="razon_social"]){grid-column:span 3!important;order:1}.wizard-card .clinic-fields label:has(input[name="nombre_comercial"]){grid-column:span 3!important;order:2}.wizard-card .clinic-fields label:has(input[name="clinica_telefono"]){grid-column:span 3!important;order:2}.wizard-card .clinic-fields label:has(input[name="clinica_email"]){grid-column:1/-1!important;order:3}.wizard-card .clinic-fields label:has(input[name="direccion"]){grid-column:1/-1!important;order:4}';
document.head.appendChild(clinicFieldsStyles);
const rucSizingStyles = document.createElement('style');
rucSizingStyles.textContent = '.wizard-card .clinic-fields input[name="ruc"]{font-size:14px!important;letter-spacing:-.2px!important;padding-right:6px!important}';
document.head.appendChild(rucSizingStyles);
const verificationLayoutStyles = document.createElement('style');
verificationLayoutStyles.textContent = '.wizard-card .step-2 .code-digit{width:62px!important;height:64px!important}.wizard-card .step-2 .code-digits{gap:10px!important}';
verificationLayoutStyles.textContent += '.wizard-card .step-2 .wizard-back,.wizard-card .step-2 .wizard-button{height:45px!important;font-size:14px!important}.wizard-card .step-2 .wizard-back{background:#dc2626!important;color:#fff!important;border-color:#dc2626!important}.wizard-card .step-2 .wizard-back:hover{background:#b91c1c!important;color:#fff!important}';
verificationLayoutStyles.textContent += '.wizard-card .step-2 .verification-actions{justify-content:flex-start!important;align-items:center;text-align:left;margin:22px 0 16px!important;padding:12px 16px!important;gap:14px!important}.verification-badge{display:grid;place-items:center;flex:0 0 34px;width:34px;height:34px;border-radius:10px;background:#2d8cf0;color:#fff;font-size:24px;font-weight:700}.verification-copy{line-height:1.35}.verification-copy small{display:block;margin-top:4px;color:#63748e;font-size:13px}.verification-timer{display:inline-block;margin-left:8px;padding:4px 9px;border-radius:14px;background:#e8eef8;color:#526783;font-weight:500}';
verificationLayoutStyles.textContent += '.wizard-card .step-2~*{} .wizard-card:has(.auth-form.step-2) .wizard-steps{gap:0}.wizard-card:has(.auth-form.step-2) .wizard-steps span{position:relative;font-size:11px}.wizard-card:has(.auth-form.step-2) .wizard-steps span:not(:last-child)::after{content:"";position:absolute;top:15px;left:62%;width:76%;height:2px;background:#dbe4ef}.wizard-card:has(.auth-form.step-2) .wizard-steps span.done:not(:last-child)::after{background:#1765c0}.wizard-card:has(.auth-form.step-2) .wizard-steps span.active b{box-shadow:0 0 0 5px #fff,0 0 0 7px #b9d7ff}.wizard-card:has(.auth-form.step-2) .wizard-steps span.active,.wizard-card:has(.auth-form.step-2) .wizard-steps span.done{color:#1765c0}.wizard-card:has(.auth-form.step-2) .wizard-steps span.active b,.wizard-card:has(.auth-form.step-2) .wizard-steps span.done b{background:#1765c0}.wizard-card:has(.auth-form.step-2) .verification-actions{box-shadow:0 3px 10px rgba(23,101,192,.05)}';
const loginSizingStyles = document.createElement('style');
loginSizingStyles.textContent = '.wizard-card:has(.auth-form.step-2) h1{font-size:25px!important;margin:16px 0 7px!important}.wizard-card:has(.auth-form.step-2) .wizard-subtitle{font-size:14px!important;margin:0 0 22px!important}.wizard-card:has(.auth-form.step-2)> .step-icon{width:56px!important;height:56px!important;margin:8px auto 16px!important;border-width:1px!important;font-size:34px!important;box-shadow:0 3px 8px rgba(20,90,158,.12)!important}.wizard-card:has(.auth-form.step-2) .step-2>label{font-size:14px!important}.wizard-card:has(.auth-form.step-2) .code-digits{gap:6px!important;margin-top:8px!important}.wizard-card:has(.auth-form.step-2) .code-digit{width:46px!important;height:50px!important;border-radius:8px!important;font-size:20px!important}.wizard-card:has(.auth-form.step-2) .verification-actions{justify-content:center!important;text-align:center!important;margin:4px 0 16px!important;padding:0!important;border:0!important;border-radius:0!important;background:transparent!important;box-shadow:none!important;font-size:13px!important;gap:10px!important}.wizard-card:has(.auth-form.step-2) .verification-badge,.wizard-card:has(.auth-form.step-2) .verification-copy small,.wizard-card:has(.auth-form.step-2) .verification-timer{display:none!important}.wizard-card:has(.auth-form.step-2) .verification-copy{line-height:1.35}.wizard-card:has(.auth-form.step-2) .verification-actions a{font-size:13px!important}.wizard-card:has(.auth-form.step-2) .wizard-back,.wizard-card:has(.auth-form.step-2) .wizard-button{height:45px!important;min-height:45px!important;padding:0 16px!important;line-height:45px!important;font-size:14px!important}.wizard-card:has(.auth-form.step-2) .wizard-back{display:inline-flex!important;width:calc(35% - 6px)!important;vertical-align:top!important}.wizard-card:has(.auth-form.step-2) .wizard-back+.wizard-button{display:inline-flex!important;width:calc(65% - 6px)!important;vertical-align:top!important;margin-top:8px!important}';
document.head.appendChild(loginSizingStyles);
const noticeImageStyles = document.createElement('style');
noticeImageStyles.textContent = '.wizard-card:has(.auth-form.step-2) .verification-actions{display:flex!important;justify-content:flex-start!important;align-items:center!important;text-align:left!important;gap:14px!important;margin:18px 0 16px!important;padding:12px 16px!important;border:1px solid #d9e9fb!important;border-radius:12px!important;background:#f4f9ff!important;box-shadow:0 2px 8px rgba(23,101,192,.05)!important;font-size:13px!important}.wizard-card:has(.auth-form.step-2) .verification-badge{display:grid!important;place-items:center!important;flex:0 0 38px!important;width:38px!important;height:38px!important;border-radius:50%!important;background:#dceeff!important;color:#1765c0!important;font-size:25px!important;font-weight:700!important;box-shadow:inset 0 0 0 1px #b9dcff!important}.wizard-card:has(.auth-form.step-2) .verification-copy{line-height:1.35!important}.wizard-card:has(.auth-form.step-2) .verification-copy small{display:block!important;margin-top:4px!important;color:#63748e!important;font-size:13px!important}.wizard-card:has(.auth-form.step-2) .verification-actions a{font-size:13px!important;color:#1765c0!important;font-weight:500!important}.wizard-card:has(.auth-form.step-2) .verification-timer{display:inline-block!important;margin-left:8px!important;padding:4px 9px!important;border-radius:14px!important;background:#e8eef8!important;color:#526783!important;font-weight:500!important}';
document.head.appendChild(noticeImageStyles);
const shieldStyles = document.createElement('style');
shieldStyles.textContent = '.wizard-card:has(.auth-form.step-2) .verification-badge{border-radius:0!important;background:linear-gradient(160deg,#4aa0ff,#1765c0)!important;clip-path:polygon(50% 0,94% 17%,88% 68%,50% 100%,12% 68%,6% 17%);box-shadow:none!important;color:#fff!important;font-size:23px!important;padding-bottom:3px}';
shieldStyles.textContent += '.wizard-card:has(.auth-form.step-2) .verification-badge{display:grid!important;place-items:center!important;background:transparent!important;clip-path:none!important}.wizard-card:has(.auth-form.step-2) .verification-badge svg{width:38px;height:42px;display:block}.wizard-card:has(.auth-form.step-2) .verification-badge svg>path:first-child{fill:#2d8cf0}.wizard-card:has(.auth-form.step-2) .verification-badge .shield-check{fill:none;stroke:#fff;stroke-width:5;stroke-linecap:round;stroke-linejoin:round}';
document.head.appendChild(shieldStyles);
const stepsLineStyles = document.createElement('style');
stepsLineStyles.textContent = '.wizard-card:has(.auth-form.step-2) .wizard-steps{border-bottom:0!important}.wizard-card:has(.auth-form.step-2) .wizard-steps span::after{z-index:0!important}.wizard-card:has(.auth-form.step-2) .wizard-steps b{position:relative!important;z-index:2!important;margin-bottom:9px!important}';
stepsLineStyles.textContent += '.wizard-card .wizard-steps span{position:relative}.wizard-card .wizard-steps span:not(:last-child)::after{content:"";position:absolute;top:15px;left:62%;width:76%;height:2px;background:#dbe4ef;z-index:0}.wizard-card .wizard-steps span.done:not(:last-child)::after{background:#1765c0}.wizard-card .wizard-steps b{position:relative;z-index:2;background:#d9e2ec}.wizard-card .wizard-steps span.active b,.wizard-card .wizard-steps span.done b{background:#1765c0;color:#fff}';
stepsLineStyles.textContent += '.wizard-card .wizard-steps span.active b{box-shadow:0 0 0 5px #fff,0 0 0 7px #b9d7ff}.wizard-card .wizard-steps span b{margin-bottom:9px!important}.wizard-card .wizard-steps{border-bottom:0!important}';
document.head.appendChild(stepsLineStyles);
document.head.appendChild(verificationLayoutStyles);

document.querySelectorAll('input:not([type="hidden"])').forEach((input) => {
    input.setAttribute('autocomplete', input.type === 'password' ? 'new-password' : 'off');
    input.setAttribute('spellcheck', 'false');
    input.setAttribute('data-lpignore', 'true');
});
document.querySelector('input[name="verification_code"]')?.addEventListener('input', (event) => {
    event.target.value = event.target.value.replace(/\D/g, '').slice(0, 6);
});

const verificationInput = document.querySelector('input[name="verification_code"]');
if (verificationInput) {
    const digitGroup = document.createElement('div');
    digitGroup.className = 'code-digits';
    const hiddenCode = document.createElement('input');
    hiddenCode.type = 'hidden';
    hiddenCode.name = 'verification_code';
    hiddenCode.required = true;
    verificationInput.name = 'verification_code_display';
    verificationInput.type = 'hidden';
    verificationInput.required = false;
    for (let index = 0; index < 6; index += 1) {
        const digit = document.createElement('input');
        digit.type = 'text';
        digit.inputMode = 'numeric';
        digit.maxLength = 1;
        digit.className = 'code-digit';
        digit.setAttribute('aria-label', `Dígito ${index + 1}`);
        digit.autocomplete = 'one-time-code';
        digit.addEventListener('input', () => {
            digit.value = digit.value.replace(/\D/g, '').slice(0, 1);
            hiddenCode.value = [...digitGroup.querySelectorAll('.code-digit')].map((field) => field.value).join('');
            if (digit.value && index < 5) digitGroup.querySelectorAll('.code-digit')[index + 1].focus();
        });
        digit.addEventListener('keydown', (event) => {
            if (event.key === 'Backspace' && !digit.value && index > 0) digitGroup.querySelectorAll('.code-digit')[index - 1].focus();
        });
        digitGroup.appendChild(digit);
    }
    verificationInput.closest('label')?.append(digitGroup, hiddenCode);
    const verificationActions = document.createElement('p');
    verificationActions.className = 'verification-actions';
    verificationActions.innerHTML = '<span class="verification-badge" aria-hidden="true"><svg viewBox="0 0 48 54" focusable="false"><path d="M24 2 44 10v16c0 12-8 21-20 26C12 47 4 38 4 26V10L24 2Z"/><path class="shield-check" d="m13 27 7 7 15-17"/></svg></span><div class="verification-copy"><div><span>\u00bfNo recibiste el c\u00f3digo?</span> <a href="#">Reenviar c\u00f3digo</a> <b class="verification-timer">00:45</b></div><small>Revisa tu carpeta de spam o correo no deseado.</small></div>';
    verificationInput.closest('label')?.after(verificationActions);
    verificationActions.querySelector('a')?.addEventListener('click', (event) => {
        event.preventDefault();
        if (event.currentTarget.dataset.disabled === 'true') return;
        localStorage.setItem('registerResendAvailableAt', String(Date.now() + 45000));
        const form = verificationInput.form;
        if (!form) return;
        const action = document.createElement('input');
        action.type = 'hidden';
        action.name = 'action';
        action.value = 'resend_code';
        form.appendChild(action);
        form.noValidate = true;
        form.submit();
    });
    const resendLink = verificationActions.querySelector('a');
    if (resendLink) {
        const resendKey = 'registerResendAvailableAt';
        let availableAt = Number(localStorage.getItem(resendKey) || 0);
        if (!availableAt || availableAt <= Date.now()) {
            availableAt = Date.now() + 45000;
            localStorage.setItem(resendKey, String(availableAt));
        }
        let secondsLeft = Math.max(0, Math.ceil((availableAt - Date.now()) / 1000));
        resendLink.dataset.disabled = 'true';
        const updateCountdown = () => {
            const minutes = String(Math.floor(secondsLeft / 60)).padStart(2, '0');
            const seconds = String(secondsLeft % 60).padStart(2, '0');
            resendLink.textContent = 'Reenviar c\u00f3digo';
            const timer = verificationActions.querySelector('.verification-timer');
            if (timer) timer.textContent = `${minutes}:${seconds}`;
            if (secondsLeft <= 0) {
                resendLink.dataset.disabled = 'false';
                resendLink.textContent = 'Reenviar c\u00f3digo';
                if (timer) timer.textContent = '00:00';
                resendLink.classList.add('is-ready');
                return;
            }
            secondsLeft -= 1;
            window.setTimeout(updateCountdown, 1000);
        };
        updateCountdown();
    }
}


const wizardForm = document.querySelector('.auth-form');
const currentStep = Number(wizardForm?.querySelector('input[name="step"]')?.value || 1);
if (wizardForm) wizardForm.noValidate = true;

if (currentStep === 3 && wizardForm) {
    wizardForm.enctype = 'multipart/form-data';
    const csrfField = wizardForm.querySelector('input[name="_csrf"]');
    const stepField = wizardForm.querySelector('input[name="step"]');
    const continueButton = wizardForm.querySelector('.wizard-button');
    wizardForm.querySelectorAll('label').forEach((field) => field.remove());
    const valueOf = (name) => wizardForm.querySelector(`[name="${name}"]`)?.value || '';
    const placeholderOf = {
        ruc: 'Ingresa el RUC',
        razon_social: 'Ingresa la razón social',
        nombre_comercial: 'Ingresa el nombre comercial',
        clinica_telefono: 'Ingresa el teléfono',
        clinica_email: 'Ingresa el correo institucional',
        direccion: 'Ingresa la dirección',
    };
    const field = (labelText, name, type = 'text', options = []) => {
        const label = document.createElement('label');
        label.textContent = labelText;
        const input = type === 'select' ? document.createElement('select') : document.createElement('input');
        input.name = name;
        input.required = !['logo_clinica'].includes(name);
        if (type === 'select') {
            options.forEach((option) => { const item = document.createElement('option'); item.value = option; item.textContent = option; input.appendChild(item); });
        } else input.type = type;
        if (name === 'clinica_telefono') {
            input.type = 'tel';
            input.inputMode = 'numeric';
            input.minLength = 9;
            input.maxLength = 9;
            input.pattern = '\\d{9}';
        }
        if (name === 'ruc') {
            input.inputMode = 'numeric';
            input.maxLength = 11;
            input.pattern = '\\d{11}';
        }
        input.value = valueOf(name);
        if (placeholderOf[name]) input.placeholder = placeholderOf[name];
        input.autocomplete = 'off';
        label.appendChild(input);
        return label;
    };
    const grid = document.createElement('div');
    grid.className = 'wizard-grid clinic-fields';
    grid.append(field('Nombre comercial', 'nombre_comercial'), field('Razón social', 'razon_social'));
    grid.append(field('Ruc', 'ruc'));
    grid.append(field('Teléfono', 'clinica_telefono'), field('Correo institucional', 'clinica_email', 'email'));
    grid.append(field('Dirección', 'direccion'));
    grid.querySelector('label:has(input[name="clinica_telefono"])')?.style.setProperty('order', '2', 'important');
    grid.querySelector('label:has(input[name="clinica_telefono"])')?.style.setProperty('grid-column', 'span 3', 'important');
    grid.querySelector('label:has(input[name="clinica_email"])')?.style.setProperty('order', '3', 'important');
    grid.querySelector('label:has(input[name="clinica_email"])')?.style.setProperty('grid-column', '1 / -1', 'important');
    grid.querySelector('label:has(input[name="direccion"])')?.style.setProperty('order', '4', 'important');
    grid.querySelector('label:has(input[name="direccion"])')?.style.setProperty('grid-column', '1 / -1', 'important');
    grid.querySelector('label:has(input[name="ruc"])')?.style.setProperty('order', '0', 'important');
    grid.querySelector('label:has(input[name="ruc"])')?.style.setProperty('grid-column', 'span 3', 'important');
    grid.querySelector('label:has(input[name="razon_social"])')?.style.setProperty('order', '1', 'important');
    grid.querySelector('label:has(input[name="razon_social"])')?.style.setProperty('grid-column', 'span 3', 'important');
    grid.querySelector('label:has(input[name="nombre_comercial"])')?.style.setProperty('order', '2', 'important');
    grid.querySelector('label:has(input[name="nombre_comercial"])')?.style.setProperty('grid-column', 'span 3', 'important');
    if (csrfField) grid.prepend(csrfField);
    if (stepField) grid.prepend(stepField);
    wizardForm.insertBefore(grid, continueButton);
}
if (currentStep === 2) {
    const wizardCard = document.querySelector('.wizard-card');
    const mailIcon = wizardCard?.querySelector('.step-icon');
    const title = wizardCard?.querySelector('h1');
    if (mailIcon && title) {
        title.before(mailIcon);
        mailIcon.style.setProperty('margin', '-14px auto 0', 'important');
        mailIcon.style.setProperty('height', '135px', 'important');
        mailIcon.style.setProperty('transform', 'translateX(-50px)', 'important');
        mailIcon.innerHTML = '<img src="/Clinica_Saas/public/assets/img/email.png?v=2" alt="" class="verification-image">';
        mailIcon.style.setProperty('background', 'transparent', 'important');
        mailIcon.style.setProperty('border', '0', 'important');
        mailIcon.style.setProperty('box-shadow', 'none', 'important');
        mailIcon.style.setProperty('border-radius', '0', 'important');
        mailIcon.querySelector('.verification-image')?.style.setProperty('margin', '0 auto', 'important');
        mailIcon.querySelector('.verification-image')?.style.setProperty('width', '190px', 'important');
        mailIcon.querySelector('.verification-image')?.style.setProperty('height', '125px', 'important');
    }
}
if (currentStep === 1) {
    const wizardCard = document.querySelector('.wizard-card');
    const title = wizardCard?.querySelector('h1');
    if (title) {
        const userImage = document.createElement('img');
        userImage.className = 'registration-image';
        userImage.src = '/Clinica_Saas/public/assets/img/usuario.png';
        userImage.alt = '';
        title.before(userImage);
    }
}
if (currentStep === 3) {
    const wizardCard = document.querySelector('.wizard-card');
    const title = wizardCard?.querySelector('h1');
    if (title) {
        const clinicImage = document.createElement('img');
        clinicImage.className = 'clinic-registration-image';
        clinicImage.src = '/Clinica_Saas/public/assets/img/clinica.png';
        clinicImage.alt = '';
        title.before(clinicImage);
    }
}
if (currentStep === 4) {
    const wizardCard = document.querySelector('.wizard-card');
    const title = wizardCard?.querySelector('h1');
    const copy = wizardCard?.querySelector('.wizard-subtitle');
    const trialBox = wizardCard?.querySelector('.trial-box');
    if (title) title.textContent = '\u00a1Tu cl\u00ednica ha sido creada!';
    if (copy) copy.textContent = 'Tienes 15 d\u00edas de prueba GRATIS para explorar todas las funcionalidades.';
    if (trialBox) {
        const today = new Date();
        const endDate = new Date(today);
        endDate.setDate(today.getDate() + 15);
        const format = (date) => `${date.getDate().toString().padStart(2, '0')}/${(date.getMonth() + 1).toString().padStart(2, '0')}/${date.getFullYear()}`;
        const startStr = format(today);
        const endStr = format(endDate);

        trialBox.className = 'trial-premium-box';
        trialBox.innerHTML = `<div class="trial-premium-main"><div class="trial-premium-icon"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#08a7b4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line><rect x="7" y="13" width="2" height="2" fill="#08a7b4" stroke="none"></rect><rect x="11" y="13" width="2" height="2" fill="#08a7b4" stroke="none"></rect><rect x="15" y="13" width="2" height="2" fill="#08a7b4" stroke="none"></rect><rect x="7" y="17" width="2" height="2" fill="#08a7b4" stroke="none"></rect><rect x="11" y="17" width="2" height="2" fill="#08a7b4" stroke="none"></rect><rect x="15" y="17" width="2" height="2" fill="#08a7b4" stroke="none"></rect></svg><div class="clock-badge"><svg width="28" height="28" viewBox="0 0 24 24" fill="#fff" stroke="#08a7b4" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg></div></div><div class="trial-premium-info"><h3 class="trial-title">Plan de Prueba</h3><h2 class="trial-days">15 días restantes</h2><p class="trial-desc">Disfruta de todas las funcionalidades de CliniSaaS</p><div class="trial-progress-wrapper"><div class="trial-progress-track"><div class="trial-progress-fill" style="width: 0%;"></div></div><span class="trial-progress-text">0% utilizado</span></div></div></div><div class="trial-premium-footer"><div class="trial-detail-item"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#08a7b4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg><div><small>Inicio</small><strong>${startStr}</strong></div></div><div class="trial-detail-item"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#08a7b4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg><div><small>Vencimiento</small><strong>${endStr}</strong></div></div><div class="trial-detail-item"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#08a7b4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg><div><small>Acceso</small><strong>Todos los módulos</strong></div></div></div>`;
    }
    wizardCard?.querySelector('.trial-icon')?.remove();
    wizardCard?.querySelector('h2')?.remove();
    wizardCard?.querySelector('.trial-copy')?.remove();
}
const continueButton = wizardForm?.querySelector('.wizard-button');
const fieldLabels = {
    nombres: 'Nombres',
    apellidos: 'Apellidos',
    email: 'Correo electrónico',
    telefono: 'Teléfono',
    password: 'Contraseña',
    password_confirmation: 'Confirmar contraseña',
    ruc: 'RUC',
    razon_social: 'Razón social',
    nombre_comercial: 'Nombre comercial',
    clinica_telefono: 'Teléfono',
    clinica_email: 'Correo institucional',
    direccion: 'Dirección',
};
const validationModal = document.querySelector('#validation-modal');
const validationModalMessage = document.querySelector('#validation-modal-message');
const closeValidationModal = () => {
    validationModal?.classList.remove('is-visible');
};
document.querySelector('#validation-modal-close')?.addEventListener('click', closeValidationModal);
validationModal?.addEventListener('click', (event) => {
    if (event.target === validationModal) closeValidationModal();
});
const showEmptyFieldsModal = (fields) => {
    const field = fields[0];
    if (!validationModal || !validationModalMessage || !field) return;
    const fieldLabel = fieldLabels[field.name] || field.name;
    validationModalMessage.textContent = `Por favor, ingresa el campo de ${fieldLabel.toLowerCase()}.`;
    validationModal.classList.add('is-visible');
    document.querySelector(`[name="${fields[0].name}"]`)?.focus();
};
const showValidationMessage = (message, fieldName = null) => {
    if (!validationModal || !validationModalMessage) return;
    validationModalMessage.textContent = message;
    validationModal.classList.add('is-visible');
    document.querySelector(`[name="${fieldName}"]`)?.focus();
};
const validateRequiredFields = () => {
    const stepThreeOrder = ['ruc', 'razon_social', 'nombre_comercial', 'clinica_telefono', 'clinica_email', 'direccion'];
    const requiredFields = currentStep === 3
        ? stepThreeOrder.map((name) => wizardForm?.querySelector(`[name="${name}"]`)).filter(Boolean)
        : [...(wizardForm?.querySelectorAll('input[required]:not([type="hidden"])') || [])];
    const emptyFields = requiredFields.filter((field) => !String(field.value || '').trim());
    if (emptyFields.length) {
        showEmptyFieldsModal(emptyFields);
        return false;
    }
    return true;
};
if (currentStep >= 1 && continueButton) {
    if (currentStep === 1 || currentStep === 2 || currentStep === 3) {
        wizardForm.addEventListener('submit', (event) => {
            event.preventDefault();

            if (currentStep === 1) {
                const stepOneFields = ['nombres', 'apellidos', 'email', 'telefono', 'password', 'password_confirmation'];
                for (const name of stepOneFields) {
                    const el = wizardForm.querySelector(`[name="${name}"]`);
                    const val = el?.value.trim() || '';
                    if (!val) {
                        const label = fieldLabels[name] || name;
                        showValidationMessage(`Por favor, ingresa el campo de ${label.toLowerCase()}.`, name);
                        return;
                    }
                    if (name === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(val)) {
                        showValidationMessage('Por favor, incluye el signo "@" y un dominio para un correo válido.', 'email');
                        return;
                    }
                    if (name === 'telefono' && !/^\d{9}$/.test(val)) {
                        showValidationMessage('Por favor, ingresa un teléfono de 9 dígitos.', 'telefono');
                        return;
                    }
                    if (name === 'password_confirmation') {
                        const pwd = wizardForm.querySelector('[name="password"]')?.value || '';
                        if (pwd !== val) {
                            showValidationMessage('Las contraseñas no coinciden.', 'password_confirmation');
                            return;
                        }
                    }
                }
            } else if (currentStep === 2) {
                const name = 'verification_code';
                const el = wizardForm.querySelector(`[name="${name}"]`);
                const val = el?.value.trim() || '';
                if (!val || !/^\d{6}$/.test(val)) {
                    showValidationMessage('Por favor, ingresa el código de verificación de 6 dígitos.', 'verification_code_display');
                    return;
                }
            } else if (currentStep === 3 || wizardForm.classList.contains('step-3')) {
                const stepThreeFields = ['ruc', 'razon_social', 'nombre_comercial', 'clinica_telefono', 'clinica_email', 'direccion'];
                for (const name of stepThreeFields) {
                    const el = wizardForm.querySelector(`[name="${name}"]`);
                    const val = el?.value.trim() || '';
                    if (!val) {
                        const label = fieldLabels[name] || name;
                        showValidationMessage(`Por favor, ingresa el campo de ${label.toLowerCase()}.`, name);
                        return;
                    }
                    if (name === 'ruc' && !/^\d{11}$/.test(val)) {
                        showValidationMessage('Por favor, ingresa un RUC válido de 11 dígitos.', 'ruc');
                        return;
                    }
                    if (name === 'clinica_telefono' && !/^\d{9}$/.test(val)) {
                        showValidationMessage('Por favor, ingresa un teléfono de 9 dígitos.', 'clinica_telefono');
                        return;
                    }
                    if (name === 'clinica_email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(val)) {
                        showValidationMessage('Por favor, incluye el signo "@" y un dominio para un correo válido.', 'clinica_email');
                        return;
                    }
                }
            }

            wizardForm.submit();
        });
    }
    wizardForm.style.setProperty('overflow-x', 'hidden', 'important');
    const backLink = document.createElement('a');
    backLink.className = 'wizard-back';
    backLink.textContent = '';
    const backArrow = document.createElement('span');
    backArrow.textContent = '\u2190';
    backArrow.setAttribute('aria-hidden', 'true');
    backLink.append(backArrow, ' Atr\u00e1s');
    backLink.href = currentStep === 1 ? '/Clinica_Saas/' : '/Clinica_Saas/register';
    backLink.addEventListener('click', (event) => {
        event.preventDefault();
        if (currentStep > 1) {
            window.location.href = '/Clinica_Saas/register?step=' + (currentStep - 1);
        } else {
            window.location.href = '/Clinica_Saas/';
        }
    });
    backLink.textContent = '';
    backLink.append(backArrow, ' Atr\u00e1s');
    backLink.style.setProperty('display', 'inline-flex', 'important');
    backLink.style.setProperty('float', 'left', 'important');
    backLink.style.setProperty('box-sizing', 'border-box', 'important');
    backLink.style.setProperty('width', '34%', 'important');
    backLink.style.setProperty('margin-right', '1%', 'important');
    backLink.style.setProperty('vertical-align', 'top', 'important');
    backLink.style.setProperty('margin-top', '24px', 'important');
    continueButton.style.setProperty('display', 'inline-flex', 'important');
    continueButton.style.setProperty('float', 'left', 'important');
    continueButton.style.setProperty('box-sizing', 'border-box', 'important');
    continueButton.style.setProperty('width', '64%', 'important');
    continueButton.style.setProperty('vertical-align', 'top', 'important');
    continueButton.style.setProperty('margin-top', '24px', 'important');
    continueButton.before(backLink);
    const buttonRow = document.createElement('div');
    buttonRow.className = 'wizard-button-row';
    buttonRow.style.cssText = `display:flex!important;align-items:stretch!important;gap:6px!important;width:100%!important;max-width:100%!important;box-sizing:border-box!important;clear:both!important;overflow:visible!important;padding:0!important;margin-top:${currentStep === 2 || currentStep === 3 ? '20px' : '0'}!important`;
    backLink.parentNode.insertBefore(buttonRow, backLink);
    buttonRow.append(backLink, continueButton);
    backLink.style.cssText += ';float:none!important;width:34%!important;margin:0!important;flex:0 1 34%!important;min-width:0!important';
    continueButton.style.cssText += ';float:none!important;width:auto!important;margin:0!important;flex:1 1 0!important;min-width:0!important';
    wizardForm.style.setProperty('overflow-x', 'hidden', 'important');
}
if (document.querySelector('.auth-form.step-1')) {
    document.querySelector('.auth-form.step-1').style.setProperty('transform', 'translateY(-22px)', 'important');
    document.querySelector('.wizard-card h1')?.style.setProperty('transform', 'translateY(-22px)', 'important');
    document.querySelector('.wizard-card .wizard-subtitle')?.style.setProperty('transform', 'translateY(-22px)', 'important');
}
if (document.querySelector('.auth-form.step-2')) {
    document.querySelector('.auth-form.step-2').style.setProperty('transform', 'translateY(-22px)', 'important');
    document.querySelector('.wizard-card h1')?.style.setProperty('transform', 'translateY(-22px)', 'important');
    document.querySelector('.wizard-card .wizard-subtitle')?.style.setProperty('transform', 'translateY(-22px)', 'important');
}

if (document.querySelector('.auth-form.step-3')) {
    const stepThreeCard = document.querySelector('.wizard-shell > .wizard-card');
    stepThreeCard?.style.setProperty('max-height', 'none', 'important');
    stepThreeCard?.style.setProperty('min-height', 'calc(100dvh - 90px)', 'important');
    stepThreeCard?.style.setProperty('padding-bottom', '18px', 'important');
    document.querySelector('.auth-form.step-3').style.setProperty('transform', 'translateY(-22px)', 'important');
    document.querySelector('.wizard-card h1')?.style.setProperty('transform', 'translateY(-22px)', 'important');
    document.querySelector('.wizard-card .wizard-subtitle')?.style.setProperty('transform', 'translateY(-22px)', 'important');
}

document.addEventListener('keydown', (event) => {
    if (event.key === 'Enter') {
        const target = event.target;
        if (target.matches('.auth-form input:not([type="hidden"]), .auth-form select')) {
            event.preventDefault();
            const form = target.closest('form');
            if (!form) return;
            const focusableElements = Array.from(form.querySelectorAll('input:not([type="hidden"]):not([disabled]):not([readonly]), select:not([disabled]), .wizard-button'));
            const index = focusableElements.indexOf(target);
            if (index > -1 && index < focusableElements.length - 1) {
                focusableElements[index + 1].focus();
            }
        }
    }
});
