@extends('admin.layout.app')
@section('title','Slider List')
@section('body')
    <section class="pt-5">
        <div class="my-2 d-grid">
            <h5 class="fw-bold">Slider List</h5>
            <div class="text-end">
                <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#create">+ Add New </button>
            </div>
        </div>
        <div class="table-responsive scrollbar">
            <table class="table table-hover table-active overflow-hidden text-center">
                <thead>
                <tr class="bg-dark">
                    <th class="text-white" scope="col">SL</th>
                    <th class="text-white"  scope="col">Image</th>
                    <th class="text-white"  scope="col">Serial</th>
                    <th class="text-white"  scope="col">Heading Text</th>
                    <th class="text-white"  scope="col">Heading Text Color</th>
                    <th class="text-white"  scope="col">Body Text Color</th>
                    <th class="text-white" scope="col">Status</th>
                    <th class="text-white" scope="col">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($sliders as $key => $slider)
                    <tr class="align-middle">
                        <td class="text-nowrap">
                            <div class="text-center">
                                <div class="ms-2 text-dark">{{$loop->iteration}}</div>
                            </div>
                        </td>
                        <td class="text-nowrap">
                            <div class="avatar avatar-xl">
                                <img class="rounded-circle" data-bs-toggle="modal" data-bs-target="#show{{$key}}" src="{{asset($slider->image)}}" alt="{{$slider->name}}" />
                            </div>
                        </td>
                        <td class="text-nowrap text-dark">{{$slider->serial}}</td>
                        <td class="text-nowrap text-dark">{{ $slider->heading_text }}</td>
                        <td class="text-nowrap text-dark"><span style="background-color: {{$slider->heading_text_color}}">color</span></td>
                        <td class="text-nowrap text-dark"><span style="background-color: {{$slider->body_text_color}}">color</span></td>
                        <td>
                        <span class="badge badge rounded-pill d-block {{$slider->status == 1 ? 'badge-subtle-success':'badge-subtle-danger'}} ">
                            <span class="">{{$slider->status == 1 ? 'Active':'Inactive'}}</span>
                        </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center">
                                <a href="" data-bs-toggle="modal" data-bs-target="#edit{{$key}}"   class="btn btn-success btn-sm float-start m-1">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.slider.destroy',$slider->id) }}" method="post">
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
                                        <h4 class="mb-1" id="modalExampleDemoLabel">Update Slider </h4>
                                    </div>
                                    <div class="p-4 pb-0">
                                        <form action="{{route('admin.slider.update', $slider->id)}}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label class="col-form-label" for="ImageAdd">Image</label>
                                                    <input name="image" class="form-control" id="ImageAdd" type="file" />
                                                    <img src="{{asset($slider->image)}}" width="100" class="img-fluid" alt="">
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <label class="col-form-label" for="open_new_tab">Open New Tab</label>
                                                    <select class="form-control" name="open_new_tab" id="open_new_tab">
                                                        <option value="1" {{ $slider->open_new_tab == 1 ? 'selected':''}}>Yes</option>
                                                        <option value="0" {{ $slider->open_new_tab == 0 ? 'selected':''}}>No</option>
                                                    </select>
                                                </div>
                                                <div class="col-12 mb-2">
                                                    <label class="col-form-label" for="heading_text">Heading Text</label>
                                                    <textarea class="form-control" name="heading_text" id="heading_text" placeholder="Heading Text" cols="30" rows="3">{{$slider->heading_text}}</textarea>
                                                </div>
                                                <div class="col-12 mb-2">
                                                    <label class="col-form-label" for="body_text">Body Text</label>
                                                    <textarea class="form-control" name="body_text" id="body_text" placeholder="Body Text" cols="30" rows="3">{{$slider->body_text}}</textarea>
                                                </div>
                                                <div class="col-12 mb-2">
                                                    <label class="col-form-label" for="heading_text_color_{{$key}}"> Heading Text Color </label>
                                                    <input name="heading_text_color" value="{{$slider->heading_text_color}}" class="form-control" id="heading_text_color_{{$key}}" placeholder="Heading Text Color" type="text" />
                                                    <span><small>Example: Normal ( black ) , HEX ( #ff5733 ) , RGB ( 255, 87, 51 ) , HSL ( 11, 80%, 60% )</small></span>
                                                </div>
                                                <div class="col-12 mb-2">
                                                    <label class="col-form-label" for="body_text_color_{{$key}}">Body Text Color</label>
                                                    <input name="body_text_color" value="{{$slider->body_text_color}}" class="form-control" id="body_text_color_{{$key}}" placeholder="Body Text Color" type="text" />
                                                    <span><small>Example: Normal ( black ) , HEX ( #ff5733 ) , RGB ( 255, 87, 51 ) , HSL ( 11, 80%, 60% )</small></span>
                                                </div>
                                                <div class="col-12 mb-2">
                                                    <label class="col-form-label" for="redirect_link">Redirect Link</label>
                                                    <input name="redirect_link" value="{{$slider->redirect_link}}" class="form-control" id="redirect_link" placeholder="Redirect Link" type="url" />
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <label class="col-form-label" for="recipient-name">Serial No</label>
                                                    <input  name="serial" class="form-control" value="{{$slider->serial}}" id="recipient-name" placeholder="Serial No" min="0" type="number" />
                                                </div>
                                                <div class="col-md-6 mb-2">
                                                    <label class="col-form-label" for="message-text">Status</label>
                                                    <select class="form-control" name="status" id="">
                                                        <option value="1" {{$slider->status == 1 ? 'selected':''}}>Active</option>
                                                        <option value="0" {{$slider->status == 0 ? 'selected':''}}>Inactive</option>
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
                        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                            <div class="modal-content position-relative">
                                <div class="position-absolute top-0 end-0 mt-2 me-2 z-1">
                                    <button class="btn-close btn btn-sm btn-circle d-flex flex-center transition-base" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col p-4">
                                            <img src="{{asset($slider->image)}}" alt="" class="img-fluid">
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
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content position-relative">
                <div class="position-absolute top-0 end-0 mt-2 me-2 z-1">
                    <button class="btn-close btn btn-sm btn-circle d-flex flex-center transition-base" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="rounded-top-3 py-3 ps-4 pe-6 bg-body-tertiary">
                        <h4 class="mb-1" id="modalExampleDemoLabel">Add A New Slider </h4>
                    </div>
                    <div class="p-4 pb-0">
                        <form action="{{route('admin.slider.store')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="col-form-label" for="ImageAdd">Image</label>
                                    <input name="image" class="form-control" id="ImageAdd" type="file" />
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="col-form-label" for="open_new_tab">Open New Tab</label>
                                    <select class="form-control" name="open_new_tab" id="open_new_tab">
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                                <div class="col-12 mb-2">
                                    <label class="col-form-label" for="heading_text">Heading Text</label>
                                    <textarea class="form-control" name="heading_text" id="heading_text" placeholder="Heading Text" cols="30" rows="2"></textarea>
                                </div>
                                <div class="col-12 mb-2">
                                    <label class="col-form-label" for="body_text">Body Text</label>
                                    <textarea class="form-control" name="body_text" id="body_text" placeholder="Body Text" cols="30" rows="2"></textarea>
                                </div>
                                <div class="col-12 mb-2">
                                    <label class="col-form-label" for="heading_text_color"> Heading Text Color </label>
                                    <input name="heading_text_color" class="form-control" id="heading_text_color" placeholder="Heading Text Color" type="text" />
                                    <span><small>Example: Normal ( black ) , HEX ( #ff5733 ) , RGB ( 255, 87, 51 ) , HSL ( 11, 80%, 60% )</small></span>
                                </div>
                                <div class="col-12 mb-2">
                                    <label class="col-form-label" for="body_text_color">Body Text Color</label>
                                    <input name="body_text_color" class="form-control" id="body_text_color" placeholder="Body Text Color" type="text" />
                                    <span><small>Example: Normal ( black ) , HEX ( #ff5733 ) , RGB ( 255, 87, 51 ) , HSL ( 11, 80%, 60% )</small></span>
                                </div>
                                <div class="col-12 mb-2">
                                    <label class="col-form-label" for="redirect_link">Redirect Link</label>
                                    <input name="redirect_link" class="form-control" id="redirect_link" placeholder="Redirect Link" type="url" />
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="col-form-label" for="recipient-name">Serial No</label>
                                    <input  name="serial" class="form-control" id="recipient-name" placeholder="Serial No" min="0" type="number" />
                                </div>
                                <div class="col-md-6 mb-2">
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

