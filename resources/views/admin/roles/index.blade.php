@extends('admin.master')

@section('title', 'لوحة تحكم فريلانقو | قسم المستخدمين')

@section('css')
    <style>
        .dataTables_wrapper {
            overflow-x: auto;
        }

        .fixed-column {
            background-color: #f8f9fa;
            z-index: 1;
        }

        .product {
            position: relative;
            cursor: pointer;
        }

        .description-box {
            max-height: 50px;
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            border: 1px solid #ccc;
            padding: 5px;
            border-radius: 5px;
            background-color: #ffffff;
        }

        .scroll-box {
            max-height: 150px;
            overflow-y: auto;
            display: none;
            border: 1px solid #7212df;
            padding: 10px;
            border-radius: 5px;
            background-color: #f9f9f9;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: absolute;
            z-index: 10;
            top: 0;
            left: 0;
            width: 100%;
        }

        .product:hover .scroll-box {
            display: block;


        }

        .description-box:hover {
            max-height: 200px;

        }

        #sizes-container {
            margin-top: 15px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f9f9f9;
        }

        .size-inputs .form-control {
            flex-grow: 1;
        }



        .show-sizes-btn {
            position: relative;
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .show-sizes-btn:hover {
            background-color: #0056b3;
        }



        .color-picker {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .color-box {
            width: 30px;
            height: 30px;
            border: 2px solid #ccc;
            cursor: pointer;
            border-radius: 5px;
            transition: transform 0.2s, border-color 0.2s;
        }

        .color-box:hover {
            transform: scale(1.1);
            border-color: #7212df;
        }

        .color-box.selected {
            border-color: #7212df;
            box-shadow: 0 0 5px #7212df;
        }

        #selected-colors {
            color: #7212df;
        }

        /* ضبط حجم السلايدر */
        .album-swiper {
            width: 90px;
            /* عرض السلايدر */
            height: 90px;
            /* ارتفاع السلايدر */
            border: 1px solid #ddd;
            /* حواف مشابهة للصورة */
            border-radius: 4px;
            /* زوايا مدورة */
            padding: 2px;
            /* مسافة داخلية */
            overflow: hidden;
            /* منع تجاوز الصور */
        }

        /* ضبط حجم الصور داخل السلايدر */
        .album-swiper .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            /* لجعل الصور تتناسب مع الحجم */
        }

        /* تصغير حجم الأزرار */
        .album-swiper .swiper-button-next,
        .album-swiper .swiper-button-prev {
            font-size: 10px;
            /* حجم أصغر للأزرار */
            color: #000;
            /* لون الأزرار */
        }


        /* تصغير حجم الأزرار */
        .album-swiper .swiper-button-next,
        .album-swiper .swiper-button-prev {
            font-size: 12px;
            /* حجم النص داخل الأزرار */
            width: 15px;
            /* عرض الزر */
            height: 15px;
            /* ارتفاع الزر */
            color: #000;
            /* لون الأزرار */
            background-color: rgba(255, 255, 255, 0.8);
            /* خلفية خفيفة للزر */
            border-radius: 50%;
            /* جعل الزر دائريًا */
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.2);
            /* ظل صغير للأزرار */
        }

        /* ضبط مكان الأزرار بالنسبة للسلايدر */
        .album-swiper .swiper-button-next {
            right: -10px;
            /* المسافة من الحافة اليمنى */
        }

        .album-swiper .swiper-button-prev {
            left: -10px;
            /* المسافة من الحافة اليسرى */
        }

        /* تحسين التفاعل عند المرور بالفأرة */
        .album-swiper .swiper-button-next:hover,
        .album-swiper .swiper-button-prev:hover {
            background-color: rgba(0, 0, 0, 0.6);
            /* تغيير الخلفية عند التفاعل */
            color: #fff;
            /* تغيير لون الأيقونة */
        }
    </style>
@stop

