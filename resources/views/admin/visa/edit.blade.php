@extends('admin.layout.app')
@section('title','Edit Visa')
@section('body')
    <section class="pt-5">
        <div class="my-2 d-grid">
            <h5 class="fw-bold">Update Visa</h5>
            <div class="text-end">
                <a class="btn btn-primary" href="{{route('admin.visa.index')}}"> Visa List </a>
            </div>
        </div>
        <div class="">
            <form action="{{route('admin.visa.update',$visa->id)}}" method="post" class="row g-3" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="col-md-6">
                    <label class="form-label" for="inputState">Visa Type <span class="text-danger">*</span></label>
                    <select name="visa_type_id" class="form-select" id="inputState" required>
                        <option disabled selected>Choose...</option>
                        @foreach($visaTypes as $visaType)
                            <option {{$visaType->id == $visa->visa_type_id ? 'selected':''}} value="{{$visaType->id}}">{{$visaType->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="image">Image (416 x 392)</label>
                    <input name="image" class="form-control" id="image" type="file" />
                    <img src="{{asset($visa->image)}}" width="100" alt="">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="titleAdd">Name <span class="text-danger">*</span></label>
                    <input  name="name" class="form-control" value="{{$visa->name}}" id="titleAdd" type="text" required />
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="slugAdd">Slug <span class="text-danger">*</span></label>
                    <input name="slug" class="form-control" value="{{$visa->slug}}" id="slugAdd" type="text" required />
                </div>
                <div class="col-12">
                    <label class="form-label" for="inputAddress">Short Description</label>
                    <textarea class="form-control" name="short_description" id="" cols="30" rows="5">{{$visa->short_description}}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label" for="long_description">Long Description</label>
                    <textarea class="form-control summernote" name="long_description" id="long_description" cols="30" rows="5">{!! $visa->long_description !!}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="serial">Serial</label>
                    <input name="serial" value="{{$visa->serial}}" class="form-control" id="serial" type="number" />
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="status">status</label>
                    <select name="status" class="form-select" id="status">
                        <option value="1" {{$visa->status == 1 ? 'selected':''}}>Active</option>
                        <option value="0" {{$visa->status == 0 ? 'selected':''}}>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <button class="btn btn-primary" type="submit">Save</button>
                </div>
            </form>
        </div>
    </section>

    <script>
        function slugify(text) {
            return text
                .toString()
                .toLowerCase()
                .trim()
                .replace(/\s+/g, '-')        // Replace spaces with -
                .replace(/[^\w\-]+/g, '')    // Remove all non-word chars
                .replace(/\-\-+/g, '-');     // Replace multiple - with single -
        }

        document.getElementById('type_name').addEventListener('input', function() {
            const slug = slugify(this.value);
            document.getElementById('slug').value = slug;
        });
    </script>
@endsection
@push('js')
    <script>
        $(document).ready(function() {
            $('#titleAdd').on('keyup', function() {
                let title = $(this).val();
                let slug = title.toLowerCase()
                    .replace(/\s+/g, '-');
                $('#slugAdd').val(slug);
            });
            $('.titleEdit').on('keyup', function() {
                let title = $(this).val();
                let slug = title.toLowerCase().replace(/\s+/g, '-');          // Replace multiple dashes with one
                $('.slugEdit').val(slug);
            });

        });
    </script>
@endpush

