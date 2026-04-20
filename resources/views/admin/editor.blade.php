<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimal-ui"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-barstyle" content="black-translucent">
    <link rel="apple-touch-icon" href="{{ asset('main/images/fav-icon/icon.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="mobile-web-app-capable" content="yes">
    <link rel="shortcut icon" sizes="196x196" href="{{ asset('main/images/fav-icon/icon.png') }}">

    <title>✏️ {{ $page->{'title_'.$lang} }}</title>
    
    <!-- Start of GrapeJS styles -->
    <link href="https://unpkg.com/grapesjs/dist/css/grapes.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.2/dist/sweetalert2.min.css">
    <script src="{{ asset('main/vendor/jquery.min.js') }}"></script>
    

</head>

<body >
    <div id="gjs"></div>

<?php
    preg_match('/<style>(.*?)<\/style>/s', $content, $matches);
    $css = $matches[1] ?? '';
    $html = preg_replace('/<style>.*?<\/style>/s', '', $content);
?>


<!-- Start of Builder scripts -->
<script src="https://unpkg.com/grapesjs"></script>
<script src="https://cdn.jsdelivr.net/npm/grapesjs-blocks-basic@1.0.2/dist/index.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/grapesjs-blocks-bootstrap4@0.2.5/dist/grapesjs-blocks-bootstrap4.min.js"></script>
<!-- End of Builder scripts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.2/dist/sweetalert2.all.min.js"></script>

<script type="text/javascript">
    var editor = grapesjs.init({
        container : '#gjs',
        plugins: ['grapesjs-blocks-bootstrap4','gjs-blocks-basic'],
        canvas: {
            styles: [
                '{{ asset("main/css/bootstrap.min.css") }}',
                '{{ asset("main/css/style.css") }}',
                '{{ asset("main/css/responsive.css") }}',
                'https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css',
            ],
            scripts: [
                '{{ asset("main/vendor/jquery.min.js") }}',
                '{{ asset("main/js/theme.js") }}',
                '{{ asset("main/vendor/bootstrap/js/bootstrap.bundle.min.js") }}',
                '{{ asset("main/vendor/wow/wow.min.js") }}',
                '{{ asset("main/vendor/slick/slick.min.js") }}',
                '{{ asset("main/vendor/fancybox/fancybox.umd.js") }}',
                '{{ asset("main/vendor/jquery.lazy.min.js") }}',
                '{{ asset("main/vendor/jquery.counterup.min.js") }}',
                '{{ asset("main/vendor/jquery.waypoints.min.js") }}',
                '{{ asset("main/vendor/nice-select/jquery.nice-select.min.js") }}',
                '{{ asset("main/vendor/validator.js") }}',
                '{{ asset("main/vendor/isotope.pkgd.min.js") }}',
                'https://code.jquery.com/ui/1.13.2/jquery-ui.min.js'
            ],
        }
    });

    editor.Panels.addButton('options', {
        id: 'save-button',
        className: 'fa fa-save',
        command: 'save-command',
        attributes: { title: 'Save' },
    });
    editor.DomComponents.clear();
    editor.CssComposer.clear();

    localStorage.clear(); // Clear local storage
sessionStorage.clear(); // Clear session storage, if used

    // Set new content
    editor.setComponents(`{!! $html !!}`);
    editor.setStyle(`{!! $css !!}`);

    editor.setStyle(`{!! $css !!}`);

    editor.on('load', () => {
        const iframeWin = editor.Canvas.getWindow();
        const iframeDoc = editor.Canvas.getDocument();

        // Helper to inject scripts dynamically
        const loadScript = (src, callback) => {
            const script = iframeDoc.createElement('script');
            script.src = src;
            script.onload = callback || function () {};
            iframeDoc.body.appendChild(script);
        };

        if (iframeWin && iframeWin.jQuery) {
            if (typeof iframeWin.themeJsInit === 'function') {
                iframeWin.themeJsInit(); // Run directly if function exists
            } else {
                try {
                    // First inject jquery.lazy.min.js
                    loadScript('{{ asset("main/js/theme.js") }}', () => {
                        console.log("theme.js loaded inside iframe");
                    });
                } catch (e) {
                    console.error("Script injection failed:", e);
                }
            }
        }
    });


    // Define save command
    editor.Commands.add('save-command', {
        run(editor) {
            const html = editor.getHtml();
            const css = `<style>${editor.getCss()}</style>`;
            const content = html + css;
            var xhr = $.ajax({
                type: "POST",
                url: "<?php echo route("admin.update-content"); ?>",
                data: {
                    "_token": '{{ csrf_token() }}',
                    "page_id": '{{ $page->id }}',
                    "content": content,
                    "lang": '{{ $lang }}',
                },
                success: function (result) {
                    var obj_result = result;
                    if (obj_result.stat == 'success') {
                        Swal.fire({
                          title: "Success",
                          text: obj_result.msg,
                          icon: "success"
                        });
                    } else {
                        Swal.fire({
                          title: "Oops!",
                          text: obj_result.msg,
                          icon: "error"
                        });
                    }
                }
            });
        }
    });
</script>
</body>
</html>
