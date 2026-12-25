(function () {
    'use strict';
    const root = document.getElementById('valuation-location-fields');
    if (!root) return;
    const fields = ['province','district','commune','village'].map(id => document.getElementById(id));
    const error = document.getElementById('valuation-geo-error');
    const address = document.getElementById('address');
    const pending = [];
    fields.forEach((field,index) => field.addEventListener('change', async () => {
        for (let child=index+1; child<fields.length; child++) {
            pending[child]?.abort();
            fields[child].replaceChildren(new Option(fields[child].options[0].text, ''));
            fields[child].disabled = true;
        }
        address.value = [...fields].reverse().filter(item => item.value).map(item => item.options[item.selectedIndex].text.trim()).join(', ');
        error.hidden = true;
        if (index === 3 || !field.value) return;
        const child = fields[index+1], code = field.value, controller = new AbortController();
        pending[index+1] = controller;
        try {
            const template = root.dataset[['districtsUrl','communesUrl','villagesUrl'][index]];
            const response = await fetch(template.replace('__code__',encodeURIComponent(code)), {signal:controller.signal,headers:{Accept:'application/json'}});
            if (!response.ok) throw new Error('Location list unavailable');
            const rows = await response.json();
            if (field.value !== code || controller.signal.aborted) return;
            rows.forEach(row => child.add(new Option(row.name || row.name_en,row.code)));
            child.disabled = rows.length === 0;
        } catch (failure) {
            if (failure.name !== 'AbortError') { error.textContent=root.dataset.error; error.hidden=false; }
        }
    }));
}());
