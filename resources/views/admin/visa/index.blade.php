@extends('admin.layout.app')
@section('title','Visa List')
@section('body')
    <section class="pt-5">
        <div class="my-2 d-grid">
            <h5 class="fw-bold">Visa List</h5>
            <div class="text-end">
                <a class="btn btn-primary" href="{{route('admin.visa.create')}}">+ Add New </a>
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
                @foreach($visas as $key => $visa)
                <tr class="align-middle">
                    <td class="text-nowrap">
                        <div class="text-center">
                            <div class="ms-2 text-dark">{{$loop->iteration}}</div>
                        </div>
                    </td>
                    <td class="text-nowrap text-dark">{{$visa->visaType->name}}</td>
                    <td class="text-nowrap text-dark">{{$visa->name}}</td>
                    <td class="text-nowrap text-dark">{{$visa->slug}}</td>
                    <td class="text-nowrap text-dark">{{$visa->serial}}</td>
                    <td class="text-nowrap">
                        <div class="avatar avatar-xl">
                            <img class="rounded-circle" src="{{asset($visa->image)}}" alt="{{$visa->name}}" />
                        </div>
                    </td>
                    <td>
                        <span class="badge badge rounded-pill d-block {{$visa->status == 1 ? 'badge-subtle-success':'badge-subtle-danger'}} ">
                            <span class="">{{$visa->status == 1 ? 'Active':'Inactive'}}</span>
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center">
                            <a href="{{route('admin.visa.edit',$visa->slug)}}" class="btn btn-success btn-sm float-start m-1">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.visa.destroy',$visa->id) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm float-start m-1" onclick="return confirm('Are you want to delete this !!!')">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                    <td class="text-nowrap text-dark">
                        <small>Created : {{$visa->addedUser->name ?? ''}} {{ \Illuminate\Support\Carbon::make($visa->created_at)->format('d M, Y') }}</small>
                        <br>
                        <small>Updated : {{$visa->updatedUser->name ?? ''}} {{ \Illuminate\Support\Carbon::make($visa->updated_at)->format('d M, Y') }}</small>

                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
    <div class="modal fade" id="create" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 500px">
            <div class="modal-content position-relative">
                <div class="position-absolute top-0 end-0 mt-2 me-2 z-1">
                    <button class="btn-close btn btn-sm btn-circle d-flex flex-center transition-base" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="rounded-top-3 py-3 ps-4 pe-6 bg-body-tertiary">
                        <h4 class="mb-1" id="modalExampleDemoLabel">Add A New Visa Type </h4>
                    </div>
                    <div class="p-4 pb-0">
                        <form action="{{route('admin.visa.store')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="col-form-label" for="recipient-name">Name <span class="text-danger">*</span></label>
                                <input required name="name" class="form-control" id="recipient-name" placeholder="name" type="text" />
                            </div>
                            <div class="mb-3">
                                <label class="col-form-label" for="recipient-name">Serial No</label>
                                <input  name="serial" class="form-control" id="recipient-name" placeholder="serial no" min="0" type="number" />
                            </div>
                            <div class="mb-3">
                                <label class="col-form-label" for="recipient-name">Image (880 * 280)</label>
                                <input name="image" class="form-control" id="recipient-name" type="file" />
                            </div>
                            <div class="mb-3">
                                <label class="col-form-label" for="message-text">Description</label>
                                <textarea name="description"  placeholder="description" class="form-control summernote" ></textarea>
                                <textarea name="description"  placeholder="description" class="form-control summernote" ></textarea>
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
