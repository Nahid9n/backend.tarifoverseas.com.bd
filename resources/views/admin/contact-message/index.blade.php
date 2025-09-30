@extends('admin.layout.app')
@section('title','Contact Message')
@section('body')
    <section class="pt-5">
        <div class="my-2 d-grid">
            <h5 class="fw-bold">Contact Message</h5>
        </div>
        <div class="table-responsive scrollbar">
            <table class="table table-hover table-active overflow-hidden text-center">
                <thead>
                <tr class="bg-dark">
                    <th class="text-white" scope="col">SL</th>
                    <th class="text-white" scope="col">Date</th>
                    <th class="text-white"  scope="col">Name</th>
                    <th class="text-white"  scope="col">Phone</th>
                    <th class="text-white"  scope="col">Subject</th>
                    <th class="text-white" scope="col">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($contacts as $key => $contact)
                    <tr class="align-middle">
                        <td class="text-nowrap">
                            <div class="text-center">
                                <div class="ms-2 text-dark">{{$loop->iteration}}</div>
                            </div>
                        </td>
                        <td class="text-nowrap text-dark">
                            <small>{{ \Illuminate\Support\Carbon::make($contact->created_at)->format('d M, Y') }}</small>
                        </td>
                        <td class="text-nowrap text-dark">{{$contact->name}}</td>
                        <td class="text-nowrap text-dark">{{$contact->phone}}</td>
                        <td class="text-nowrap text-dark">{{$contact->subject}}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center">
                                <a href="" data-bs-toggle="modal" data-bs-target="#show{{$key}}"   class="btn btn-success btn-sm float-start m-1">
                                    <i class="fa fa-eye"></i>
                                </a>
                                <form action="{{ route('admin.contact.destroy',$contact->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm float-start m-1" onclick="return confirm('Are you want to delete this !!!')">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>
                    <div class="modal fade" id="show{{$key}}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-lg  modal-dialog-centered" role="document">
                            <div class="modal-content position-relative">
                                <div class="position-absolute top-0 end-0 mt-2 me-2 z-1">
                                    <button class="btn-close btn btn-sm btn-circle d-flex flex-center transition-base" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-0">
                                    <div class="rounded-top-3 py-3 ps-4 pe-6 bg-body-tertiary">
                                        <h4 class="mb-1 text-dark" id="modalExampleDemoLabel">{{ $contact->subject }}</h4>
                                    </div>
                                    <div class="p-4 pb-0">
                                        <div class="bg-secondary-subtle my-1 p-2">
                                            <p class="text-dark">{{ $contact->message }}</p>
                                        </div>
                                        <div class="my-3 text-dark">
                                            <p>
                                                <span>{{ $contact->name }}</span><br>
                                                <span>{{ $contact->phone }}</span><br>
                                            </p>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
                </tbody>
            </table>
            <div class="d-grid justify-content-center">
                {{ $contacts->links() }}
            </div>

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
                        <h4 class="mb-1" id="modalExampleDemoLabel">Create New partner </h4>
                    </div>
                    <div class="p-4 pb-0">
                        <form action="{{route('admin.partner.store')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="col-form-label" for="recipient-name">Partner Name <span class="text-danger">*</span></label>
                                <input required name="name" class="form-control" id="recipient-name" placeholder="name" type="text" />
                            </div>
                            <div class="mb-3">
                                <label class="col-form-label" for="recipient-name">Image</label>
                                <input name="image" class="form-control" id="recipient-name" placeholder="name" type="file" />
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
