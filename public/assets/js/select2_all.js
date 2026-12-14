/* Global Select2 integration. Keep module-specific options (AJAX, templates, themes). */
(function ($) {
  'use strict';
  if (!$ || !$.fn.select2 || $.fn.select2.cliniGlobal) return;
  const original = $.fn.select2;
  const patched = new WeakSet();
  function enhance(el) {
    const instance = $(el).data('select2');
    if (!instance || patched.has(instance)) return;
    patched.add(instance);
    // Move the existing optional clear action into the dropdown, without
    // replacing Select2's clear events, AJAX adapters or change handling.
    $(el).off('select2:open.cliniClear').on('select2:open.cliniClear', function () {
      const current = $(el).data('select2');
      const dropdown = current && current.$dropdown;
      if (!dropdown) return;
      dropdown.find('.s2-global-clear-option').remove();
      const clear = current.$selection && current.$selection.find('.select2-selection__clear');
      if (!clear || !clear.length || el.disabled) return;
      $('<button>', {type: 'button', class: 's2-global-clear-option', text: 'Quitar selección'})
        .on('mousedown', event => event.preventDefault())
        .on('click', function (event) {
          event.preventDefault();
          event.stopPropagation();
          clear.trigger('mousedown');
        }).prependTo(dropdown);
    });
    const control = instance.$container[0];
    // Find the real visual field, even when a form or other wrapper sits inside it.
    // The header's read-only branch indicator is not an editable field.
    if (el.closest('.branch-switcher')) return;
    let field = el.closest('[data-select2-field]');
    let inner = el.parentElement;
    if (!field) {
      for (let child = el.parentElement; child && child.parentElement; child = child.parentElement) {
        const parent = child.parentElement;
        if (parent.matches('body, main, section, [role="dialog"]')) break;
        const style = window.getComputedStyle(parent);
        const borderedField = parseFloat(style.borderLeftWidth) > 0 &&
            parseFloat(style.borderRightWidth) > 0 && parent.querySelectorAll('select').length === 1 &&
            !parent.querySelector('label, input:not([type=hidden]), textarea, button');
        if (child.classList.contains('flex-1') && parent.classList.contains('flex') &&
            (borderedField || Array.from(parent.children).some(n => n !== child && n.matches('span, i, svg') && !n.querySelector('select')))) {
          field = parent;
          break;
        }
      }
    }
    if (!field || field === el) return;
    while (inner && inner !== field && inner.parentElement !== field) inner = inner.parentElement;
    field.classList.add('s2-global-field');
    if (inner && inner !== field) inner.classList.add('s2-global-inner');
    const d = instance.dropdown;
    if (!d || typeof d._positionDropdown !== 'function' || typeof d._resizeDropdown !== 'function') return;
    const position = d._positionDropdown;
    const resize = d._resizeDropdown;
    d._positionDropdown = function () {
      position.apply(this, arguments);
      const f = field.getBoundingClientRect(), c = control.getBoundingClientRect();
      if (!f.width) return;
      const left = parseFloat(this.$dropdownContainer.css('left'));
      const top = parseFloat(this.$dropdownContainer.css('top'));
      const above = this.$dropdown.hasClass('select2-dropdown--above');
      this.$dropdownContainer.css({left: left + f.left - c.left,
        top: top + (above ? f.top - c.top : f.bottom - c.bottom)});
    };
    d._resizeDropdown = function () {
      resize.apply(this, arguments);
      const width = field.getBoundingClientRect().width;
      if (width) {
        this.$dropdownContainer.css('width', width + 'px');
        ['width', 'min-width', 'max-width'].forEach(prop =>
          this.$dropdown[0].style.setProperty(prop, width + 'px', 'important')); 
        // A wider result list can change its height (especially when opening above).
        this._positionDropdown();
      }
    };
  }
  function wrapped(options) {
    const result = original.apply(this, arguments);
    if (typeof options !== 'string') this.each(function () { enhance(this); });
    return result;
  }
  Object.assign(wrapped, original);
  wrapped.cliniGlobal = true;
  $.fn.select2 = wrapped;
  function initialize(el) {
    if (el.matches('[data-select2-native], .no-select2')) return;
    if ($(el).data('select2')) { enhance(el); return; }
    const options = {theme: 'perfil-select', width: '100%', minimumResultsForSearch: 0, language: 'es'};
    if (el.classList.contains('branch-select')) Object.assign(options, {theme: 'default', width: 'auto', minimumResultsForSearch: Infinity});
    const modal = el.closest('.modal, dialog, [role="dialog"]');
    if (modal) options.dropdownParent = $(modal);
    $(el).select2(options);
  }
  function scan(root) {
    if (root.matches && root.matches('select')) initialize(root);
    if (root.querySelectorAll) root.querySelectorAll('select').forEach(initialize);
  }
  // Capture before the browser forwards label clicks to the native select.
  document.addEventListener('click', function (event) {
    const label = event.target.closest && event.target.closest('label');
    if (!label || event.target.closest('.select2-container, button, a')) return;
    const el = label.control;
    if (!el || el.tagName !== 'SELECT' || !$(el).data('select2')) return;
    event.preventDefault();
    if (!el.disabled) $(el).select2('open');
  }, true);
  function start() {
    scan(document);
    const pending = new Set();
    let scheduled = false;
    new MutationObserver(records => {
      records.forEach(record => record.addedNodes.forEach(node => {
        if (node.nodeType === 1 && (node.matches('select') || node.querySelector('select'))) pending.add(node);
      }));
      if (!pending.size || scheduled) return;
      scheduled = true;
      setTimeout(() => {
        scheduled = false;
        pending.forEach(node => { if (node.isConnected) scan(node); });
        pending.clear();
      }, 0);
    }).observe(document.body, {childList: true, subtree: true});
  }
  // Let module-specific DOM-ready handlers initialize first.
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', () => setTimeout(start, 0));
  else setTimeout(start, 0);
})(window.jQuery);
