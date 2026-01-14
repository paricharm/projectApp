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
    </header>