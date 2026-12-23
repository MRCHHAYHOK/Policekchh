<!-- Font Awesome Icons -->
<link rel="stylesheet" href="{{ asset('admin-lte/plugins/toastr/toastr.min.css') }}">
<!-- overlayScrollbars -->
{{-- <link rel="stylesheet" href="{{asset('admin-lte/plugins/overlayScrollbars/css/OverlayScrollbars.min.css')}}"> --}}
<!-- Theme style -->
<link rel="stylesheet" href="{{ asset('admin-lte/dist/css/adminlte.min.css') }}">
{{-- <link rel="stylesheet" href="{{ asset('admin-lte/plugins/datatables-bs4/css/dataTables.bootstrap4.css') }}"> --}}
<link rel="stylesheet" href="{{ asset('admin-lte/plugins/select2/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('admin-lte/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/style_css.css') }}">

{{-- <link href='https://api.mapbox.com/mapbox-gl-js/v2.9.1/mapbox-gl.css' rel='stylesheet' />
<script src='https://api.mapbox.com/mapbox-gl-js/v2.9.1/mapbox-gl.js'></script> --}}
<!-- Latest compiled and minified CSS -->

<!-- Optional theme -->
<!-- Latest compiled and minified JavaScript -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    integrity="sha512-...your-integrity-hash-here..." crossorigin="anonymous" />

<link rel=stylesheet href="http://fonts.googleapis.com/css?family=Khmer OS Siemreap">
<link href="https://fonts.googleapis.com/css?family=Khmer+OS+Siemreap&display=swap" rel="stylesheet">

<link rel="stylesheet"
    href="{{ asset('admin-lte/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">

<link rel="stylesheet" href="{{ asset('admin-lte/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
{{-- <link rel="stylesheet" href="https://cdn.datatables.net/2.0.3/css/dataTables.dataTables.css" /> --}}


<link rel="stylesheet" href="{{ asset('admin-lte/dist/css/adminlte.min.css?v=3.2.0') }}">

<link rel= "stylesheet" href="{{ asset('admin-lte/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">

<link rel="stylesheet" href="{{ asset('admin-lte/plugins/daterangepicker/daterangepicker.css') }}">
<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
<script src="{{ asset('admin-lte/plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap -->
<script src="{{ asset('admin-lte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- overlayScrollbars -->
<script src="{{ asset('admin-lte/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('admin-lte/dist/js/adminlte.js') }}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
<script src="https://cdn.rawgit.com/cozmo/jsQR/master/dist/jsQR.js"></script>
<script src="{{asset('admin-lte/plugins/daterangepicker/daterangepicker.js')}}"></script>
{{-- <script src="{{asset('datepicker/bootstrap-datepicker.min.js')}}"></script> --}}


{{-- DATAMAP --}}

{{-- <script type="text/javascript" src="{{asset('datamaps/src/js/components/d3/d3.min.js')}}"></script>
<script type="text/javascript" src="{{asset('datamaps/src/js/components/topojson/topojson.js')}}"></script>
<script type="text/javascript" src="{{asset('datamaps/dist/datamaps.khm.js')}}"></script> --}}
<!-- OPTIONAL SCRIPTS -->

<!-- PAGE PLUGINS -->
<!-- jQuery Mapael -->
{{-- <script src="{{asset('admin-lte/plugins/jquery-mousewheel/jquery.mousewheel.js')}}"></script>
<script src="{{asset('admin-lte/plugins/raphael/raphael.min.js')}}"></script>
<script src="{{asset('admin-lte/plugins/jquery-mapael/jquery.mapael.min.js')}}"></script>
<script src="{{asset('admin-lte/plugins/jquery-mapael/maps/usa_states.min.js')}}"></script> --}}
<!-- ChartJS -->
{{-- <script src="{{asset('admin-lte/plugins/chart.js/Chart.min.js')}}"></script> --}}
{{-- <script src="{{asset('admin-lte/plugins/select2/js/select2.full.min.js')}}"></script> --}}
<script src="{{ asset('admin-lte/plugins/toastr/toastr.min.js') }}"></script>

