{{-- @foreach ($pro->subcategories as $val) 
                                    @foreach ($val->products as $v)    
                                        <div class="card shadow">
                                            <div class="card-body row">
                                                <div class="col-lg-1 col-12">
                                                    <img src="{{asset('storage/'.$v->image)}}" width="50" class="rounded-pill" height="50" alt="">
                                                </div>
                                                <div class="col-lg-5 col-12" style="line-height: 18px;margin: 5px 0px;">
                                                    <a href="{{route('about',['id'=>$v->unique_id,'name'=>$v->title])}}" class="text-decoration-none text-dark">
                                                        <span class="title" style="font-size: 13px;font-weight: bold;">{{$v->title}}</span> <br>
                                                        <span class="" style="font-size: 12px;">The latest version of the popular
                                                            productivity suite</span><br>
                                                        <span class="text-success" style="font-size: 12px;font-weight: 500;">{{$val->name}}</span>
                                                    </a>
                                                </div>
                                                <div class="col-lg-2 col-12">
                                                    <div class="d-flex d-sm-block justify-content-around">
                                                        <div class="col-6 col-lg-12"><i class="{{$pro->icon}} text-info fs-5"></i><a
                                                                href="{{route('category',['id'=>$pro->unique_id,'name'=>$pro->name])}}" class="text-decoration-none text-dark"><span
                                                                    style="font-size: 13px;font-weight: 600;"> {{$pro->name}}</span></a></div>
                                                        <div class="col-6 col-lg-12 fw-bold text-end text-sm-start">
                                                            <p style="font-size: 13px;"><i class="bi bi-download"></i> {{number_format($v->downloads,0)}} </p>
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
                            @endforeach --}}