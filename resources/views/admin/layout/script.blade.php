<!-- ===============================================-->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!--    JavaScripts--><!-- ===============================================-->
<script src="{{asset('/')}}admin/vendors/popper/popper.min.js"></script>
<script src="{{asset('/')}}admin/vendors/bootstrap/bootstrap.min.js"></script>
<script src="{{asset('/')}}admin/vendors/anchorjs/anchor.min.js"></script>
<script src="{{asset('/')}}admin/vendors/is/is.min.js"></script>
<script src="{{asset('/')}}admin/vendors/echarts/echarts.min.js"></script>
<script src="{{asset('/')}}admin/vendors/fontawesome/all.min.js"></script>
<script src="{{asset('/')}}admin/vendors/lodash/lodash.min.js"></script>
<script src="{{asset('/')}}admin/vendors/list.js/list.min.js"></script>
<script src="{{asset('/')}}admin/assets/js/theme.js"></script>

<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    // Check if there is a success message
    @if(session('success'))
    toastr.success("{{ session('success') }}", "Success");
    @endif

    // Check if there is an error message
    @if(session('error'))
    toastr.error("{{ session('error') }}", "Error");
    @endif
</script>
<script>
    $(document).ready(function() {
        $('.summernote').summernote({
            height: 200
        });
    });
</script>
<!-- Include CKEditor 5 from CDN -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<!-- Initialize it -->
<script>
    document.querySelectorAll('.ckeditor').forEach((element) => {
        ClassicEditor
            .create(element)
            .catch(error => {
                console.error(error);
            });
    });
</script>
<script>
    CKEDITOR.replace('long_description');
</script>
<!-- Summernote JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>

<!-- Initialize Summernote -->
<script>
    $(document).ready(function() {
        $('.summernote').summernote({
            height: 200
        });
    });
</script>
@stack('js')
