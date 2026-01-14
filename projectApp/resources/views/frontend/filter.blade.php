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

    <div class="container-fluid" id="all_categories">
        <div class="container">
            <div class="row g-3">
                <div class="col-12 col-lg-8">
                    @foreach ($products as $item)    
                        <div class="card shadow">
                                    <div class="card-body row">
                                        <div class="col-lg-1 col-12">
                                            <img src="{{asset('storage/'.$item->image)}}" height="50" width="50" class="rounded-pill" alt="">
                                        </div>
                                        <div class="col-lg-5 col-12" style="line-height: 18px;margin: 5px 0px;">
                                                <a href="{{route('about',['id'=>$item->unique_id,'name'=>$item->title])}}" class="text-decoration-none text-dark">
                                                    <span class="title" style="font-size: 13px;font-weight: bold;">{{$item->title}}</span> <br>
                                                    <span class="" style="font-size: 12px;">The latest version of the popular
                                                        productivity suite</span><br>
                                                    <span class="text-success" style="font-size: 12px;font-weight: 500;">{{$item->name}}</span>
                                                </a>
                                            </div>
                                        <div class="col-lg-2 col-12">
                                            <div class="d-flex d-sm-block justify-content-around">
                                                <div class="col-6 col-lg-12"><i class="{{$item->icon}} text-info fs-5"></i><a href="" class="text-decoration-none text-dark"><span
                                                        style="font-size: 13px;font-weight: 600;"> {{$item->name}}</span></a></div>
                                                <div class="col-6 col-lg-12 fw-bold text-end text-sm-start">
                                                    <p style="font-size: 13px;"><i class="bi bi-download"></i> {{ number_format($item->downloads,0) }} </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-6">
                                            <div class="row">
                                                <div class="col-12 fw-bold d-flex justify-content-start justify-content-sm-center"><span
                                                        style="font-size: 14px;">Reputation</span></div>
                                                <div class="col-12 d-flex justify-content-start justify-content-sm-center">
                                                        @php
                                                            $rating = $item->rating ?? 0;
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
                                                {{$item->size}}
                                            </div>
                                        </div>
                                    </div>
                        </div>
                    @endforeach
                </div>
                <div class="col-12 col-lg-4">
                    {{-- for advertisement only --}}
                </div>
            </div>
        </div>
    </div>
    @include('frontend._footer')

    <script src="{{ asset('allfile/js/jquery-3.6.4.min.js')}}"></script>
    <script src="{{ asset('allfile/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{ asset('allfile/js/script.js')}}"></script>
</body>
</html>