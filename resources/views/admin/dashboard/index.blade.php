@extends('admin.layout.app')
@section('title','Dashboard')
@section('body')

    <div class="row g-3 mb-3 pt-5">
        <div class="col-md-6 col-xxl-3">
            <a href="{{route('admin.user.index')}}" class="nav-link">
                <div class="card h-md-100 ecommerce-card-min-width bg-warning-subtle">
                    <div class="card-header pb-0">
                        <h5 class="mb-0 mt-2 d-flex align-items-center">Users</h5>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-end">
                        <div class="row">
                            <div class="col">
                                <p class="font-sans-serif fs-5">{{$countUser ?? 0}}</p>
                            </div>
                            <div class="col-auto ps-0">
                                <div class="fa fa-user"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xxl-3">
            <a href="{{route('admin.blog.index')}}" class="nav-link">
                <div class="card h-md-100 ecommerce-card-min-width bg-info-subtle">
                    <div class="card-header pb-0">
                        <h5 class="mb-0 mt-2 d-flex align-items-center">Blog Posts</h5>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-end">
                        <div class="row">
                            <div class="col">
                                <p class="font-sans-serif fs-5">{{$countBlog ?? 0}}</p>
                            </div>
                            <div class="col-auto ps-0">
                                <div class="fa fa-solid fa-blog"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xxl-3">
            <a href="{{route('admin.faq.index')}}" class="nav-link">
                <div class="card h-md-100 ecommerce-card-min-width bg-info">
                    <div class="card-header pb-0">
                        <h5 class="mb-0 mt-2 d-flex align-items-center">FAQ'S</h5>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-end">
                        <div class="row">
                            <div class="col">
                                <p class="font-sans-serif fs-5">{{$countFaq ?? 0}}</p>
                            </div>
                            <div class="col-auto ps-0">
                                <div class="fa fa-solid fa-question"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xxl-3">
            <a href="{{route('admin.newsletter.index')}}" class="nav-link">
                <div class="card h-md-100 ecommerce-card-min-width bg-danger-subtle">
                    <div class="card-header pb-0">
                        <h5 class="mb-0 mt-2 d-flex align-items-center">Newsletter</h5>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-end">
                        <div class="row">
                            <div class="col">
                                <p class="font-sans-serif fs-5">{{$countNewsletter ?? 0}}</p>
                            </div>
                            <div class="col-auto ps-0">
                                <div class="fa fa-solid fa-newspaper"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xxl-3">
            <a href="{{route('admin.office.index')}}" class="nav-link">
                <div class="card h-md-100 ecommerce-card-min-width bg-secondary-subtle">
                    <div class="card-header pb-0">
                        <h5 class="mb-0 mt-2 d-flex align-items-center">Offices</h5>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-end">
                        <div class="row">
                            <div class="col">
                                <p class="font-sans-serif fs-5">{{$countOffice ?? 0}}</p>
                            </div>
                            <div class="col-auto ps-0">
                                <div class="fa fa-solid fa-building"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xxl-3">
            <a href="{{route('admin.partner.index')}}" class="nav-link">
                <div class="card h-md-100 ecommerce-card-min-width" style="background-color: #6edce6">
                    <div class="card-header pb-0">
                        <h5 class="mb-0 mt-2 d-flex align-items-center text-white">Partners</h5>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-end">
                        <div class="row">
                            <div class="col">
                                <p class="font-sans-serif fs-5 text-white">{{$countPartner ?? 0}}</p>
                            </div>
                            <div class="col-auto ps-0">
                                <div class="fa text-white fa-solid fa-handshake"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xxl-3">
            <a href="{{route('admin.slider.index')}}" class="nav-link">
                <div class="card h-md-100 ecommerce-card-min-width" style="background-color: #daedae">
                    <div class="card-header pb-0">
                        <h5 class="mb-0 mt-2 d-flex align-items-center">Sliders</h5>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-end">
                        <div class="row">
                            <div class="col">
                                <p class="font-sans-serif fs-5">{{$countSlider ?? 0}}</p>
                            </div>
                            <div class="col-auto ps-0">
                                <div class="fa fa-solid fa-forward"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xxl-3">
            <a href="{{route('admin.service.index')}}" class="nav-link">
                <div class="card h-md-100 ecommerce-card-min-width" style="background-color: #9ddbbb">
                    <div class="card-header pb-0">
                        <h5 class="mb-0 mt-2 d-flex align-items-center">Services</h5>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-end">
                        <div class="row">
                            <div class="col">
                                <p class="font-sans-serif fs-5">{{$countService ?? 0}}</p>
                            </div>
                            <div class="col-auto ps-0">
                                <div class="fa fa-solid fa-dragon"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xxl-3">
            <a href="{{route('admin.testimonial.index')}}" class="nav-link">
                <div class="card h-md-100 ecommerce-card-min-width" style="background-color: #d3b1ec">
                    <div class="card-header pb-0">
                        <h5 class="mb-0 mt-2 d-flex align-items-center">Testimonials</h5>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-end">
                        <div class="row">
                            <div class="col">
                                <p class="font-sans-serif fs-5">{{$countTestimonial ?? 0}}</p>
                            </div>
                            <div class="col-auto ps-0">
                                <div class="fa fa-solid fa-comments"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xxl-3">
            <a href="{{route('admin.visa.visa_type.index')}}" class="nav-link">
                <div class="card h-md-100 ecommerce-card-min-width" style="background-color: #e6d96e">
                    <div class="card-header pb-0">
                        <h5 class="mb-0 mt-2 d-flex align-items-center">Visa Types</h5>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-end">
                        <div class="row">
                            <div class="col">
                                <p class="font-sans-serif fs-5">{{$countVisaType ?? 0}}</p>
                            </div>
                            <div class="col-auto ps-0">
                                <div class="fa fa-solid fa-plane"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xxl-3">
            <a href="{{route('admin.visa.index')}}" class="nav-link">
                <div class="card h-md-100 ecommerce-card-min-width" style="background-color: #ea9194">
                    <div class="card-header pb-0">
                        <h5 class="mb-0 mt-2 d-flex align-items-center text-white">Visas</h5>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-end">
                        <div class="row">
                            <div class="col">
                                <p class="font-sans-serif fs-5 text-white" >{{$countVisa ?? 0}}</p>
                            </div>
                            <div class="col-auto ps-0">
                                <div class="fa fa-solid text-white fa-plane"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

@endsection


