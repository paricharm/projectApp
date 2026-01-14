<!doctype html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang=""> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8" lang=""> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9" lang=""> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang=""> <!--<![endif]-->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Ela Admin - HTML5 Admin Template</title>
    <meta name="description" content="Ela Admin - HTML5 Admin Template">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" href="https://i.imgur.com/QRAUqs9.png">
    <link rel="shortcut icon" href="https://i.imgur.com/QRAUqs9.png">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/normalize.css@8.0.0/normalize.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lykmapipo/themify-icons@0.1.2/css/themify-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pixeden-stroke-7-icon@1.2.3/pe-icon-7-stroke/dist/pe-icon-7-stroke.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/3.2.0/css/flag-icon.min.css">
    <link rel="stylesheet" href="{{asset('assets/css/cs-skin-elastic.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
    <!-- <script type="text/javascript" src="https://cdn.jsdelivr.net/html5shiv/3.7.3/html5shiv.min.js"></script> -->
    <link href="https://cdn.jsdelivr.net/npm/chartist@0.11.0/dist/chartist.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/jqvmap@1.5.1/dist/jqvmap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/weathericons@2.1.0/css/weather-icons.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@3.9.0/dist/fullcalendar.min.css" rel="stylesheet" />

   <style>
    #weatherWidget .currentDesc {
        color: #ffffff!important;
    }
        .traffic-chart {
            min-height: 335px;
        }
        #flotPie1  {
            height: 150px;
        }
        #flotPie1 td {
            padding:3px;
        }
        #flotPie1 table {
            top: 20px!important;
            right: -10px!important;
        }
        .chart-container {
            display: table;
            min-width: 270px ;
            text-align: left;
            padding-top: 10px;
            padding-bottom: 10px;
        }
        #flotLine5  {
             height: 105px;
        }

        #flotBarChart {
            height: 150px;
        }
        #cellPaiChart{
            height: 160px;
        }

    </style>
</head>

