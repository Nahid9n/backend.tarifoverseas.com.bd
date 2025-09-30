@extends('admin.layout.app')
@section('title','Facilities List')
@section('body')
    <section class="pt-5">
        <div class="my-2 d-grid">
            <h5 class="fw-bold">Facilities List</h5>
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
                    <th class="text-white"  scope="col">Icon</th>
                    <th class="text-white" scope="col">Status</th>
                    <th class="text-white" scope="col">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($facilities as $key => $facility)
                    <tr class="align-middle">
                        <td class="text-nowrap">
                            <div class="text-center">
                                <div class="ms-2 text-dark">{{$loop->iteration}}</div>
                            </div>
                        </td>
                        <td class="text-nowrap text-dark"><small>{{$facility->title ?? ''}}</small></td>
                        <td class="text-nowrap">
                            <div class="avatar avatar-xl">
                                <img class="rounded-circle" src="{{asset($facility->icon)}}" alt="{{$facility->title}}" />
                            </div>
                        </td>
                        <td class="text-nowrap">
                            <span class="badge badge rounded-pill d-block {{$facility->status == 1 ? 'badge-subtle-success':'badge-subtle-danger'}} ">
                                <span class="">{{$facility->status == 1 ? 'Active':'Inactive'}}</span>
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center">
                                <a href="" data-bs-toggle="modal" data-bs-target="#edit{{$key}}"   class="btn btn-success btn-sm float-start m-1">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <a href="" data-bs-toggle="modal" data-bs-target="#show{{$key}}"   class="btn btn-info btn-sm float-start m-1">
                                    <i class="fa fa-eye"></i>
                                </a>
                                <form action="{{ route('admin.facility.destroy',$facility->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm float-start m-1" onclick="return confirm('Are you want to delete this !!!')">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <div class="modal fade" id="edit{{$key}}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                            <div class="modal-content position-relative">
                                <div class="position-absolute top-0 end-0 mt-2 me-2 z-1">
                                    <button class="btn-close btn btn-sm btn-circle d-flex flex-center transition-base" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-0">
                                    <div class="rounded-top-3 py-3 ps-4 pe-6 bg-body-tertiary">
                                        <h4 class="mb-1" id="modalExampleDemoLabel">Update facilities </h4>
                                    </div>
                                    <div class="p-4 pb-0">
                                        <form action="{{route('admin.facility.update', $facility->id)}}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="mb-3">
                                                <label class="col-form-label" for="recipient-name">Title <span class="text-danger">*</span></label>
                                                <input class="form-control" value="{{$facility->title}}" name="title" type="text" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="col-form-label" for="details">Details</label>
                                                <textarea class="form-control" name="details" id="details" cols="30" rows="5">{{$facility->details}}</textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="col-form-label" for="recipient-name">Icon</label>
                                                <input class="form-control" name="icon" type="file">
                                                <img src="{{asset($facility->icon)}}" width="100" alt="">
                                            </div>
                                            <div class="mb-3">
                                                <label class="col-form-label" for="message-text">Status</label>
                                                <select class="form-control" name="status" id="">
                                                    <option value="1" {{$facility->status == 1 ? 'selected':''}}>Active</option>
                                                    <option value="0" {{$facility->status == 0 ? 'selected':''}}>Inactive</option>
                                                </select>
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
                        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                            <div class="modal-content position-relative">
                                <div class="position-absolute top-0 end-0 mt-2 me-2 z-1">
                                    <button class="btn-close btn btn-sm btn-circle d-flex flex-center transition-base" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-0 text-center">
                                    <div class="rounded-top-3 py-3 ps-4 pe-6 bg-body-tertiary">
                                        <img src="{{asset($facility->icon)}}" alt="">
                                    </div>
                                    <div class="rounded-top-3 py-3 ps-4 pe-6 bg-body-tertiary">
                                        <h4 class="mb-1" id="modalExampleDemoLabel">{{$facility->title}}</h4>
                                    </div>
                                    <div class="rounded-top-3 py-3 ps-4 pe-6 bg-body-tertiary">
                                        <p class="mb-1" id="modalExampleDemoLabel">{!! $facility->details !!}</p>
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
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document" style="">
            <div class="modal-content position-relative">
                <div class="position-absolute top-0 end-0 mt-2 me-2 z-1">
                    <button class="btn-close btn btn-sm btn-circle d-flex flex-center transition-base" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="rounded-top-3 py-3 ps-4 pe-6 bg-body-tertiary">
                        <h4 class="mb-1" id="modalExampleDemoLabel">Create New facilities </h4>
                    </div>
                    <div class="p-4 pb-0">
                        <form action="{{route('admin.facility.store')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="col-form-label" for="recipient-name">Title <span class="text-danger">*</span></label>
                                <input class="form-control" name="title" type="text" required>
                            </div>
                            <div class="mb-3">
                                <label class="col-form-label" for="details">Details</label>
                                <textarea class="form-control" name="details" id="details" cols="30" rows="5"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="col-form-label" for="recipient-name">Icon <span class="text-danger">*</span></label>
                                <input class="form-control" name="icon" type="file" required>
                            </div>
                            <div class="mb-3">
                                <label class="col-form-label" for="message-text">Status</label>
                                <select class="form-control" name="status" id="">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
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
