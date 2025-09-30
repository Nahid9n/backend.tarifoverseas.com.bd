@extends('admin.layout.app')
@section('title','Dashboard')
@section('body')

    <div class="row mb-3 pt-7">
        <div class="card mb-3">
            <!-- Profile Picture Section -->
            <div class="card-header position-relative mb-7 ">
                <div class="avatar avatar-5xl avatar-profile" data-bs-toggle="modal" data-bs-target="#imageModal">
                    <img class="rounded-circle img-thumbnail shadow-sm" src="{{asset(auth()->user()->image)}}" width="200" alt="" />
                    <div class="camera-icon"  data-bs-toggle="modal" data-bs-target="#imageModal"
                         style="position: absolute; bottom: 10px; right: 10px; background: #00000088; padding: 5px; border-radius: 100%; cursor: pointer;">
                        <i class="fa fa-camera" style="color: white;"></i>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content position-relative">
                        <div class="position-absolute top-0 end-0 mt-2 me-2 z-1">
                            <button class="btn-close btn btn-sm btn-circle d-flex flex-center transition-base" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-0">
                            <div class="p-4 pb-0">
                                <form action="{{route('admin.user.profile.image.update')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="col p-5">
                                            <input name="image" class="form-control" id="ImageAdd" type="file" />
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
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <h4 class="mb-1">{{auth()->user()->name}}<span data-bs-toggle="tooltip" data-bs-placement="right" title="Verified"><small class="fa fa-check-circle text-primary" data-fa-transform="shrink-4 down-2"></small></span></h4>
                        <h5 class="fs-9 fw-normal">{{ str_replace('_',' ',auth()->user()->role)}}</h5>
                        <p class="text-500">{{auth()->user()->email}}</p>
                        <div class="border-bottom border-dashed my-4 d-lg-none"></div>
                    </div>
                    <div class="col-12">
                        <form action="{{route('admin.user.profile.update')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="col-form-label" for="heading_text">Name</label>
                                    <input name="name" class="form-control" id="redirect_link" value="{{auth()->user()->name}}" placeholder="Change Name" type="text" />
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="col-form-label" for="body_text">Email</label>
                                    <input name="email" class="form-control" id="redirect_link" value="{{auth()->user()->email}}"  placeholder="Change Email" type="email" />
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-primary" type="submit">Save </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