@section('content')
    {{-- تصفية --}}
    <div class="row">
        <div class="col-12 col-lg-12 col-xl-12 d-flex">
            <div class="card radius-10 w-100 shadow-sm border-0">
                <div class="card-header bg-white border-0">
                    <div class="row g-3 align-items-center">
                        <div class="col">
                            <h5 class="mb-0 text-primary"> التصفية</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body bg-light">
                    <div class="row mb-3">
                        <div class="col-md-4 mb-3">
                            <input type="text" id="search-name" class="form-control search_input"
                                placeholder="اسم الصلاحية ">
                        </div>
                        <div class="col-md-4 mb-3">
                            <input type="text" id="search-description" class="form-control search_input"
                                placeholder="وصف الصلاحية">
                        </div>
                        <div class="col-md-4 mb-3">
                            <input type="text" id="search-guard_name" class="form-control search_input"
                                placeholder="مستحق الصلاحية">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mb-3">
                        <button type="submit" id="search_btn" class="btn btn-primary col-6">
                            <i class="fa fa-search"></i> بحث
                        </button>
                        <button type="reset" id="clear_btn" class="btn btn-secondary col-6">
                            <i class="fa fa-undo"></i> إعادة تهيئة
                        </button>
                    </div>


                </div>
            </div>
        </div>
    </div>


    {{-- edit --}}
    <div class="row">
        <div class="col-12">
            <div class="card radius-10 w-100">
                <div class="card-header bg-transparent">
                    <h5 class="mb-0">@lang('إضافة دور')</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <form class="form_add" action="{{ route('admin.role.store') }}" id="form_add"
                            enctype="multipart/form-data" action="" method="POST">
                            @csrf
                            <div class="mb-2 form-group">
                                <label class="form-label">@lang('اسم الدور')</label>
                                <input placeholder="@lang('اسم الدور')" name="name" class="form-control" type="text">
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="mb-2 form-group">
                                <label class="form-label">@lang(' مستحق الصلاحية')</label>
                                <select id="email" placeholder="@lang('وصف الصلاحية ')" name="guard" class="form-control">
                                    <option disabled selected>حدد المستحق </option>
                                    @foreach ($guards as $key => $value)
                                        <option value="{{ $value }}">{{ $key }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="mb-2 form-group">
                                <label class="form-label">@lang('الصلاحيات و الأذونات')</label>
                                <div class="row">
                                    @foreach ($permissions as $guard => $perms)
                                        <div class="col-md-4">
                                            <h5 class="mt-3">{{ __($guard) }}</h5>
                                            @foreach ($perms as $perm)
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]"
                                                        value="{{ $perm->id }}" id="perm-{{ $perm->id }}">
                                                    <label class="form-check-label" for="perm-{{ $perm->id }}">
                                                        {{ $perm->description }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <div class="my-3 d-flex gap-2">

                                <button class="btn w-100 text-white btn-add" type="submit"
                                    style="background-color: #7212df; border-radius: 10px;">
                                    <i class="fa fa-plus"></i> إضافة دور جديد
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>





        <div class="modal fade" dir="rtl" id="edit-modal" tabindex="-1" aria-labelledby="editLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editLabel">تعديل الصلاحية</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="form_edit" method="POST " action="{{ route('admin.role.update') }}"
                            enctype="multipart/form-data">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="id" id="id">

                            <div class="mb-2">
                                <label>اسم الدور</label>
                                <input type="text" name="name" id="edit_name" class="form-control">
                            </div>

                            <div class="mb-2">
                                <label>مستحق الصلاحية</label>
                                <select name="guard" id="edit_guard" class="form-control">
                                    @foreach ($guards as $key => $value)
                                        <option value="{{ $value }}">{{ $key }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary col-12">تعديل</button>
                                <button type="button" class="btn btn-secondary col-12"
                                    data-bs-dismiss="modal">إغلاق</button>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        {{-- datatable --}}
        <div class="row">
            <div class="col-12 col-lg-12 col-xl-12 d-flex">
                <div class="card radius-10 w-100">
                    <div class="card-header bg-transparent">
                        <div class="row g-3 align-items-center">
                            <div class="col">
                                <h5 class="mb-0">@lang('الأدوار')</h5>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable" class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>@lang('اسم الدور')</th>
                                        <th>@lang('مستحق الصلاحية')</th>
                                        <th>@lang('العمليات')</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>



    @stop


    @section('js')



        <script>
            var table = $('#datatable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('admin.role.getdata') }}",
                    data: function(d) {
                        d.name = $('#search-name').val();
                        d.description = $('#search-description').val();
                        d.guard_name = $('#search-guard_name').val();

                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'name',
                        name: 'name',
                        orderable: false,
                        searchable: false

                    },
                    {
                        data: 'guard',
                        name: 'description',
                        orderable: false,
                        searchable: false
                    },


                    {
                        data: "action",
                        orderable: false,
                        searchable: false,
                    },
                ],
                language: {
                    url: "{{ asset('datatable_custom/i18n/ar.json') }}",
                }
            });
            $(document).ready(function() {
                $(document).on('click', '.update_btn', function(e) {
                    e.preventDefault();
                    var button = $(this);
                    var id = button.data('id');
                    var name = button.data('name');
                    var guard = button.data('guard');
                    console.log("Clicked:", id, name, guard);

                    $('#id').val(id);
                    $('#edit_name').val(name);
                    $('#edit_guard').val(guard);
                });
            });
        </script>

    @stop
