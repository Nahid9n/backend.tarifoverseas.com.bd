@extends('admin.layout.app')
@section('title','Visa Type')
@section('body')
    <section class="pt-5">
        <div class="my-2 d-grid">
            <h5 class="fw-bold">Visa Type List</h5>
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
                    <th class="text-white"  scope="col">Slug</th>
                    <th class="text-white"  scope="col">Serial</th>
                    <th class="text-white" scope="col">Image</th>
                    <th class="text-white" scope="col">Status</th>
                    <th class="text-white" scope="col">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($visaTypes as $key => $visaType)
                <tr class="align-middle">
                    <td class="text-nowrap">
                        <div class="text-center">
                            <div class="ms-2 text-dark">{{$loop->iteration}}</div>
                        </div>
                    </td>
                    <td class="text-nowrap text-dark">{{$visaType->name}}</td>
                    <td class="text-nowrap text-dark">{{$visaType->slug}}</td>
                    <td class="text-nowrap text-dark">{{$visaType->serial}}</td>
                    <td class="text-nowrap">
                        <div class="avatar avatar-xl">
                            <img class="rounded-circle" src="{{asset($visaType->image)}}" alt="{{$visaType->name}}" />
                        </div>
                    </td>
                    <td>
                        <span class="badge badge rounded-pill d-block {{$visaType->status == 1 ? 'badge-subtle-success':'badge-subtle-danger'}} ">
                            <span class="">{{$visaType->status == 1 ? 'Active':'Inactive'}}</span>
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center">
                            <a href="" data-bs-toggle="modal" data-bs-target="#edit{{$key}}"   class="btn btn-success btn-sm float-start m-1">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.visa.visa_type.destroy',$visaType->id) }}" method="post">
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
                    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 500px">
                        <div class="modal-content position-relative">
                            <div class="position-absolute top-0 end-0 mt-2 me-2 z-1">
                                <button class="btn-close btn btn-sm btn-circle d-flex flex-center transition-base" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-0">
                                <div class="rounded-top-3 py-3 ps-4 pe-6 bg-body-tertiary">
                                    <h4 class="mb-1" id="modalExampleDemoLabel">Update Visa Type </h4>
                                </div>
                                <div class="p-4 pb-0">
                                    <form action="{{route('admin.visa.visa_type.update', $visaType->id)}}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="mb-3">
                                            <label class="col-form-label" for="recipient-name">Name <span class="text-danger">*</span></label>
                                            <input required name="name" class="form-control titleEdit" id="recipient-name" value="{{$visaType->name}}" placeholder="name" type="text" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="col-form-label" for="recipient-name">Slug <span class="text-danger">*</span></label>
                                            <input required name="slug" class="form-control slugEdit" id="recipient-name" value="{{$visaType->slug}}" placeholder="name" type="text" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="col-form-label" for="recipient-name">Serial No</label>
                                            <input  name="serial" class="form-control" id="recipient-name" value="{{$visaType->serial}}" placeholder="serial no" min="0" type="number" />
                                        </div>
                                        <div class="mb-3">
                                            <label class="col-form-label" for="recipient-name">Image (880 * 280)</label>
                                            <input name="image" class="form-control" id="recipient-name" type="file" />
                                            <img width="70" src="{{asset($visaType->image)}}" alt="">
                                        </div>
                                        <div class="mb-3">
                                            <label class="col-form-label" for="message-text">Description</label>
                                            <textarea name="description" placeholder="description" class="form-control" id="message-text">{{$visaType->description}}</textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="col-form-label" for="message-text">Status</label>
                                            <select class="form-control" name="status" id="">
                                                <option value="1" {{$visaType->status == 1 ? 'selected':''}}>Active</option>
                                                <option value="0" {{$visaType->status == 0 ? 'selected':''}}>Inactive</option>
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
                        <form action="{{route('admin.visa.visa_type.store')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="col-form-label" for="recipient-name">Name <span class="text-danger">*</span></label>
                                <input required name="name" class="form-control" id="nameAdd" placeholder="name" type="text" />
                            </div>
                            <div class="mb-3">
                                <label class="col-form-label" for="recipient-name">Slug <span class="text-danger">*</span></label>
                                <input required name="slug" class="form-control"  id="slugAdd" placeholder="slug" type="text" />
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
                                <textarea name="description" placeholder="description" class="form-control" id="message-text"></textarea>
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
@push('js')
    <script>
        $(document).ready(function() {
            $('#nameAdd').on('keyup', function() {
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
