

<div class="modal fade" tabindex="-1" role="dialog" id="deleteModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('dash.Item Delete Confirmation') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>{{ __('dash.Are You sure delete this item ?') }}</p>
            </div>
            <div class="modal-footer bg-whitesmoke br">
                <form id="deleteForm" action="" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-danger" data-dismiss="modal">{{ __('dash.Close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('dash.Yes, Delete') }}</button>
                </form>
            </div>
        </div>
    </div>
</div>



    <!-- BEGIN: Footer-->
    <footer class="footer footer-static footer-light">
        <p class="clearfix mb-0"><span class="float-md-start d-block d-md-inline-block mt-25">COPYRIGHT &copy; 2025 <span class="d-none d-sm-inline-block"> جميع الحقوق محفوظة </span><a class="ms-25" href=" " target="_blank"> سداد    </a></span><span class="float-md-end d-none d-md-block"> <i data-feather="heart"></i></span></p>
    </footer>
    <button class="btn btn-primary btn-icon scroll-top" type="button"><i data-feather="arrow-up"></i></button>
    <!-- END: Footer-->

    <script src="{{ asset('backend/js/jquery-3.7.0.min.js') }}"></script>

    <!-- BEGIN: Vendor JS-->
    <script src="{{ asset('backend/vendors/js/vendors.min.js') }}"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
    <script src="{{ asset('backend/vendors/js/jkanban/jkanban.min.js') }}"></script>
    <script src="{{ asset('backend/vendors/js/forms/select/select2.full.min.js') }}"></script>
    <script src="{{ asset('backend/vendors/js/pickers/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('backend/vendors/js/editors/quill/katex.min.js') }}"></script>
    <script src="{{ asset('backend/vendors/js/editors/quill/highlight.min.js') }}"></script>
    <script src="{{ asset('backend/vendors/js/editors/quill/quill.min.js') }}"></script>
    <script src="{{ asset('backend/vendors/js/forms/validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('backend/vendors/js/extensions/toastr.min.js') }}"></script>

    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Theme JS-->
    <script src="{{ asset('backend/js/core/app-menu.js') }}"></script>
    <script src="{{ asset('backend/js/core/app.js') }}"></script>
    <!-- END: Theme JS-->

    <!-- BEGIN: Page JS-->
     <!-- END: Page JS-->



<script>
    @if (Session::has('messege'))
        var type = "{{ Session::get('alert-type', 'info') }}"
        switch (type) {
            case 'info':
                toastr['info']("{{ Session::get('messege') }}");
                break;
            case 'success':
                toastr['success']("{{ Session::get('messege') }}");
                break;
            case 'warning':
                toastr['warning']("{{ Session::get('messege') }}");
                break;
            case 'error':
                toastr['error']("{{ Session::get('messege') }}");
                break;
        }
    @endif
</script>

@if ($errors->any())
    @foreach ($errors->all() as $error)
        <script>
            toastr['error']('{{ $error }}');
        </script>
    @endforeach
@endif

@stack('js')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        let notification = localStorage.getItem('notification');
        if (notification) {
            toastr['success'](notification);
            localStorage.removeItem('notification');

        }
    });
</script>

    <script>
        $(window).on('load', function() {
            if (feather) {
                feather.replace({
                    width: 14,
                    height: 14
                });
            }
        })
    </script>
    <script>
  if ("serviceWorker" in navigator) {
    window.addEventListener("load", function() {
      navigator.serviceWorker.register("/sw.js")
        .then(() => console.log("✅ Service Worker Registered"))
        .catch(err => console.error("Service Worker Error:", err));
    });
  }
</script>

</body>
<!-- END: Body-->

</html>