<body>
        @include('partials._sidebar')
    <!-- Right Panel -->
    <div id="right-panel" class="right-panel">
        @include('partials._header')
        <!-- Content -->
        <div class="content">
            <!-- Animated -->
            <div class="animated fadeIn">
                <!-- Widgets  -->
                <div class="row">
                    <div class="col-lg-12 col-12">
                        <div class="card shadow">
                            <div class="card-header bg-white"><h3 class="text-center">Update Application Details</h2></div>
                            <div class="card-body col-lg-9 container">
                                    @foreach ($data as $item)
                                        <form action="{{route('admin.product.update',['id'=>$item->unique_id])}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row my-2">
                                        <div class="col-3">Title</div>
                                        <div class="col-9"><input type="text" name="name" value="{{$item->title}}" class="form-control @error('name'){{'is-invalid'}}@enderror"><span class="text-danger">
                                            @error('name'){{$message}}@enderror</span>
                                        </div>
                                        
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-3">Image</div>
                                        <div class="col-7"><input type="file" name="image" accept=".png,.jpg,.jpeg,.webp" class="form-control @error('image'){{'is-invalid'}}@enderror"><span class="text-danger">
                                            @error('image'){{$message}}@enderror</span>
                                        </div> 
                                        <div class="col-2"><img src="{{ asset('storage/' . $item->image) }}" alt=""></div>
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-3">Link</div>
                                        <div class="col-9"><input type="text" name="url" value="{{$item->link}}" class="form-control @error('url'){{'is-invalid'}}@enderror"><span class="text-danger">
                                            @error('url'){{$message}}@enderror</span>
                                        </div> 
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-3">Downloads</div>
                                        <div class="col-9"><input type="number" name="download" value="{{$item->downloads}}" class="form-control @error('download'){{'is-invalid'}}@enderror"><span class="text-danger">
                                            @error('download'){{$message}}@enderror</span>
                                        </div> 
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-3">Size</div>
                                        <div class="col-9"><input type="text" name="size" value="{{$item->size}}" class="form-control @error('size'){{'is-invalid'}}@enderror"><span class="text-danger">
                                            @error('size'){{$message}}@enderror</span>
                                        </div> 
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-3">Created By</div>
                                        <div class="col-9"><input type="text" name="creator" value="{{$item->created}}" class="form-control @error('creator'){{'is-invalid'}}@enderror"><span class="text-danger">
                                            @error('creator'){{$message}}@enderror</span>
                                        </div> 
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-3">Version</div>
                                        <div class="col-9"><input type="text" name="version" value="{{$item->version}}" class="form-control @error('version'){{'is-invalid'}}@enderror"><span class="text-danger">
                                            @error('version'){{$message}}@enderror</span>
                                        </div> 
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-3">Licensed Type</div>
                                        <div class="col-9"><input type="text" name="license" value="{{$item->license}}" class="form-control @error('license'){{'is-invalid'}}@enderror"><span class="text-danger">
                                            @error('license'){{$message}}@enderror</span>
                                        </div> 
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-3">Language</div>
                                        <div class="col-9"><input type="text" name="language" value="{{$item->language}}" class="form-control @error('language'){{'is-invalid'}}@enderror"><span class="text-danger">
                                            @error('language'){{$message}}@enderror</span>
                                        </div> 
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-3">Requirement</div>
                                        <div class="col-9"><input type="text" name="requirement" value="{{$item->requirement}}" class="form-control @error('requirement'){{'is-invalid'}}@enderror"><span class="text-danger">
                                            @error('requirement'){{$message}}@enderror</span>
                                        </div> 
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-3">Release date</div>
                                        <div class="col-9"><input type="date" name="release" value="{{$item->release}}" class="form-control @error('release'){{'is-invalid'}}@enderror"><span class="text-danger">
                                            @error('release'){{$message}}@enderror</span>
                                        </div> 
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-3">Rating</div>
                                        <div class="col-9"><input type="number" name="rating" value="{{$item->rating}}" class="form-control @error('rating'){{'is-invalid'}}@enderror"><span class="text-danger">
                                            @error('rating'){{$message}}@enderror</span>
                                        </div> 
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-3">Sub Category</div>
                                        <div class="col-9">
                                            <select name="subcategory" class="form-control" id="">
                                                <option value="">---- Select ----</option>
                                                @foreach ($sub as $i)
                                                    <option value="{{$i->unique_id}}" {{$i->unique_id==$item->subcat_id ?'selected':''}}>{{$i->name}}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger">@error('category'){{$message}}@enderror</span>
                                        </div> 
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-3">Overview</div>
                                        <div class="col-9">
                                            <textarea name="overview" class="form-control @error('overview'){{'is-invalid'}}@enderror" cols="10" rows="3">{{$item->overview}}</textarea>
                                            <span class="text-danger">@error('overview'){{$message}}@enderror</span>
                                        </div> 
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-3">Description</div>
                                        <div class="col-9">
                                            <textarea name="description" class="form-control @error('description'){{'is-invalid'}}@enderror" cols="10" rows="3">{{$item->description}}</textarea>
                                            <span class="text-danger">@error('description'){{$message}}@enderror</span>
                                        </div> 
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-3">Product Info</div>
                                        <div class="col-9">
                                            <textarea name="info" class="form-control @error('info'){{'is-invalid'}}@enderror" cols="10" rows="3">{{$item->info}}</textarea>
                                            <span class="text-danger">@error('info'){{$message}}@enderror</span>
                                        </div> 
                                    </div>
                                    <div class="row my-2">
                                        <div class="col-3"></div>
                                        <div class="col-9"><input type="submit" name="submit" class="btn btn-success btn-block"></div>
                                    </div>
                                </form>
                                    @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Widgets -->
            </div>
            <!-- .animated -->
        </div>
        <!-- /.content -->
        <div class="clearfix"></div>
         @include('partials._footer') 
    </div>
    <!-- /#right-panel -->

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.4/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-match-height@0.7.2/dist/jquery.matchHeight.min.js"></script>
    <script src="{{asset('assets/js/main.js')}}"></script>

    <!--  Chart js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.7.3/dist/Chart.bundle.min.js"></script>

    <!--Chartist Chart-->
    <script src="https://cdn.jsdelivr.net/npm/chartist@0.11.0/dist/chartist.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartist-plugin-legend@0.6.2/chartist-plugin-legend.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/jquery.flot@0.8.3/jquery.flot.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flot-pie@1.0.0/src/jquery.flot.pie.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flot-spline@0.0.1/js/jquery.flot.spline.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/simpleweather@3.1.0/jquery.simpleWeather.min.js"></script>
    <script src="{{asset('assets/js/init/weather-init.js')}}"></script>

    <script src="https://cdn.jsdelivr.net/npm/moment@2.22.2/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@3.9.0/dist/fullcalendar.min.js"></script>
    <script src="{{asset('assets/js/init/fullcalendar-init.js')}}"></script>
</body>
</html>
