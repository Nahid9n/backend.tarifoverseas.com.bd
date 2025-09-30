@extends('admin.layout.app')
@section('title','Office List')
@section('body')
    <section class="pt-5">
        <div class="my-2 d-grid">
            <h5 class="fw-bold">Office List</h5>
            <div class="text-end">
                <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#create">+ Add New </button>
            </div>
        </div>
        <div class="table-responsive scrollbar">
            <table class="table table-hover table-active overflow-hidden text-center">
                <thead>
                <tr class="bg-dark">
                    <th class="text-white" scope="col">SL</th>
                    <th class="text-white"  scope="col">Name</th>
                    <th class="text-white"  scope="col">Location</th>
                    <th class="text-white"  scope="col">Image</th>
                    <th class="text-white"  scope="col">Contact</th>
                    <th class="text-white"  scope="col">Serial</th>
                    <th class="text-white" scope="col">Status</th>
                    <th class="text-white" scope="col">Action</th>
                    <th class="text-white" scope="col">Log</th>
                </tr>
                </thead>
                <tbody>
                @foreach($offices as $key => $office)
                <tr class="align-middle">
                    <td class="text-nowrap">
                        <div class="text-center">
                            <div class="ms-2 text-dark">{{$loop->iteration}}</div>
                        </div>
                    </td>
                    <td class="text-nowrap text-dark">{{$office->name}}</td>
                    <td class="text-nowrap text-dark">{{$office->location}}</td>
                    <td class="text-nowrap">
                        <div class="avatar avatar-xl">
                            <img class="rounded-circle" src="{{asset($office->image)}}" alt="{{$office->name}}" />
                        </div>
                    </td>
                    <td class="text-nowrap text-dark">{{$office->contact}}</td>
                    <td class="text-nowrap text-dark">{{$office->serial}}</td>
                    <td>
                        <span class="badge badge rounded-pill d-block {{$office->status == 1 ? 'badge-subtle-success':'badge-subtle-danger'}} ">
                            <span class="">{{$office->status == 1 ? 'Active':'Inactive'}}</span>
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center">
                            <a href="" data-bs-toggle="modal" data-bs-target="#edit{{$key}}"   class="btn btn-success btn-sm float-start m-1">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.office.destroy',$office->id) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm float-start m-1" onclick="return confirm('Are you want to delete this !!!')">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                    <td class="text-nowrap text-dark">
                        <small>Created : {{$office->addedUser->name ?? ''}} {{ \Illuminate\Support\Carbon::make($office->created_at)->format('d M, Y') }}</small>
                        <br>
                        <small>Updated : {{$office->updatedUser->name ?? ''}} {{ \Illuminate\Support\Carbon::make($office->updated_at)->format('d M, Y') }}</small>

                    </td>
                </tr>
                <div class="modal fade" id="edit{{$key}}" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-lg  modal-dialog-centered" role="document">
                        <div class="modal-content position-relative">
                            <div class="position-absolute top-0 end-0 mt-2 me-2 z-1">
                                <button class="btn-close btn btn-sm btn-circle d-flex flex-center transition-base" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-0">
                                <div class="rounded-top-3 py-3 ps-4 pe-6 bg-body-tertiary">
                                    <h4 class="mb-1" id="modalExampleDemoLabel">Update Office </h4>
                                </div>
                                <div class="p-4 pb-0">
                                    <form action="{{route('admin.office.update', $office->id)}}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="mb-3">
                                            <label class="col-form-label" for="recipient-name">Office Name <span class="text-danger">*</span></label>
                                            <input required name="name" value="{{$office->name}}" class="form-control" id="recipient-name" placeholder="name" type="text" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="col-form-label" for="recipient-name">Location</label>
                                            <textarea class="form-control" name="location" id="" cols="30" rows="3" placeholder="Location">{{$office->location}}</textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="col-form-label" for="recipient-name">Image</label>
                                            <input name="image" class="form-control" id="recipient-name" placeholder="name" type="file" />
                                            <img src="{{asset($office->image)}}" width="100" alt="">
                                        </div>
                                        <div class="mb-3">
                                            <label class="col-form-label" for="recipient-name">Contact</label>
                                            <input name="contact" value="{{$office->contact}}" class="form-control" id="recipient-name" placeholder="Contact" type="text" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="col-form-label" for="recipient-name">Serial</label>
                                            <input name="serial" value="{{$office->serial}}" class="form-control" id="recipient-name" placeholder="Serial No" type="number" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="col-form-label" for="message-text">Status</label>
                                            <select class="form-control" name="status" id="">
                                                <option value="1" {{$office->status == 1 ? 'selected':''}}>Active</option>
                                                <option value="0" {{$office->status == 0 ? 'selected':''}}>Inactive</option>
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
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
    <div class="modal fade" id="create" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content position-relative">
                <div class="position-absolute top-0 end-0 mt-2 me-2 z-1">
                    <button class="btn-close btn btn-sm btn-circle d-flex flex-center transition-base" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="rounded-top-3 py-3 ps-4 pe-6 bg-body-tertiary">
                        <h4 class="mb-1" id="modalExampleDemoLabel">Create New Office </h4>
                    </div>
                    <div class="p-4 pb-0">
                        <form action="{{route('admin.office.store')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="col-form-label" for="recipient-name">Office Name <span class="text-danger">*</span></label>
                                <input required name="name" class="form-control" id="recipient-name" placeholder="name" type="text" />
                            </div>
                            <div class="mb-3">
                                <label class="col-form-label" for="recipient-name">Location</label>
                                <textarea class="form-control" name="location" id="" cols="30" rows="3" placeholder="Location"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="col-form-label" for="recipient-name">Image</label>
                                <input name="image" class="form-control" id="recipient-name" placeholder="name" type="file" />
                            </div>
                            <div class="mb-3">
                                <label class="col-form-label" for="recipient-name">Contact</label>
                                <input name="contact" class="form-control" id="recipient-name" placeholder="Contact" type="text" />
                            </div>
                            <div class="mb-3">
                                <label class="col-form-label" for="recipient-name">Serial</label>
                                <input name="serial" class="form-control" id="recipient-name" placeholder="Serial No" type="number" />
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
