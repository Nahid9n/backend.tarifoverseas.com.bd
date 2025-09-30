@extends('admin.layout.app')
@section('title','FAQ List')
@section('body')
    <section class="pt-5">
        <div class="my-2 d-grid">
            <h5 class="fw-bold">Faq List</h5>
            <div class="text-end">
                <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#create">+ Add New </button>
            </div>
        </div>
        <div class="table-responsive scrollbar">
            <table class="table table-hover table-active overflow-hidden text-center">
                <thead>
                <tr class="bg-dark">
                    <th class="text-white" scope="col">SL</th>
                    <th class="text-white"  scope="col">Category</th>
                    <th class="text-white"  scope="col">Question</th>
                    <th class="text-white" scope="col">Status</th>
                    <th class="text-white" scope="col">Action</th>
                    <th class="text-white" scope="col">Logs</th>
                </tr>
                </thead>
                <tbody>
                @foreach($faqs as $key => $faq)
                    <tr class="align-middle">
                        <td class="text-nowrap">
                            <div class="text-center">
                                <div class="ms-2 text-dark">{{$loop->iteration}}</div>
                            </div>
                        </td>
                        <td class="text-nowrap text-dark"><small>{{$faq->faqCategory->name_bangla ?? ''}}</small></td>
                        <td class="text-nowrap text-dark"><small>{{$faq->question}}</small></td>
                        <td>
                        <span class="badge badge rounded-pill d-block {{$faq->status == 1 ? 'badge-subtle-success':'badge-subtle-danger'}} ">
                            <span class="">{{$faq->status == 1 ? 'Active':'Inactive'}}</span>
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
                                <form action="{{ route('admin.faq.destroy',$faq->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm float-start m-1" onclick="return confirm('Are you want to delete this !!!')">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                        <td class="text-nowrap text-dark">
                            <small>Created : {{$faq->addedUser->name ?? ''}} {{ \Illuminate\Support\Carbon::make($faq->created_at)->format('d M, Y') }}</small>
                            <br>
                            <small>Updated : {{$faq->updatedUser->name ?? ''}} {{ \Illuminate\Support\Carbon::make($faq->updated_at)->format('d M, Y') }}</small>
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
                                        <h4 class="mb-1" id="modalExampleDemoLabel">Update Faq </h4>
                                    </div>
                                    <div class="p-4 pb-0">
                                        <form action="{{route('admin.faq.update', $faq->id)}}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="mb-3">
                                                <label class="col-form-label" for="inputState">Faq Category <span class="text-danger">*</span></label>
                                                <select name="faq_category_id" class="form-select" id="inputState" required>
                                                    <option disabled selected>Choose...</option>
                                                    @foreach($faqCategories as $faqCategory)
                                                        <option value="{{$faqCategory->id}}" {{$faqCategory->id == $faq->faq_category_id ? 'selected':''}}>{{$faqCategory->name_bangla}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="col-form-label" for="recipient-name">Question ?</label>
                                                <textarea class="form-control" name="question" id="" cols="30" rows="2">{{$faq->question}}</textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="col-form-label" for="recipient-name">Answer</label>
                                                <textarea class="form-control summernote" name="answer" id="long_description" cols="30" rows="5">{!! $faq->answer !!}</textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="col-form-label" for="message-text">Status</label>
                                                <select class="form-control" name="status" id="">
                                                    <option value="1" {{$faq->status == 1 ? 'selected':''}}>Active</option>
                                                    <option value="0" {{$faq->status == 0 ? 'selected':''}}>Inactive</option>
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
                                <div class="modal-body p-0">
                                    <div class="rounded-top-3 py-3 ps-4 pe-6 bg-body-tertiary">
                                        <h4 class="mb-1" id="modalExampleDemoLabel">{{$faq->question}}</h4>
                                    </div>
                                    <div class="rounded-top-3 py-3 ps-4 pe-6 bg-body-tertiary">
                                        <p class="mb-1" id="modalExampleDemoLabel">{!! $faq->answer !!}</p>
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
                        <h4 class="mb-1" id="modalExampleDemoLabel">Create New Faq </h4>
                    </div>
                    <div class="p-4 pb-0">
                        <form action="{{route('admin.faq.store')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="col-form-label" for="inputState">Faq Category <span class="text-danger">*</span></label>
                                <select name="faq_category_id" class="form-select" id="inputState" required>
                                    <option disabled selected>Choose...</option>
                                    @foreach($faqCategories as $faqCategory)
                                        <option value="{{$faqCategory->id}}">{{$faqCategory->name_bangla}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="col-form-label" for="recipient-name">Question ?</label>
                                <textarea class="form-control" name="question" id="" cols="30" rows="2"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="col-form-label" for="recipient-name">Answer</label>
                                <textarea class="form-control summernote" name="answer" id="long_description" cols="30" rows="5"></textarea>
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
