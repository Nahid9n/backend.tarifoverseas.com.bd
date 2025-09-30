@extends('admin.layout.app')
@section('title','Service List')
@section('body')
    <section class="pt-5">
        <div class="my-2 d-grid">
            <h5 class="fw-bold">Service List</h5>
            <div class="text-end">
                <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#create">+ Add New </button>
            </div>
        </div>
        <div class="table-responsive scrollbar">
            <table class="table table-hover table-active overflow-hidden text-center">
                <thead>
                <tr class="bg-dark">
                    <th class="text-white" scope="col">SL</th>
                    <th class="text-white"  scope="col">Type</th>
                    <th class="text-white"  scope="col">Name</th>
                    <th class="text-white"  scope="col">Slug</th>
                    <th class="text-white"  scope="col">Serial</th>
                    <th class="text-white" scope="col">Image</th>
                    <th class="text-white" scope="col">Status</th>
                    <th class="text-white" scope="col">Action</th>
                    <th class="text-white" scope="col">logs</th>
                </tr>
                </thead>
                <tbody>
                @foreach($services as $key => $service)
                <tr class="align-middle">
                    <td class="text-nowrap">
                        <div class="text-center">
                            <div class="ms-2 text-dark">{{$loop->iteration}}</div>
                        </div>
                    </td>
                    <td class="text-nowrap text-dark">{{$service->serviceType->name}}</td>
                    <td class="text-nowrap text-dark">{{$service->name}}</td>
                    <td class="text-nowrap text-dark">{{$service->slug}}</td>
                    <td class="text-nowrap text-dark">{{$service->serial}}</td>
                    <td class="text-nowrap">
                        <div class="avatar avatar-xl">
                            <img class="rounded-circle" src="{{asset($service->image)}}" alt="{{$service->name}}" />
                        </div>
                    </td>
                    <td>
                        <span class="badge badge rounded-pill d-block {{$service->status == 1 ? 'badge-subtle-success':'badge-subtle-danger'}} ">
                            <span class="">{{$service->status == 1 ? 'Active':'Inactive'}}</span>
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center">
                            <a href="" data-bs-toggle="modal" data-bs-target="#edit{{$key}}"   class="btn btn-success btn-sm float-start m-1">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.service.destroy',$service->id) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm float-start m-1" onclick="return confirm('Are you want to delete this !!!')">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                    <td class="text-nowrap text-dark">
                        <small>Created : {{$service->addedUser->name ?? ''}} {{ \Illuminate\Support\Carbon::make($service->created_at)->format('d M, Y') }}</small>
                        <br>
                        <small>Updated : {{$service->updatedUser->name ?? ''}} {{ \Illuminate\Support\Carbon::make($service->updated_at)->format('d M, Y') }}</small>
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
                                    <h4 class="mb-1" id="modalExampleDemoLabel">Create New service </h4>
                                </div>
                                <div class="p-4 pb-0">
                                    <form action="{{route('admin.service.update',$service->id)}}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="row">
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label" for="inputState">Visa Type <span class="text-danger">*</span></label>
                                                <select name="service_type_id" class="form-select" id="inputState" required>
                                                    <option disabled selected>Choose...</option>
                                                    @foreach($serviceTypes as $serviceType)
                                                        <option {{$serviceType->id == $service->service_type_id ? 'selected':''}} value="{{$serviceType->id}}">{{$serviceType->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label" for="image">Image (416 x 392)</label>
                                                <input name="image" class="form-control" id="image" type="file" />
                                                <img src="{{asset($service->image)}}" width="100" alt="">
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label" for="titleAdd">Name <span class="text-danger">*</span></label>
                                                <input  name="name" class="form-control titleEdit" value="{{$service->name}}" type="text" required />
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label" for="slugAdd">Slug <span class="text-danger">*</span></label>
                                                <input name="slug" class="form-control slugEdit" value="{{$service->slug}}" type="text" required />
                                            </div>
                                            <div class="col-12 mb-2">
                                                <label class="form-label" for="inputAddress">Short Description</label>
                                                <textarea class="form-control" name="short_description" id="" cols="30" rows="5">{{$service->short_description}}</textarea>
                                            </div>
                                            <div class="col-12 mb-2">
                                                <label class="form-label" for="long_description">Long Description</label>
                                                <textarea class="form-control summernote" name="long_description" id="long_description" cols="30" rows="5">{!! $service->long_description !!}</textarea>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <label class="form-label" for="serial">Serial</label>
                                                <input name="serial" value="{{$service->serial}}" class="form-control" id="serial" type="number" />
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <label class="form-label" for="status">status</label>
                                                <select name="status" class="form-select" id="status">
                                                    <option value="1" {{$service->status == 1 ? 'selected':''}}>Active</option>
                                                    <option value="0" {{$service->status == 0 ? 'selected':''}}>Inactive</option>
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
                        <h4 class="mb-1" id="modalExampleDemoLabel">Create New service </h4>
                    </div>
                    <div class="p-4 pb-0">
                        <form action="{{route('admin.service.store')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="inputState">Visa Type <span class="text-danger">*</span></label>
                                    <select name="service_type_id" class="form-select" id="inputState" required>
                                        <option disabled selected>Choose...</option>
                                        @foreach($serviceTypes as $serviceType)
                                            <option value="{{$serviceType->id}}">{{$serviceType->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="image">Image</label>
                                    <input name="image" class="form-control" id="image" type="file" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="titleAdd">Name <span class="text-danger">*</span></label>
                                    <input  name="name" class="form-control"  id="titleAdd" type="text" required />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="slugAdd">Slug <span class="text-danger">*</span></label>
                                    <input name="slug" class="form-control" id="slugAdd" type="text" required />
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label" for="inputAddress">Short Description</label>
                                    <textarea class="form-control" name="short_description" id="" cols="30" rows="5"></textarea>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label" for="long_description">Long Description</label>
                                    <textarea class="form-control summernote" name="long_description" id="long_description" cols="30" rows="5"></textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="serial">Serial</label>
                                    <input name="serial" class="form-control" id="serial" min="0" type="number" />
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label" for="status">status</label>
                                    <select name="status" class="form-select" id="status">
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
