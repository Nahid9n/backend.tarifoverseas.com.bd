@extends('admin.layout.app')
@section('title','Free Consultation')
@section('body')
    <section class="pt-5">
        <div class="my-2 d-grid">
            <h5 class="fw-bold">Free Consultation</h5>
        </div>
        <div class="table-responsive scrollbar">
            <table class="table table-hover table-active overflow-hidden text-center">
                <thead>
                <tr class="bg-dark">
                    <th class="text-white" scope="col">SL</th>
                    <th class="text-white" scope="col">Date</th>
                    <th class="text-white"  scope="col">Name</th>
                    <th class="text-white"  scope="col">Phone</th>
                    <th class="text-white" scope="col">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($freeConsultations as $key => $freeConsultation)
                    <tr class="align-middle">
                        <td class="text-nowrap">
                            <div class="text-center">
                                <div class="ms-2 text-dark">{{$loop->iteration}}</div>
                            </div>
                        </td>
                        <td class="text-nowrap text-dark">
                            <small>{{ \Illuminate\Support\Carbon::make($freeConsultation->created_at)->format('d M, Y') }}</small>
                        </td>
                        <td class="text-nowrap text-dark">{{$freeConsultation->name}}</td>
                        <td class="text-nowrap text-dark">{{$freeConsultation->phone}}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center">
                                <form action="{{ route('admin.consultation.destroy',$freeConsultation->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm float-start m-1" onclick="return confirm('Are you want to delete this !!!')">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="d-grid justify-content-center">
                {{ $freeConsultations->links() }}
            </div>
        </div>
    </section>
@endsection
