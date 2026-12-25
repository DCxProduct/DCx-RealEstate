(function () {
    'use strict';
    const form = document.getElementById('geo-location-form');
    if (!form || form.dataset.editing === 'yes') return;
    const type = document.getElementById('geo-form-type');
    const parent = document.getElementById('geo-form-parent');
    const code = document.getElementById('geo-form-code');
    const image = document.getElementById('geo-form-image');
    const $parent = window.jQuery(parent);
    $parent.select2({
        width: '100%', placeholder: parent.dataset.placeholder, allowClear: true,
        ajax: {
            url: form.dataset.parentsUrl, dataType: 'json', delay: 250,
            data: params => ({type: type.value, q: params.term || '', page: params.page || 1}),
        },
    });
    type.addEventListener('change', () => {
        const province = type.value === 'province';
        form.action = type.selectedOptions[0].dataset.action;
        code.value = '';
        code.maxLength = Number(type.selectedOptions[0].dataset.digits);
        code.pattern = '[0-9]{1,' + code.maxLength + '}';
        const help = document.getElementById('geo-code-help');
        help.textContent = help.dataset.template.replace(':digits', code.maxLength);
        $parent.empty().append(new Option(parent.dataset.placeholder, '')).val('').trigger('change');
        parent.disabled = province;
        parent.required = !province;
        parent.closest('.adm-geo-parent-field').hidden = province;
        image.value = '';
        image.disabled = !province;
        image.closest('.adm-geo-image-field').hidden = !province;
    });
}());
