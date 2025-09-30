@extends('admin.layout.app')
@section('title','Blog List')
@section('body')
    <section class="pt-5">
        <div class="my-2 d-grid">
            <h5 class="fw-bold">Blog List</h5>
            <div class="text-end">
                <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#create">+ Add New </button>
            </div>
        </div>
        <div class="table-responsive scrollbar">
            <table class="table table-hover table-active overflow-hidden text-center">
                <thead>
                <tr class="bg-dark">
                    <th class="text-white" scope="col">SL</th>
                    <th class="text-white"  scope="col">Title</th>
                    <th class="text-white"  scope="col">Serial</th>
                    <th class="text-white" scope="col">Image</th>
                    <th class="text-white" scope="col">Status</th>
                    <th class="text-white" scope="col">Action</th>
                    <th class="text-white" scope="col">logs</th>
                </tr>
                </thead>
                <tbody>
                @foreach($blogs as $key => $blog)
                    <tr class="align-middle">
                        <td class="text-nowrap">
                            <div class="text-center">
                                <div class="ms-2 text-dark">{{$loop->iteration}}</div>
                            </div>
                        </td>
                        <td class="text-nowrap text-dark">{{$blog->title}}</td>
                        <td class="text-nowrap text-dark">{{$blog->serial}}</td>
                        <td class="text-nowrap">
                            <div class="avatar avatar-xl">
                                <img class="rounded-circle" src="{{asset($blog->image)}}" alt="{{$blog->name}}" />
                            </div>
                        </td>
                        <td>
                        <span class="badge badge rounded-pill d-block {{$blog->status == 1 ? 'badge-subtle-success':'badge-subtle-danger'}} ">
                            <span class="">{{$blog->status == 1 ? 'Active':'Inactive'}}</span>
                        </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center">
                                <a href="" data-bs-toggle="modal" data-bs-target="#edit{{$key}}"   class="btn btn-success btn-sm float-start m-1">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <a href="" data-bs-toggle="modal" data-bs-target="#show{{$key}}"   class="btn btn-success btn-sm float-start m-1">
                                    <i class="fa fa-eye"></i>
                                </a>
                                <form action="{{ route('admin.blog.destroy',$blog->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm float-start m-1" onclick="return confirm('Are you want to delete this !!!')">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                        <td class="text-nowrap text-dark">
                            <small>Created : {{$blog->addedUser->name ?? ''}} {{ \Illuminate\Support\Carbon::make($blog->created_at)->format('d M, Y') }}</small>
                            <br>
                            <small>Updated : {{$blog->updatedUser->name ?? ''}} {{ \Illuminate\Support\Carbon::make($blog->updated_at)->format('d M, Y') }}</small>

                        </td>
                    </tr>
                    <div class="modal fade" id="edit{{$key}}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                            <div class="modal-content position-relative">
                                <div class="position-absolute top-0 end-0 mt-2 me-2 z-1">
                                    <button class="btn-close btn btn-sm btn-circle d-flex flex-center transition-base" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-0">
                                    <div class="rounded-top-3 py-3 ps-4 pe-6 bg-body-tertiary">
                                        <h4 class="mb-1" id="modalExampleDemoLabel">Update Blog </h4>
                                    </div>
                                    <div class="p-4 pb-0">
                                        <form action="{{route('admin.blog.update', $blog->id)}}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="row">
                                                <div class="col-12 mb-2">
                                                    <label class="form-label">Title <span class="text-danger">*</span></label>
                                                    <input name="title" class="form-control titleEdit" value="{{$blog->title}}" type="text" required />
                                                </div>
                                                <div class="col-12 mb-2">
                                                    <label class="form-label">Slug <span class="text-danger">*</span></label>
                                                    <input name="slug" class="form-control slugEdit" value="{{$blog->slug}}" type="text" required />
                                                </div>
                                                <div class="col-6 mb-2">
                                                    <label class="col-form-label" for="recipient-name">Serial No</label>
                                                    <input  name="serial" class="form-control" value="{{$blog->serial}}" id="recipient-name" placeholder="serial no" min="0" type="number" />
                                                </div>
                                                <div class="col-6 mb-2">
                                                    <label class="col-form-label" for="ImageAdd">Image</label>
                                                    <input name="image" class="form-control" id="ImageAdd" type="file" />
                                                    <img src="{{asset($blog->image)}}" width="100" alt="">
                                                </div>
                                                <div class="col-12 mb-2">
                                                    <label class="col-form-label" for="message-text">Short Description</label>
                                                    <textarea name="short_description" placeholder="Short Description" cols="30" rows="4" class="form-control" id="message-text">{{$blog->short_description}}</textarea>
                                                </div>
                                                <div class="col-12 mb-2">
                                                    <label class="col-form-label" for="message-text">Long Description</label>
                                                    <textarea name="long_description" placeholder="description" class="form-control summernote" id="message-text">{{$blog->long_description}}</textarea>
                                                </div>
                                                <div class="col-6 mb-2">
                                                    <label class="col-form-label" for="published_dateAdd">Publishing Date</label>
                                                    <input name="published_date" value="{{$blog->published_date}}" class="form-control" id="published_dateAdd" type="date" />
                                                </div>
                                                <div class="col-6 mb-2">
                                                    <label class="col-form-label" for="message-text">Status</label>
                                                    <select class="form-control" name="status" id="">
                                                        <option value="1" {{$blog->status == 1 ? 'selected':''}}>Active</option>
                                                        <option value="0" {{$blog->status == 0 ? 'selected':''}}>Inactive</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                                                <button class="btn btn-primary" type="submit">Save </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="show{{$key}}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                            <div class="modal-content position-relative">
                                <div class="position-absolute top-0 end-0 mt-2 me-2 z-1">
                                    <button class="btn-close btn btn-sm btn-circle d-flex flex-center transition-base" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-0">
                                    <div class="rounded-top-3 py-3 ps-4 pe-6 bg-body-tertiary">
                                        <h4 class="mb-1" id="modalExampleDemoLabel">{{$blog->title}}</h4>
                                    </div>
                                    <div class="p-4">
                                        <div class="row my-2">
                                            <div class="col-md-6">
                                                <img src="{{asset($blog->image)}}" class="img-fluid" alt="{{$blog->title}}">
                                            </div>
                                            <div class="col-md-6">
                                                <h4>Title : {{$blog->title}}</h4>
                                                <h5 class="text-muted">Slug : {{$blog->slug}}</h5>
                                                <p class="text-muted mb-0"><span class="fw-bold">Published Date : </span>{{$blog->published_date}}</p>
                                                <p class="text-muted mb-0"><span class="fw-bold">Serial : </span>{{$blog->serial}}</p>
                                                <p class="text-muted mb-0"><span class="fw-bold">Created : </span>{{$blog->addedUser->name ?? ''}} {{ \Illuminate\Support\Carbon::make($blog->created_at)->format('d M, Y') }}</p>
                                                <p class="text-muted mb-0"><span class="fw-bold">Last Update : </span>{{$blog->updatedUser->name ?? ''}} {{ \Illuminate\Support\Carbon::make($blog->updated_at)->format('d M, Y') }}</p>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="p-4">
                                                <h3>Short Description</h3>
                                                <p>{{$blog->short_description}}</p>
                                            </div>
                                            <div class="p-4">
                                                <h3>Long Description</h3>
                                                {!! $blog->long_description !!}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
    <div class="modal fade" id="create" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
            <div class="modal-content position-relative">
                <div class="position-absolute top-0 end-0 mt-2 me-2 z-1">
                    <button class="btn-close btn btn-sm btn-circle d-flex flex-center transition-base" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="rounded-top-3 py-3 ps-4 pe-6 bg-body-tertiary">
                        <h4 class="mb-1" id="modalExampleDemoLabel">Add A New Blog </h4>
                    </div>
                    <div class="p-4 pb-0">
                        <form action="{{route('admin.blog.store')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-12 mb-2">
                                    <label class="form-label" for="titleAdd">Title <span class="text-danger">*</span></label>
                                    <input name="title" class="form-control" id="titleAdd" type="text" required />
                                </div>
                                <div class="col-12 mb-2">
                                    <label class="form-label" for="slugAdd">Slug <span class="text-danger">*</span></label>
                                    <input name="slug" class="form-control" id="slugAdd" type="text" required />
                                </div>
                                <div class="col-6 mb-2">
                                    <label class="col-form-label" for="recipient-name">Serial No</label>
                                    <input  name="serial" class="form-control" id="recipient-name" placeholder="serial no" min="0" type="number" />
                                </div>
                                <div class="col-6 mb-2">
                                    <label class="col-form-label" for="ImageAdd">Image</label>
                                    <input name="image" class="form-control" id="ImageAdd" type="file" />
                                </div>
                                <div class="col-12 mb-2">
                                    <label class="col-form-label" for="message-text">Short Description</label>
                                    <textarea name="short_description" placeholder="Short Description" cols="30" rows="4" class="form-control" id="message-text"></textarea>
                                </div>
                                <div class="col-12 mb-2">
                                    <label class="col-form-label" for="message-text">Long Description</label>
                                    <textarea name="long_description" placeholder="description" class="form-control summernote" id="message-text"></textarea>
                                </div>
                                <div class="col-6 mb-2">
                                    <label class="col-form-label" for="published_dateAdd">Publishing Date</label>
                                    <input name="published_date" class="form-control" id="published_dateAdd" type="date" />
                                </div>
                                <div class="col-6 mb-2">
                                    <label class="col-form-label" for="message-text">Status</label>
                                    <select class="form-control" name="status" id="">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                                <button class="btn btn-primary" type="submit">Save </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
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
