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
    <!-- menu bar start -->
    <header class="shadow">
        <section class="container-fluid border" id="full_page">
            <!-- topbar start -->
            <div class="container py-3">
                <div class="row gx-5">
                    <div class="col-12 col-md-6">
                        <div class="row">
                            <div class="col-2">
                                <a href="{{route('home')}}" class="btn btn-success"><i class="fa-solid fa-layer-group fa-beat"></i></a>
                            </div>
                            <div class="col-8">
                                <form action="{{route('search')}}" method="get">
                                    <div class="input-group">
                                        <input type="search" name="search" class="form-control"
                                            placeholder="Search Products Here">
                                        <button class="btn btn-success" type="submit"><i
                                                class="bi bi-search"></i></button>
                                    </div>
                                </form>
                            </div>
                            <div class="col-2 b-block d-lg-none">
                                <button class="btn btn-success" id="menu-bar"><i class="bi bi-justify"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 d-none d-lg-block">
                        <div class="row">
                            <div class="col-8"></div>
                            <div class="col-4"><a href="" class="btn btn-default btn-outline-light text-dark"><i
                                        class="bi bi-justify"></i> Categories</a></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- toopbar end -->
        </section>
        <!-- menu bar start -->
        <div class="container-fluid border-sm border-1" id="all_menu">
            <!-- for desktop only -->
            <div class="container d-none d-lg-block">
                <div class="row text-center">
                    @foreach ($category as $item)
                        <a class="col-12 col-md-2 menu" href="{{route('category',['id'=>$item->unique_id,'name'=>$item->name])}}">
                            <i class="{{$item->icon}}"></i>&nbsp;&nbsp; {{$item->name}}
                        </a>
                    @endforeach
                </div>
            </div>
            <!-- for desktop only -->
            <!-- for mobile / tablet only -->
            <div class="row text-start d-lg-none" style="display: none;" id="mobile">
                @foreach ($category as $item)
                        <a class="col-12 col-md-2 menu" href="{{route('category',['id'=>$item->unique_id,'name'=>$item->name])}}">
                            <i class="{{$item->icon}}"></i>&nbsp;&nbsp; {{$item->name}}
                        </a>
                @endforeach
            </div>
            <!-- for mobile / tablet only -->
        </div>
        <!-- menu bar end -->
        <!-- info layer start -->
        <div class="container-fluid border" id="info_layer">
            @foreach ($data as $item)    
                <div class="container">
                    <div class="row">
                        <div class="col-12 col-lg-8 text-light pt-2">
                            <p class="mb-0 fw-bold fs-5">{{$item->name}}</p>
                        </div>
                        <div class="col-12 col-lg-4 d-none d-lg-block  pt-2">
                            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb " class="">
                                <ol class="breadcrumb bg-transparent">
                                    <li class="breadcrumb-item"><a href="{{route('home')}}"
                                            class="text-light text-decoration-none">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page"><a href="{{route('category',['id'=>$item->unique_id,'name'=>$item->name])}}"
                                            class="text-light text-decoration-none"> {{$item->name}}</a></li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <!-- info layer end -->
    </header>
    <!-- content start -->
    <div class="container-fluid" id="all_categories">
        <div class="container">
            <div class="row g-3 container">
                @foreach ($data as $pro)    
                    <div class="col-12 col-lg-3">
                        <div class="row">
                            <div class="col-lg-12 col-12">
                                <div class="card shadow">
                                    <div class="card-body">
                                        <h5 class="">Primary Categories</h5>
                                        <hr>
                                        <div class="col-12" style="line-height: 20px;font-size: 15px;">
                                            @foreach ($category as $v)    
                                            <div class="row my-3">
                                                <div class="col-2">
                                                    <div class="form-check custom-checkbox d-flex align-items-center">
                                                                <a href="{{route('category',['id'=>$v->unique_id,'name'=>$v->name])}}">
                                                                <input type="radio" {{$v->unique_id==$pro->unique_id?'checked':''}} value="{{$v->unique_id}}" class="filter_radio" name="cate" id="customCheck{{$v->unique_id}}" onchange="window.location.href='{{route('category',['id'=>$v->unique_id,'name'=>$v->name])}}'">
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <div class="col-10 fw-bold">{{$v->name}}</div>
                                                    </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-12">
                                <div class="card shadow">
                                    <div class="card-body">
                                        <h5 class="">Sub Categories</h5>
                                        <hr>
                                        <div class="col-12" style="line-height: 20px;font-size: 15px;">
                                            <form action="" method="get" id="filterForm">
                                                @csrf
                                                @foreach ($sub as $val)     
                                                    <div class="row my-3">
                                                        <div class="col-2">
                                                            <div class="form-check custom-checkbox d-flex align-items-center">
                                                                <input type="radio" id="customCheck1" name="{{$val->name}}" class="filter-radio" value="{{$val->name}}" {{in_array($val->unique_id,$subcat) ? 'checked':''}} data-filter-name="{{$val->unique_id}}">
                                                            </div>
                                                        </div>
                                                        <div class="col-10 fw-bold">{{$val->name}}</div>
                                                    </div>
    
                                                    <script>
                                                        document.querySelectorAll('.filter-radio').forEach(function(radio) {
                                                            radio.addEventListener('change', function(e) {
                                                                const filterName = this.dataset.filterName;
                                                                const filterValue = this.value;

                                                                // Create a new URL object
                                                                const url = new URL(window.location.href);

                                                                // Set or update the filter in the URL
                                                                url.searchParams.set(filterName, filterValue);

                                                                // Redirect to the new URL (with updated query param)
                                                                window.location.href = url.toString();
                                                            });
                                                        });
                                                    </script>
    
                                                @endforeach
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-8">
                                @php
                                    $query = collect(request()->query())->except('page');
                                @endphp
                                
                                @if($query->isNotEmpty())
                                    <div class="filter-results mb-3">
                                        <h4>Results For:</h4>
                                        @foreach($query as $key => $value)
                                            <span class="badge bg-primary me-1">
                                                {{ $value }}
                                                <a href="#" class="text-white ms-1 remove-filter" data-key="{{ $key }}">
                                                    &times;
                                                </a>
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                        <div class="col-12">
                            <div class="card shadow side-border">
                                <div class="card-body row">
                                    <div class="col-lg-10 col-8">
                                        <h5 class="mb-0">{{$pro->name}}</h5>
                                    </div>
                                    <div class="col-lg-2 col-4">
                                        <select name="sorting" class="form-control" style="font-size: 13px;">
                                            <option value="">Sort By <i class="bi bi-caret-down-fill"></i></option>
                                            <option value="review">Popularity</option>
                                            <option value="sizehl">Size high to low</option>
                                            <option value="sizelh">Size low to high</option>
                                            <option value="newadd">Newly Added</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                                
                            @if ($query->isNotEmpty())
                                @include('frontend._filterSubCatProduct')
                            @else    
                                @include('frontend._categoryFilterProduct')
                            @endif  
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- content end -->
    @include('frontend._footer')
    <script src="{{ asset('allfile/js/jquery-3.6.4.min.js')}}"></script>
    <script src="{{ asset('allfile/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{ asset('allfile/js/script.js')}}"></script>
    <script>
        document.querySelectorAll('.remove-filter').forEach(function(el) {
            el.addEventListener('click', function(e) {
                e.preventDefault();

                const keyToRemove = this.dataset.key;
                const url = new URL(window.location.href);

                url.searchParams.delete(keyToRemove); // Remove that specific query param

                window.location.href = url.toString(); // Reload page with updated URL
            });
        });
</script>

</body>

</html>