@extends('admin.layout.app')
@section('title','Testimonial List')
@section('body')
    <section class="pt-5">
        <div class="my-2 d-grid">
            <h5 class="fw-bold">Testimonial List</h5>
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
                    <th class="text-white"  scope="col">Rating</th>
                    <th class="text-white"  scope="col">Image</th>
                    <th class="text-white"  scope="col">Serial</th>
                    <th class="text-white" scope="col">Status</th>
                    <th class="text-white" scope="col">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($testimonials as $key => $testimonial)
                <tr class="align-middle">
                    <td class="text-nowrap">
                        <div class="text-center">
                            <div class="ms-2 text-dark">{{$loop->iteration}}</div>
                        </div>
                    </td>
                    <td class="text-nowrap text-dark">{{$testimonial->name}}</td>
                    <td class="text-nowrap text-dark">{{$testimonial->rating}}</td>
                    <td class="text-nowrap">
                        <div class="avatar avatar-xl">
                            <img class="rounded-circle" src="{{asset($testimonial->image)}}" alt="{{$testimonial->name}}" />
                        </div>
                    </td>
                    <td class="text-nowrap text-dark">{{$testimonial->serial}}</td>
                    <td>
                        <span class="badge badge rounded-pill d-block {{$testimonial->status == 1 ? 'badge-subtle-success':'badge-subtle-danger'}} ">
                            <span class="">{{$testimonial->status == 1 ? 'Active':'Inactive'}}</span>
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center">
                            <a href="" data-bs-toggle="modal" data-bs-target="#edit{{$key}}"   class="btn btn-success btn-sm float-start m-1">
                                <i class="fa fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.testimonial.destroy',$testimonial->id) }}" method="post">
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
                                    <h4 class="mb-1" id="modalExampleDemoLabel">Update testimonial Type </h4>
                                </div>
                                <div class="p-4 pb-0">
                                    <form action="{{route('admin.testimonial.update', $testimonial->id)}}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="row">
                                            <div class="col-12 mb-3">
                                                <label class="col-form-label" for="recipient-name">Name <span class="text-danger">*</span></label>
                                                <input required name="name" value="{{$testimonial->name}}" class="form-control" id="recipient-name" placeholder="name" type="text" />
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="col-form-label" for="message-text">Rating <span class="text-danger">*</span></label>
                                                <select class="form-control" name="rating" id="" required>
                                                    <option value="1" {{$testimonial->rating == 1 ? 'selected':''}}>1</option>
                                                    <option value="1.5" {{$testimonial->rating == 1.5 ? 'selected':''}}>1.5</option>
                                                    <option value="2" {{$testimonial->rating == 2 ? 'selected':''}}>2</option>
                                                    <option value="2.5" {{$testimonial->rating == 2.5 ? 'selected':''}}>2.5</option>
                                                    <option value="3" {{$testimonial->rating == 3 ? 'selected':''}}>3</option>
                                                    <option value="3.5" {{$testimonial->rating == 3.5 ? 'selected':''}}>3.5</option>
                                                    <option value="4" {{$testimonial->rating == 4 ? 'selected':''}}>4</option>
                                                    <option value="4.5" {{$testimonial->rating == 4.5 ? 'selected':''}}>4.5</option>
                                                    <option value="5" {{$testimonial->rating == 5 ? 'selected':''}}>5</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="col-form-label" for="recipient-name">Image</label>
                                                <input  name="image" class="form-control" id="recipient-name" type="file" />
                                                <img src="{{asset($testimonial->image)}}" width="50" alt="">
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="col-form-label" for="recipient-name">Message</label>
                                                <textarea class="form-control" name="message" id="" cols="30" rows="4">{{$testimonial->message}}</textarea>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="col-form-label" for="recipient-name">Serial No</label>
                                                <input  name="serial" value="{{$testimonial->serial}}" class="form-control" id="recipient-name" placeholder="serial no" min="0" type="number" />
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="col-form-label" for="message-text">Status</label>
                                                <select class="form-control" name="status" id="">
                                                    <option value="1" {{$testimonial->status == 1 ? 'selected':''}}>Active</option>
                                                    <option value="0" {{$testimonial->status == 0 ? 'selected':''}}>Inactive</option>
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
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content position-relative">
                <div class="position-absolute top-0 end-0 mt-2 me-2 z-1">
                    <button class="btn-close btn btn-sm btn-circle d-flex flex-center transition-base" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="rounded-top-3 py-3 ps-4 pe-6 bg-body-tertiary">
                        <h4 class="mb-1" id="modalExampleDemoLabel">Add A New testimonial </h4>
                    </div>
                    <div class="p-4 pb-0">
                        <form action="{{route('admin.testimonial.store')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="col-form-label" for="recipient-name">Name <span class="text-danger">*</span></label>
                                    <input required name="name" class="form-control" id="recipient-name" placeholder="name" type="text" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="col-form-label" for="message-text">Rating <span class="text-danger">*</span></label>
                                    <select class="form-control" name="rating" id="" required>
                                        <option value="1">1</option>
                                        <option value="1.5">1.5</option>
                                        <option value="2">2</option>
                                        <option value="2.5">2.5</option>
                                        <option value="3">3</option>
                                        <option value="3.5">3.5</option>
                                        <option value="4">4</option>
                                        <option value="4.5">4.5</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="col-form-label" for="recipient-name">Image</label>
                                    <input  name="image" class="form-control" id="recipient-name" type="file" />
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="col-form-label" for="recipient-name">Message</label>
                                    <textarea class="form-control" name="message" id="" cols="30" rows="4"></textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="col-form-label" for="recipient-name">Serial No</label>
                                    <input  name="serial" class="form-control" id="recipient-name" placeholder="serial no" min="0" type="number" />
                                </div>
                                <div class="col-md-6 mb-3">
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
