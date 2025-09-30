@extends('admin.layout.app')
@section('title','Setting')
@section('body')
    <section class="pt-5">
        <div class="my-2 d-grid">
            <h5 class="fw-bold">Settings</h5>
            <hr>
        </div>
        <div class="row">
                <div class="col-md-2">
                    <ul class="nav nav-pills flex-column" id="pill-myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="pill-home-tab" data-bs-toggle="tab" href="#pill-tab-home" role="tab" aria-controls="pill-tab-home" aria-selected="true">Website Settings</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="pill-profile-tab" data-bs-toggle="tab" href="#pill-tab-about" role="tab" aria-controls="pill-tab-profile" aria-selected="false">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="pill-contact-tab" data-bs-toggle="tab" href="#pill-tab-mission" role="tab" aria-controls="pill-tab-contact" aria-selected="false">Our Mission</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="pill-contact-tab" data-bs-toggle="tab" href="#pill-tab-vision" role="tab" aria-controls="pill-tab-contact" aria-selected="false">Our Vision</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="pill-contact-tab" data-bs-toggle="tab" href="#pill-tab-goal" role="tab" aria-controls="pill-tab-contact" aria-selected="false">Our Goal</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="pill-contact-tab" data-bs-toggle="tab" href="#pill-tab-success" role="tab" aria-controls="pill-tab-contact" aria-selected="false">Our Success</a>
                        </li>
                    </ul>
                </div>
                <div class="col-md-10">
                    <div class="tab-content border p-3" id="pill-myTabContent">
                        <div class="tab-pane fade show active" id="pill-tab-home" role="tabpanel" aria-labelledby="home-tab">
                            <div class="">
                                <form action="{{route('admin.setting.update')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="recipient-name">Website Name </label>
                                            <input name="website_name" class="form-control" value="{{ $setting->website_name ?? ''}}" placeholder="Website Name" type="text" />
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="recipient-name">Website Title </label>
                                            <textarea name="website_title" placeholder="Website Title" class="form-control">{{$setting->website_title ?? ''}}</textarea>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="recipient-name">Website Logo</label>
                                            <input name="logo" class="form-control" id="recipient-name" type="file" />
                                            <img src="{{asset($setting->logo)}}" class="my-2" width="100" alt="">
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="recipient-name">Website Icon</label>
                                            <input name="icon" class="form-control" id="recipient-name" type="file" />
                                            <img src="{{asset($setting->icon)}}" class="my-2" width="50" alt="">
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="message-text">অফিস খোলা</label>
                                            <textarea name="office_hour" placeholder="অফিস খোলা" class="form-control">{{$setting->office_hour ?? ''}}</textarea>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="message-text">Header Phone</label>
                                            <input name="header_phone" class="form-control" value="{{$setting->header_phone ?? ''}}" id="recipient-name" placeholder="Header Phone" type="text" />
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="message-text">Footer Phone</label>
                                            <textarea name="footer_phone" placeholder="Footer Phone Number" class="form-control">{{$setting->footer_phone ?? ''}}</textarea>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="message-text">Email</label>
                                            <input name="email" class="form-control" value="{{$setting->email ?? ''}}" id="" placeholder="Email" type="email" />
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="message-text">WhatsApp</label>
                                            <textarea name="whatsApp" placeholder="WhatsApp" class="form-control">{{$setting->whatsApp ?? ''}}</textarea>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="message-text">Messenger</label>
                                            <textarea name="messenger" placeholder="Messenger Link" class="form-control">{{$setting->messenger ?? ''}}</textarea>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="message-text">Facebook</label>
                                            <textarea name="facebook" placeholder="Facebook Link" class="form-control">{{$setting->facebook ?? ''}}</textarea>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="message-text">Youtube</label>
                                            <textarea name="youtube" placeholder="Youtube Link" class="form-control">{{$setting->youtube ?? ''}}</textarea>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="message-text">LinkedIn</label>
                                            <textarea name="linkedIn" placeholder="LinkedIn Link" class="form-control">{{$setting->linkedIn ?? ''}}</textarea>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="message-text">Tiktok</label>
                                            <textarea name="tiktok" placeholder="LinkedIn Link" class="form-control">{{$setting->tiktok ?? ''}}</textarea>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="message-text">Twitter</label>
                                            <textarea name="twitter" placeholder="Twitter Link" class="form-control">{{$setting->twitter ?? ''}}</textarea>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="message-text">Instagram</label>
                                            <textarea name="instagram" placeholder="Instagram Link" class="form-control">{{$setting->instagram ?? ''}}</textarea>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="message-text">Office Address</label>
                                            <textarea name="address" placeholder="Office Address" class="form-control">{{$setting->address ?? ''}}</textarea>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="message-text">Meta Title</label>
                                            <textarea name="meta_title" placeholder="Meta Title" class="form-control">{{$setting->meta_title ?? ''}}</textarea>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="message-text">Meta Keyword</label>
                                            <textarea name="meta_keyword" placeholder="Meta Keyword" class="form-control">{{$setting->meta_keyword ?? ''}}</textarea>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="message-text">Meta Description</label>
                                            <textarea name="meta_description" placeholder="Meta Description" class="form-control">{{$setting->meta_description ?? ''}}</textarea>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="message-text">Meta Author</label>
                                            <textarea name="meta_author" placeholder="Meta Author" class="form-control">{{$setting->meta_author ?? ''}}</textarea>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="message-text">Google Map( href link)</label>
                                            <textarea name="map" placeholder="Google Map" class="form-control">{{$setting->map ?? ''}}</textarea>
                                            <small>like : <code>https://www.google.com/maps/embed?pb=..........</code></small>
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="col-form-label" for="message-text">Footer Copyright</label>
                                            <textarea name="footer_copyright" placeholder="Footer Copyright" class="form-control">{{$setting->footer_copyright ?? ''}}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer pt-4">
                                        <button class="btn btn-primary" type="submit">Save </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pill-tab-about" role="tabpanel" aria-labelledby="profile-tab">
                            <div class="">
                                <form action="{{route('admin.about_us.update')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="col-12 mb-2">
                                            <label class="col-form-label" for="recipient-name">About Us </label>
                                            <textarea name="about_us" placeholder="Website Title" class="form-control summernote">{{$aboutDetail->about_us ?? ''}}</textarea>
                                        </div>
                                        <div class="col-12 mb-2">
                                            <label class="col-form-label" for="message-text">Status</label>
                                            <select class="form-control" name="about_us_status">
                                                <option value="1" {{$aboutDetail->about_us_status == 1 ? 'selected':''}}>Active</option>
                                                <option value="0" {{$aboutDetail->about_us_status == 0 ? 'selected':''}}>Inactive</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer pt-4">
                                        <button class="btn btn-primary" type="submit">Save </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pill-tab-mission" role="tabpanel" aria-labelledby="contact-tab">
                            <div class="">
                                <form action="{{route('admin.mission.update')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="col-12 mb-2">
                                            <label class="col-form-label" for="recipient-name">Our Mission </label>
                                            <textarea name="mission" placeholder="Our Mission" class="form-control summernote">{{$aboutDetail->mission ?? ''}}</textarea>
                                        </div>
                                        <div class="col-12 mb-2">
                                            <label class="col-form-label" for="message-text">Status</label>
                                            <select class="form-control" name="mission_status">
                                                <option value="1" {{$aboutDetail->mission_status == 1 ? 'selected':''}}>Active</option>
                                                <option value="0" {{$aboutDetail->mission_status == 0 ? 'selected':''}}>Inactive</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer pt-4">
                                        <button class="btn btn-primary" type="submit">Save </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pill-tab-vision" role="tabpanel" aria-labelledby="contact-tab">
                            <div class="">
                                <form action="{{route('admin.vision.update')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="col-12 mb-2">
                                            <label class="col-form-label" for="recipient-name">Our Vision </label>
                                            <textarea name="vision" placeholder="Website Title" class="form-control summernote">{{$aboutDetail->vision ?? ''}}</textarea>
                                        </div>
                                        <div class="col-12 mb-2">
                                            <label class="col-form-label" for="message-text">Status</label>
                                            <select class="form-control" name="vision_status">
                                                <option value="1" {{$aboutDetail->vision_status == 1 ? 'selected':''}}>Active</option>
                                                <option value="0" {{$aboutDetail->vision_status == 0 ? 'selected':''}}>Inactive</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer pt-4">
                                        <button class="btn btn-primary" type="submit">Save </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pill-tab-goal" role="tabpanel" aria-labelledby="contact-tab">
                            <div class="">
                                <form action="{{route('admin.goal.update')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="col-12 mb-2">
                                            <label class="col-form-label" for="recipient-name">Our Goal</label>
                                            <textarea name="goal" placeholder="Website Title" class="form-control summernote">{{$aboutDetail->goal ?? ''}}</textarea>
                                        </div>
                                        <div class="col-12 mb-2">
                                            <label class="col-form-label" for="message-text">Status</label>
                                            <select class="form-control" name="goal_status">
                                                <option value="1" {{$aboutDetail->goal_status == 1 ? 'selected':''}}>Active</option>
                                                <option value="0" {{$aboutDetail->goal_status == 0 ? 'selected':''}}>Inactive</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer pt-4">
                                        <button class="btn btn-primary" type="submit">Save </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="pill-tab-success" role="tabpanel" aria-labelledby="contact-tab">
                            <div class="">
                                <form action="{{route('admin.success.update')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="col-12 col-md-6 mb-2">
                                            <label class="col-form-label" for="recipient-name">Working Type</label>
                                            <input class="form-control" name="working_type" value="{{$setting->working_type ?? ''}}" type="text" placeholder="Working Type Number">
                                        </div>
                                        <div class="col-12 col-md-6 mb-2">
                                            <label class="col-form-label" for="recipient-name">Visa Processing</label>
                                            <input class="form-control" name="visa_processing" value="{{$setting->visa_processing ?? ''}}" type="text" placeholder="Visa Processing Number">
                                        </div>
                                        <div class="col-12 col-md-6 mb-2">
                                            <label class="col-form-label" for="recipient-name">Project Complete</label>
                                            <input class="form-control" name="project_complete" value="{{$setting->project_complete ?? ''}}" type="text" placeholder="Project Complete Number">
                                        </div>
                                        <div class="col-12 col-md-6 mb-2">
                                            <label class="col-form-label" for="recipient-name">Visa Consulting</label>
                                            <input class="form-control" name="visa_consulting" value="{{$setting->visa_consulting ?? ''}}" type="text" placeholder="Visa Consulting Number">
                                        </div>
                                        <div class="col-12 col-md-6 mb-2">
                                            <label class="col-form-label" for="recipient-name">Happy Client</label>
                                            <input class="form-control" name="happy_client" value="{{$setting->happy_client ?? ''}}" type="text" placeholder="Happy Client Number">
                                        </div>
                                        <div class="col-12 col-md-6 mb-2">
                                            <label class="col-form-label" for="recipient-name">Win Awards</label>
                                            <input class="form-control" name="win_awards" value="{{$setting->win_awards ?? ''}}" type="text" placeholder="Win Awards Number">
                                        </div>
                                    </div>
                                    <div class="modal-footer pt-4">
                                        <button class="btn btn-primary" type="submit">Save </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>
@endsection
