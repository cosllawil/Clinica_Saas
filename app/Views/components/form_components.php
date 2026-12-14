<?php

if (!function_exists('renderInput')) {
    function renderInput($label, $name, $icon, $placeholder = '', $type = 'text', $additionalAttributes = '')
    {
        $html = '<div>';
        $label = ($name === 'ins_Nombre') ? 'Insumo' : $label;
        $html .= '<label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">' . htmlspecialchars($label) . '</label>';
        $html .= '<div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">';
        $html .= '<span class="text-[#647892] dark:text-slate-400 shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">';
        $html .= '<i data-lucide="' . htmlspecialchars($icon) . '" class="w-[18px] h-[18px]"></i>';
        $html .= '</span>';
        $html .= '<input type="' . htmlspecialchars($type) . '" name="' . htmlspecialchars($name) . '" placeholder="' . htmlspecialchars($placeholder) . '" class="w-full h-full border-0 outline-none focus:ring-0 p-0 text-sm text-[#243b5e] dark:text-slate-200 placeholder:text-[#7487a0] dark:placeholder:text-slate-500 bg-transparent ml-1 transition-colors dark:[color-scheme:dark]" ' . $additionalAttributes . '>';
        $html .= '</div></div>';
        return $html;
    }
}

if (!function_exists('renderSelect')) {
    function renderSelect($label, $name, $icon, $optionsHtml, $additionalAttributes = '', $selectClass = 'historia-select2')
    {
        $html = '<div>';
        $html .= '<label class="block text-[13.5px] font-semibold text-slate-700 dark:text-slate-300 mb-1.5 transition-colors">' . htmlspecialchars($label) . '</label>';
        $html .= '<div class="flex items-center border-[1.5px] border-[#d7e0eb] dark:border-slate-700/80 rounded-lg h-[45px] px-[12px] bg-white dark:bg-[#0f172a] transition-colors focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">';
        $html .= '<span class="text-[#647892] dark:text-slate-400 shrink-0 flex items-center justify-center transition-colors" style="width: 24px; height: 24px;">';
        $html .= '<i data-lucide="' . htmlspecialchars($icon) . '" class="w-[18px] h-[18px]"></i>';
        $html .= '</span>';
        $html .= '<div class="flex-1 ml-1 relative flex items-center" style="min-width: 0;">';
        $html .= '<select name="' . htmlspecialchars($name) . '" id="' . htmlspecialchars($name) . '" class="' . htmlspecialchars($selectClass) . ' w-full bg-transparent dark:text-slate-200 outline-none" ' . $additionalAttributes . '>';
        $html .= $optionsHtml;
        $html .= '</select>';
        $html .= '<span class="text-[#647892] dark:text-slate-400 pointer-events-none absolute right-[4px] transition-colors">';
        $html .= '<i data-lucide="chevron-down" class="w-4 h-4"></i>';
        $html .= '</span>';
        $html .= '</div></div></div>';
        return $html;
    }
}
