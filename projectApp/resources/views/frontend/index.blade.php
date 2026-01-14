<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Downloader</title>
    <link rel="stylesheet" href="{{ asset('allfile/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('allfile/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    @include('frontend._header')
    <!-- categories start -->
    <div class="container-fluid" id="all_categories">
        <div class="container">
            <div class="row g-4">
                <div class="col-12 col-lg-8">
                    @foreach ($data as $item)    
                        <div class="col-12">
                            <div class="card shadow side-border">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">{{$item->name}}</h5>
                                    <a href="{{route('category',['id'=>$item->unique_id,'name'=>$item->name])}}" class="btn btn-outline-success btn-sm">View All</a>
                                </div>
                            </div>
                            @foreach ($item->subcategories ?? [] as $pro)
                                    @foreach ($pro->products as $v)    
                                        <div class="card shadow">
                                            <div class="card-body row">
                                                <div class="col-lg-1 col-12">
                                                    <img src="{{asset('storage/'.$v->image)}}" height="50" width="50" class="rounded-pill" alt="">
                                                </div>
                                                <div class="col-lg-5 col-12" style="line-height: 18px;margin: 5px 0px;">
                                                        <a href="{{route('about',['id'=>$v->unique_id,'name'=>$v->title])}}" class="text-decoration-none text-dark">
                                                            <span class="title" style="font-size: 13px;font-weight: bold;">{{$v->title}}</span> <br>
                                                            <span class="" style="font-size: 12px;">The latest version of the popular
                                                                productivity suite</span><br>
                                                            <span class="text-success" style="font-size: 12px;font-weight: 500;">{{$item->name}}</span>
                                                        </a>
                                                    </div>
                                                <div class="col-lg-2 col-12">
                                                    <div class="d-flex d-sm-block justify-content-around">
                                                        <div class="col-6 col-lg-12"><i class="{{$item->icon}} text-info fs-5"></i><a href="{{route('category',['id'=>$item->unique_id,'name'=>$item->name])}}" class="text-decoration-none text-dark"><span
                                                                style="font-size: 13px;font-weight: 600;"> {{$item->name}}</span></a></div>
                                                        <div class="col-6 col-lg-12 fw-bold text-end text-sm-start">
                                                            <p style="font-size: 13px;"><i class="bi bi-download"></i> {{ number_format($v->downloads,0) }} </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-6">
                                                    <div class="row">
                                                        <div class="col-12 fw-bold d-flex justify-content-start justify-content-sm-center"><span
                                                                style="font-size: 14px;">Reputation</span></div>
                                                        <div class="col-12 d-flex justify-content-start justify-content-sm-center">
                                                                @php
                                                                    $rating = $v->rating ?? 0;
                                                                    $fullStars = floor($rating);
                                                                    $halfStar = ($rating - $fullStars) >= 0.5;
                                                                    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                                                                @endphp
                                                            <span style="font-size: 14px;font-weight: 600;">
                                                                    @for ($i = 0; $i < $fullStars; $i++)
                                                                        <i class="fa fa-star text-warning"></i>
                                                                    @endfor
        
                                                                    @if ($halfStar)
                                                                        <i class="fa fa-star-half-alt text-warning"></i>
                                                                    @endif
        
                                                                    @for ($i = 0; $i < $emptyStars; $i++)
                                                                        <i class="fa-regular text-warning fa-star"></i>
                                                                    @endfor
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-6">
                                                    <div class="text-end fw-bold fs-4">
                                                        {{$v->size}}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                            @endforeach
                        </div>
                    @endforeach
                </div>
                <div class="col-12 col-lg-4">
                    <div class="card shadow">
                        <div class="card-body">
                            <h5 class="">Pc Categories</h5>
                            <hr>
                            <div class="col-12" style="line-height: 20px;">
                                <a href="" class="text-decoration-none text-dark">
                                    <div class="row my-3">
                                        <div class="col-3"><img src="allfile/img/grand-theft-auto-gta-v-Icon.webp"
                                                loading="lazy" style="border-radius: 10px;" height="70" width="70" alt=""></div>
                                        <div class="col-9">
                                            <span class="fw-bold" style="font-size: 13px;">Grand Theft Auto GTA
                                                5</span><br>
                                            <span class="text-success" style="font-size: 13px;">Pc Games</span><br>
                                            <span class="fs-5">63.3</span>GB
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-12" style="line-height: 20px;">
                                <a href="" class="text-decoration-none text-dark">
                                    <div class="row my-3">
                                        <div class="col-3"><img src="allfile/img/car-for-sale-simulator-2023-Icon.webp"
                                                loading="lazy" style="border-radius: 10px;" height="70" width="70" alt=""></div>
                                        <div class="col-9">
                                            <span class="fw-bold" style="font-size: 13px;">Car For Sale Simulator
                                                2023</span><br>
                                            <span class="text-success" style="font-size: 13px;">Pc Games</span><br>
                                            <span class="fs-5">2.2</span>GB
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-12" style="line-height: 20px;">
                                <a href="" class="text-decoration-none text-dark">
                                    <div class="row my-3">
                                        <div class="col-3"><img src="allfile/img/supermarket-simulator-Icon.webp"
                                                loading="lazy" style="border-radius: 10px;" height="70" width="70" alt=""></div>
                                        <div class="col-9">
                                            <span class="fw-bold" style="font-size: 13px;">Supermarket
                                                Simulator</span><br>
                                            <span class="text-success" style="font-size: 13px;">Pc Games</span><br>
                                            <span class="fs-5">888</span>MB
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-12" style="line-height: 20px;">
                                <a href="" class="text-decoration-none text-dark">
                                    <div class="row my-3">
                                        <div class="col-3"><img src="allfile/img/grand-theft-auto-vice-city-Icon.webp"
                                                loading="lazy" style="border-radius: 10px;" height="70" width="70" alt=""></div>
                                        <div class="col-9">
                                            <span class="fw-bold" style="font-size: 13px;">Grand Theft Auto: Vice
                                                City</span><br>
                                            <span class="text-success" style="font-size: 13px;">Pc Games</span><br>
                                            <span class="fs-5">6.3</span>GB
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-12" style="line-height: 20px;">
                                <a href="" class="text-decoration-none text-dark">
                                    <div class="row my-3">
                                        <div class="col-3"><img src="allfile/img/the-long-drive-Icon.webp" loading="lazy"
                                                style="border-radius: 10px;" height="70" width="70" alt=""></div>
                                        <div class="col-9">
                                            <span class="fw-bold" style="font-size: 13px;">The Long Drive</span><br>
                                            <span class="text-success" style="font-size: 13px;">Pc Games</span><br>
                                            <span class="fs-5">359</span>MB
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-12" style="line-height: 20px;">
                                <a href="" class="text-decoration-none text-dark">
                                    <div class="row my-3">
                                        <div class="col-3"><img src="allfile/img/grand-theft-auto-vice-city-Icon.webp"
                                                loading="lazy" style="border-radius: 10px;" height="70" width="70" alt=""></div>
                                        <div class="col-9">
                                            <span class="fw-bold" style="font-size: 13px;">Grand Theft Auto: Vice
                                                City</span><br>
                                            <span class="text-success" style="font-size: 13px;">Pc Games</span><br>
                                            <span class="fs-5">6.3</span>GB
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-12" style="line-height: 20px;">
                                <a href="" class="text-decoration-none text-dark">
                                    <div class="row my-3">
                                        <div class="col-3"><img src="allfile/img/the-long-drive-Icon.webp" loading="lazy"
                                                style="border-radius: 10px;" height="70" width="70" alt=""></div>
                                        <div class="col-9">
                                            <span class="fw-bold" style="font-size: 13px;">The Long Drive</span><br>
                                            <span class="text-success" style="font-size: 13px;">Pc Games</span><br>
                                            <span class="fs-5">359</span>MB
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- categories end -->
@include('frontend._footer')
    <script src="{{ asset('allfile/js/jquery-3.6.4.min.js')}}"></script>
    <script src="{{ asset('allfile/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{ asset('allfile/js/script.js')}}"></script>
</body>

</html>