{{-- <script src="{{asset('datepicker/bootstrap-datepicker.min.js')}}"></script>  --}}
<!-- jquery-validation -->
<script src="{{ asset('admin-lte/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/jquery-validation/additional-methods.min.js') }}"></script>
{{-- <script src="{{asset('js/message_kh.js')}}"></script> --}}
<!--    -->
<!-- input mask -->
<!--Data Table Button Action-->
{{-- <script src="{{ asset('admin-lte/plugins/datatables/jquery.dataTables.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/datatables-bs4/js/dataTables.bootstrap4.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/datatables/dataTables.buttons.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/datatables/buttons.flash.min.js') }}"></script>
<script src="{{ asset('admin-lte/plugins/datatables/jszip.min.js') }}"></script> --}}
{{-- <script src="{{ asset('admin-lte/plugins/datatables/pdfmake.min.js')}}"></script> --}}
{{-- <script src="{{ asset('admin-lte/plugins/datatables/vfs_fonts.js') }}"></script>
    <script src="{{ asset('admin-lte/plugins/datatables/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('admin-lte/plugins/datatables/buttons.print.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.6.0/Chart.js"></script>
{{-- <script src="https://cdn.datatables.net/2.0.3/js/dataTables.js"></script> --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.0.1/dist/chart.umd.min.js"></script>
<script src="{{asset('admin-lte/dist/js/demo.js')}}"></script>  

<script>
(function () {
    var loading = false;

    function runPageScripts(root) {
        root.querySelectorAll('script').forEach(function (oldScript) {
            var script = document.createElement('script');
            Array.prototype.slice.call(oldScript.attributes).forEach(function (attribute) {
                script.setAttribute(attribute.name, attribute.value);
            });
            script.text = oldScript.textContent;
            oldScript.parentNode.replaceChild(script, oldScript);
        });

        if (window.AdminLTE && AdminLTE.Treeview) {
            document.querySelectorAll('[data-widget="treeview"]').forEach(function (menu) {
                new AdminLTE.Treeview(menu, { accordion: true });
            });
        }
    }

    function navigate(url, replaceState) {
        if (loading) return;
        loading = true;
        document.body.classList.add('app-page-loading');
        document.documentElement.classList.add('app-navigation-active');

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        }).then(function (response) {
            if (!response.ok) throw new Error('Navigation failed');
            return response.text();
        }).then(function (html) {
            var parsed = new DOMParser().parseFromString(html, 'text/html');
            document.title = parsed.title;
            document.body.innerHTML = parsed.body.innerHTML;

            if (!replaceState) {
                history.pushState({ smoothNavigation: true }, '', url);
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });
            document.body.classList.remove('app-page-loading');
            document.body.classList.add('app-view-enter');
            document.documentElement.classList.remove('app-navigation-active');
            runPageScripts(document.body);

            setTimeout(function () {
                document.body.classList.remove('app-view-enter');
            }, 280);
        }).catch(function () {
            document.body.classList.remove('app-page-loading');
            document.documentElement.classList.remove('app-navigation-active');
            window.location.assign(url);
        }).finally(function () {
            loading = false;
        });
    }

    document.addEventListener('click', function (event) {
        var link = event.target.closest('a');
        if (!link || event.defaultPrevented) return;
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        if (link.target === '_blank' || link.hasAttribute('download')) return;
        if (link.hasAttribute('data-widget') || link.hasAttribute('data-toggle')) return;

        var url;
        try {
            url = new URL(link.href, window.location.href);
        } catch (_) {
            return;
        }

        if (url.origin !== window.location.origin || url.hash) return;
        if (url.protocol !== 'http:' && url.protocol !== 'https:') return;
        if (link.classList.contains('small-box-footer')) return;

        event.preventDefault();
        navigate(url.pathname + url.search + url.hash, false);
    });

    window.addEventListener('popstate', function () {
        navigate(window.location.pathname + window.location.search, true);
    });
}());
</script>