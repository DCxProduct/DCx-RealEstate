<script>
if (window.jQuery?.fn.dataTable) {
    const t = window.dcxT;
    jQuery.extend(true, jQuery.fn.dataTable.defaults, {language: {
        emptyTable:t('No data available in table'), zeroRecords:t('No matching records found'),
        processing:t('Processing...'), loadingRecords:t('Loading...'), search:t('Search:'),
        lengthMenu:t('Show _MENU_ entries'), info:t('Showing _START_ to _END_ of _TOTAL_ entries'),
        infoEmpty:t('Showing 0 to 0 of 0 entries'), infoFiltered:t('(filtered from _MAX_ total entries)'),
        paginate:{first:t('First'), last:t('Last'), next:t('Next'), previous:t('Previous')},
        aria:{sortAscending:t(': activate to sort column ascending'), sortDescending:t(': activate to sort column descending')},
        buttons:{copy:t('Copy'), print:t('Print'), copyTitle:t('Copy to clipboard'),
            copySuccess:{_:t('Copied %d rows to clipboard'), 1:t('Copied one row to clipboard')},
            copyKeys:t('Press ctrl or ⌘ + C to copy the table data to your system clipboard.')}
    }});
}
</script>
