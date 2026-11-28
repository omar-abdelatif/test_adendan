<script src="https://code.jquery.com/jquery-latest.min.js"></script>
@yield('site_scripts')
<script src="{{ asset('assets/frontend/js/lib/breaking-news-ticker.min.js') }}"></script>
<script src="{{ asset('js/share.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(Session::has('message'))
        var type = "{{ Session::get('alert-type','info') }}"
        switch(type){
            case 'info':
                toastr.info(" {{ Session::get('message') }} ");
                break;
            case 'success':
                toastr.success(" {{ Session::get('message') }} ");
                break;
            case 'warning':
                toastr.warning(" {{ Session::get('message') }} ");
                break;
            case 'error':
                toastr.error(" {{ Session::get('message') }} ");
                break;
        }
    @endif
</script>
<script src="{{ asset('assets/frontend/js/custom.js') }}"></script>
<script src="{{ asset('assets/site/js/copy.js') }}" defer></script>
