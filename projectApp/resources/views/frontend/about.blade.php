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
    <section id="content" class="my-3">
        <div class="container">
            <div class="row g-3">
                    @foreach ($product as $item)    
                    <div class="col-12 col-lg-8">
                        <div class="card shadow">
                            <div class="card-body">
                                <h4 class="text-start">{{$item->title}}</h4>
                                <p class="text-muted" style="font-size: 14px;">{{$item->description}}</p>
                                <div class="content-image">
                                    <img src="{{asset('storage/'.$item->image)}}" class="img-fluid" alt="">
                                </div>
                                <p class="mt-3" style="font-size: 14px;">{{$item->overview}}.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4">
                        <div class="row g-3">
                            <div class="col-12 col-lg-12">
                                <div class="card shadow">
                                    <div class="card-body">
                                        <h1 class="text-center">{{$item->size}}</h1>
                                        <p class="text-center">
                                            <span class="badge text-bg-danger">{{$item->rating}}</span> (
                                                @php
                                                    $rating = $item->rating ?? 0;
                                                    $fullStars = floor($rating);
                                                    $halfStar = ($rating - $fullStars) >= 0.5;
                                                    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                                                @endphp
                                                @for ($i = 0; $i < $fullStars; $i++)
                                                    <i class="fa fa-star text-warning"></i>
                                                @endfor

                                                @if ($halfStar)
                                                    <i class="fa-regular text-warning fa-star-half-alt"></i>
                                                @endif

                                                @for ($i = 0; $i < $emptyStars; $i++)
                                                    <i class="fa-regular fa-star text-warning"></i>
                                                @endfor
                                            )
                                        </p>
                                        <a class="btn col-12 btn-warning text-light" href="{{$item->link}}" target="_parent"><i
                                                class="bi bi-lightning-charge-fill"></i> Fast Download </a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-12 col-lg-12">
                                <div class="card shadow">
                                    <div class="card-body">

                                        <table class="table bordered">
                                            <tr>
                                                <th colspan="2">
                                                    <h4 class="text-start">Product Information</h4>
                                                </th>
                                            </tr>
                                            <tr style="font-size: 12px;">
                                                <td class="py-3">
                                                    <span>Created by</span>
                                                </td>
                                                <td class="py-3 text-end">
                                                    <span>{{$item->created}}</span>
                                                </td>
                                            </tr>
                                            <tr style="font-size: 12px;">
                                                <td class="py-3">
                                                    <span>Version</span>
                                                </td>
                                                <td class="py-3 text-end">
                                                    <span>{{$item->version}}</span>
                                                </td>
                                            </tr>
                                            <tr style="font-size: 12px;">
                                                <td class="py-3">
                                                    <span>Licensed Type</span>
                                                </td>
                                                <td class="py-3 text-end">
                                                    <span>{{$item->license}}</span>
                                                </td>
                                            </tr>
                                            <tr style="font-size: 12px;">
                                                <td class="py-3">
                                                    <span>Release Date</span>
                                                </td>
                                                <td class="py-3 text-end">
                                                    <span>
                                                    {{ \Carbon\Carbon::parse($item->release)->format('M d Y') }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr style="font-size: 12px;">
                                                <td class="py-3">
                                                    <span>Languages</span>
                                                </td>
                                                <td class="py-3 text-end">
                                                    <span>{{$item->language}}</span>
                                                </td>
                                            </tr>
                                            <tr style="font-size: 12px;">
                                                <td class="py-3">
                                                    <span>Requirements</span>
                                                </td>
                                                <td class="py-3 text-end">
                                                    <span>{{$item->requirement}}</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-lg-12">
                                <div class="card shadow">
                                    <div class="card-body">
                                        {{-- for advertise only --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-8">
                        @if (session()->has('success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            {{session('success')}}
                                        </div>   
                        @endif
                        <div class="card shadow py-3">
                            <div class="card-body">
                                <h5 class="text-start ">Comments</h5>
                                <h6 class="text-start mt-3">Leave a comment</h6>
                                <form action="{{route('addcomment')}}" method="post">
                                    @csrf
                                    <div class="row" style="font-size: 13px;">
                                        
                                        <div class="col-12 col-lg-6 my-2">
                                            <div class="row">
                                                <div class="col-3">Name :</div>
                                                <div class="col-12"> <input type="text" placeholder="Enter Your Name" class="form-control @error('name'){{'is-invalid'}}@enderror" name="name"><span class="text-danger">@error('name'){{$message}}@enderror</span></div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6 my-2">
                                            <div class="row">
                                                <div class="col-3">Email :</div>
                                                <div class="col-12"> <input type="email" placeholder="Enter Your Email" class="form-control @error('email'){{'is-invalid'}}@enderror" name="email"><span class="text-danger">@error('email'){{$message}}@enderror</span><input type="hidden" readonly value="{{$item->unique_id}}" name="pro_id"></div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-12 my-2">
                                            <div class="row">
                                                <div class="col-3">Message :</div>
                                                <div class="col-12"> <textarea name="message"  class="form-control @error('message'){{'is-invalid'}}@enderror" rows="3" placeholder="Enter Your Message" id=""></textarea><span class="text-danger">@error('message'){{$message}}@enderror</span></div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6 my-2">
                                            <div class="row">
                                                <div class="col-3"></div>
                                                <div class="col-12"> <input type="submit" class="btn btn-block btn-success col-6" value="Add Comment"></div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @foreach ($related as $item)    
                    <div class="col-12 col-lg-4">
                        <div class="card shadow">
                            <div class="card-body">
                                <h5 class="">Related Product</h5>
                                <hr>
                                <div class="col-12" style="line-height: 20px;">
                                    <a href="{{route('about',['id'=>$item->unique_id,'name'=>$item->title])}}" class="text-decoration-none text-dark">
                                        <div class="row my-3">
                                            <div class="col-3"><img src="{{asset('storage/'.$item->image)}}"
                                                    loading="lazy" style="border-radius: 10px;" height="70" width="70"
                                                    alt="">
                                            </div>
                                            <div class="col-9">
                                                <span class="fw-bold" style="font-size: 13px;">{{$item->title}}</span><br>
                                                <span class="text-success" style="font-size: 13px;">{{$item->subcategories->name}}</span><br>
                                                <span class="fs-5">{{$item->size}}</span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
        </div>
    </section>
    @include('frontend._footer')
    <script src="{{ asset('allfile/js/jquery-3.6.4.min.js')}}"></script>
    <script src="{{ asset('allfile/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{ asset('allfile/js/script.js')}}"></script>
</body>

</html>