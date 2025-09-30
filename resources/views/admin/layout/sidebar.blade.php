<nav class="navbar navbar-light navbar-vertical navbar-expand-xl" style="display: none;">
    <script>
        var navbarStyle = localStorage.getItem("navbarStyle");
        if (navbarStyle && navbarStyle !== 'transparent') {
            document.querySelector('.navbar-vertical').classList.add(`navbar-${navbarStyle}`);
        }
    </script>
    <div class="d-flex align-items-center">
        <div class="toggle-icon-wrapper">
            <button class="btn navbar-toggler-humburger-icon navbar-vertical-toggle" data-bs-toggle="tooltip" data-bs-placement="left" title="Toggle Navigation"><span class="navbar-toggle-icon"><span class="toggle-line"></span></span></button>
        </div><a class="navbar-brand" href="{{route('admin.dashboard')}}">
            <div class="d-flex align-items-center py-3">
                @include('admin.layout.logo')
            </div>
        </a>
    </div>
    <div class="collapse navbar-collapse" id="navbarVerticalCollapse">
        <div class="navbar-vertical-content scrollbar">
            <ul class="navbar-nav flex-column mb-3" id="navbarVerticalNav">
                <li class="nav-item"><!-- label-->
                    <div class="row navbar-vertical-label-wrapper mt-3 mb-2">
                        <div class="col ps-0">
                            <hr class="mb-0 navbar-vertical-divider" />
                        </div>
                    </div>
                    <a class="nav-link {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.dashboard' ? 'active':''}}" href="{{route('admin.dashboard')}}" role="button">
                        <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-home"></span></span><span class="nav-link-text ps-1">Dashboard</span></div>
                    </a>
                    <a class="nav-link {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.visa.visa_type.index' ? 'active':''}}" href="{{route('admin.visa.visa_type.index')}}" role="button">
                        <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-plane"></span></span><span class="nav-link-text ps-1">Visa Types</span></div>
                    </a>
                    <a class="nav-link {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.visa.index' ? 'active':''}}" href="{{route('admin.visa.index')}}" role="button">
                        <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-plane"></span></span><span class="nav-link-text ps-1">Visa List</span></div>
                    </a>
                    {{--blogs--}}
                    <a class="nav-link dropdown-indicator" href="#blogs" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="email">
                        <div class="d-flex align-items-center"><span class="nav-link-icon"><span class="fas fa-blog"></span></span><span class="nav-link-text ps-1">Blogs</span></div>
                    </a>
                    <ul class="nav collapse {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.blog.index' ? 'show':''}}" id="blogs">
                        <li class="nav-item"><a class="nav-link  {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.blog.index' ? 'active':''}}" href="{{route('admin.blog.index')}}">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-text ps-1">Blog List</span>
                                </div>
                            </a>
                        </li>
                    </ul>
                    {{--faqs--}}
                    <a class="nav-link dropdown-indicator" href="#faqs" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="email">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><span class="fas fa-question"></span></span><span class="nav-link-text ps-1">FAQ</span>
                        </div>
                    </a>
                    <ul class="nav collapse  {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.faq.faq_category.index' ? 'show':''}}{{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.faq.index' ? 'show':''}} " id="faqs">
                        <li class="nav-item">
                            <a class="nav-link {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.faq.faq_category.index' ? 'active':''}}" href="{{route('admin.faq.faq_category.index')}}">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-text ps-1">FAQ Category</span>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item"><a class="nav-link {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.faq.index' ? 'active':''}}" href="{{route('admin.faq.index')}}">
                                <div class="d-flex align-items-center">
                                    <span class="nav-link-text ps-1">FAQ List</span>
                                </div>
                            </a>
                        </li>
                    </ul>

                    <a class="nav-link {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.newsletter.index' ? 'active':''}}" href="{{route('admin.newsletter.index')}}" role="button">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon">
                                <span class="fas fa-newspaper"></span>
                            </span>
                            <span class="nav-link-text ps-1">Newsletter</span>
                        </div>
                    </a>
                    <a class="nav-link {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.office.index' ? 'active':''}}" href="{{route('admin.office.index')}}" role="button">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon">
                                <span class="fas fa-building"></span>
                            </span>
                            <span class="nav-link-text ps-1">Office List</span>
                        </div>
                    </a>
                    <a class="nav-link {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.facility.index' ? 'active':''}}" href="{{route('admin.facility.index')}}" role="button">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon">
                               <i class="fas fa-adjust"></i>
                            </span>
                            <span class="nav-link-text ps-1">Facility List</span>
                        </div>
                    </a>
                    <a class="nav-link {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.partner.index' ? 'active':''}}" href="{{route('admin.partner.index')}}" role="button">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon">
                                <span class="fas fa-handshake"></span>
                            </span>
                            <span class="nav-link-text ps-1">Partner List</span>
                        </div>
                    </a>
                    <a class="nav-link {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.slider.index' ? 'active':''}}" href="{{route('admin.slider.index')}}" role="button">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon">
                                <span class="fa fa-solid fa-forward"></span>
                            </span>
                            <span class="nav-link-text ps-1">Slider Control</span>
                        </div>
                    </a>
                    <a class="nav-link {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.visaInstruction.index' ? 'active':''}}" href="{{route('admin.visaInstruction.index')}}" role="button">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon">
                                <span class="fa fa-solid fa-plane-arrival"></span>
                            </span>
                            <span class="nav-link-text ps-1">Visa Instruction</span>
                        </div>
                    </a>
                    <a class="nav-link {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.contact.index' ? 'active':''}}" href="{{route('admin.contact.index')}}" role="button">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon">
                                <span class="fa fa-solid fa-envelope"></span>
                            </span>
                            <span class="nav-link-text ps-1">Contact Messages</span>
                        </div>
                    </a>
                    <a class="nav-link {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.consultation.index' ? 'active':''}}" href="{{route('admin.consultation.index')}}" role="button">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon">
                                <span class="fa fa-solid fa-headset"></span>
                            </span>
                            <span class="nav-link-text ps-1">Consultation Message</span>
                        </div>
                    </a>
                    {{--setting--}}
                    <a class="nav-link dropdown-indicator" href="#services" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="email">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon">
                                <span class="fa fa-solid fa-dragon"></span>
                            </span>
                            <span class="nav-link-text ps-1">Service</span>
                        </div>
                    </a>
                    <ul class="nav collapse {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.service.index' ? 'show':''}} {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.service.service_type.index' ? 'show':''}}" id="services">
                        <li class="nav-item">
                            <a class="nav-link {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.service.index' ? 'active':''}}" href="{{route('admin.service.index')}}">
                                <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Service List</span></div>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.service.service_type.index' ? 'active':''}}" href="{{route('admin.service.service_type.index')}}">
                                <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Service Type</span></div>
                            </a>
                        </li>
                    </ul>
                    {{--setting--}}
                    <a class="nav-link dropdown-indicator" href="#Testimonials" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="email">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon">
                                <span class="fas fa fa-solid fa-comments"></span>
                            </span>
                            <span class="nav-link-text ps-1">Testimonial</span>
                        </div>
                    </a>
                    <ul class="nav collapse {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.testimonial.index' ? 'show':''}}" id="Testimonials">
                        <li class="nav-item">
                            <a class="nav-link {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.testimonial.index' ? 'active':''}}" href="{{route('admin.testimonial.index')}}">
                                <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Testimonial List</span></div>
                            </a>
                        </li>
                    </ul>
                    {{--Setting List--}}
                    <a class="nav-link dropdown-indicator" href="#setting" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="email">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon">
                                <span class="fa fa-wrench"></span>
                            </span>
                            <span class="nav-link-text ps-1">Settings</span>
                        </div>
                    </a>
                    <ul class="nav collapse {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.setting.index' ? 'show':''}}" id="setting">
                        <li class="nav-item">
                            <a class="nav-link {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.setting.index' ? 'active':''}}" href="{{route('admin.setting.index')}}">
                                <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Website Settings</span></div>
                            </a>
                        </li>
                    </ul>
                    {{-- Setting List --}}
                    @if(auth()->user()->role == 'super_admin')
                    <a class="nav-link dropdown-indicator" href="#userModule" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="email">
                        <div class="d-flex align-items-center">
                            <span class="nav-link-icon"><span class="fas fa-user"></span></span>
                            <span class="nav-link-text ps-1">User Module</span>
                        </div>
                    </a>
                    <ul class="nav collapse {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.user.index' ? 'show':''}}" id="userModule">
                        <li class="nav-item">
                            <a class="nav-link {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.user.index' ? 'active':''}}" href="{{route('admin.user.index')}}">
                                <div class="d-flex align-items-center"><span class="nav-link-text ps-1">Users</span></div>
                            </a>
                        </li>
                    </ul>
                    @endif
                </li>
                <a class="nav-link {{\Illuminate\Support\Facades\Request::route()->getName() == 'admin.career.index' ? 'active':''}}" href="{{route('admin.career.index')}}" role="button">
                    <div class="d-flex align-items-center">
                            <span class="nav-link-icon">
                                <span class="fa fa-solid fa-caret-right"></span>
                            </span>
                        <span class="nav-link-text ps-1">Career</span>
                    </div>
                </a>
            </ul>
        </div>
    </div>
</nav>
@include('admin.layout.header2')
