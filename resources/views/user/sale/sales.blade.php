@extends('layouts.dash_master')
@section('title')
    <title>
        {{ __('dash.sales') }}</title>
@endsection

@section('dash-content')
    <div class="content-header row">
        <div class="content-header-left col-md-9 col-12 mb-2">
            <div class="row breadcrumbs-top">
                <div class="col-12">
                    <h2 class="content-header-title float-start mb-0">{{ __('dash.sales List') }}</h2>
                    <div class="breadcrumb-wrapper">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">{{ __('dash.Home') }}</a>
                            </li>
                            <li class="breadcrumb-item"> {{ __('dash.sales') }}
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="content-header-right text-md-end col-md-3 col-12 d-md-block  ">
            <div class="mb-1 breadcrumb-right">
                <a class="btn btn-primary create_sale"><i data-feather='plus'></i> {{ __('dash.Add New') }}</a>
            </div>
        </div>
        <div class="form-check  m-2">
                    <label class="form-check-label" for="print_invoice">طباعة الفاتورة عند الانشاء</label>
                    <input class="form-check-input" type="checkbox" id="print_invoice">
      </div>
        {{-- فلاتر --}}
        <div class="section-body">
            <div class="card">
                <h5 class="card-header">تصفية البيانات</h5>
                <div class="card-body row">
                    <x-select-field label="نوع الفاتورة" id="type" name="type" :options="[
                        '' => 'الكل',
                        'unpaid' => 'فواتير غير مسددة',
                        'paid' => 'فواتير مسددة بالكامل',
                    ]"
                        value="{{ old('type') }}" col='3' />
                    <x-select-field label="كاش/بنكي" id="pay_type" name="pay_type" :options="[
                        '' => 'الكل',
                        'bank' => 'فواتير بنكية',
                        'cash' => 'فواتير نقدية',
                    ]"
                        value="{{ old('pay_type') }}" col='3' />

                    <div class="col-md-2">
                        <label>من</label>
                        <input type="date" name="from" id="from" class="form-control">
                    </div>
                    <div class="col-md-2">
                        <label>إلى</label>
                        <input type="date" name="to" id="to" class="form-control">
                    </div>
                    <div class="col-md-1 mt-2">
                        <button type="button" name="filter" id="filter" class="btn btn-primary ">بحث</button>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive table-invoice">
                                <table class="order-list-table table table-striped text-center">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>رقم الفاتورة</th>
                                            <th>اسم العميل</th>
                                            <th>الهاتف</th>
                                            <th>اجمالي المبلغ</th>
                                            <th>المبلغ المدفوع</th>
                                            <th> حالة السداد</th>
                                            <th>تاريخ الإنشاء</th>
                                            <th>العمليات</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                        <div class="row mb-3 text-center">
                            <div class="col-md-6 outgoing-box">
                                <div class="alert alert-primary">
                                    إجمالي المبيعات:
                                    <strong id="total_amount">0.00</strong>
                                </div>
                            </div>
                            <div class="col-md-6 incoming-box">
                                <div class="alert alert-success">
                                    إجمالي المدفوعات :
                                    <strong id="total_paid_amount">0.00</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Delete sales Modal -->
        <div class="modal fade modal-danger text-start" id="deletesaleModal" tabindex="-1"
            aria-labelledby="deletesalesLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="deletesalesLabel">{{ __('dash.Confirm deletion') }}</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="X"></button>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('dash.Are you sure you want to delete this ? This action cannot be undone.') }}</p>
                    </div>
                    <div class="modal-footer">
                        <form method="POST" id="deletesaleForm">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">{{ __('dash.Close') }}</button>
                            <button type="submit" class="btn btn-danger"> {{ __('dash.Delete') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal -->
        <div class="modal fade text-start" id="ceratModal" tabindex="-1" aria-labelledby="ceratModal" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <!-- سيتم تحميل المحتوى هنا -->
                </div>
            </div>
        </div>
    @endsection
    @push('js')
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/feather-icons/4.28.0/feather.min.js"></script>

        <script>
            $(document).ready(function() {
                loadData();

                function loadData(type = '', pay_type = '', from = '', to = '') {
                    $('.order-list-table').DataTable().destroy();
                    $('.order-list-table').DataTable({
                        processing: true,
                        serverSide: true,
                        ajax: {
                            url: "{{ route('user.sale.index') }}",
                            data: {
                                type: type,
                                pay_type: pay_type,
                                from: from,
                                to: to
                            }
                        },



                        columns: [{
                                data: 'invoice_number',
                                defaultContent: '-',
                            },
                            {
                                data: 'name',
                                defaultContent: '-',
                                width: '20%', // 👈 العرض أكبر للعمود
                            },
                            {
                                data: 'phone',
                                defaultContent: '-'
                            },
                            {
                                data: 'total_amount',
                                defaultContent: '-'
                            },
                            {
                                data: 'paid_amount',
                                defaultContent: '-'
                            },
                            {
                                data: 'payment_status',
                                defaultContent: '-'
                            },
                            {
                                data: 'created_at'
                            },
                            {
                                data: 'actions',
                                orderable: false,
                                searchable: false,
                                width: '2%', // 👈 العرض أكبر للعمود
                            }
                        ],
                        order: [
                            [0, 'desc']
                        ],
                        dom: '<"d-flex justify-content-between align-items-center header-actions mx-1 row mt-75"' +
                            '<"col-lg-12 col-xl-6" l>' +
                            '<"col-lg-12 col-xl-6 pl-xl-75 pl-0"<"dt-action-buttons text-xl-right text-lg-left text-md-right text-left d-flex align-items-center justify-content-lg-end align-items-center flex-sm-nowrap flex-wrap mr-1"<"mr-1"f>B>>' +
                            '>t' +
                            '<"d-flex justify-content-between mx-2 row mb-1"' +
                            '<"col-sm-12 col-md-6"i>' +
                            '<"col-sm-12 col-md-6"p>' +
                            '>',
                        language: {
                            sLengthMenu: 'إظهار _MENU_',
                            search: 'بحث:',
                            searchPlaceholder: 'بحث..',
                            paginate: {
                                previous: '&nbsp;',
                                next: '&nbsp;'
                            }
                        },
                        buttons: [{
                            extend: 'collection',
                            className: 'btn btn-outline-secondary dropdown-toggle mr-2 mt-50',
                            text: feather.icons['share'].toSvg({
                                class: 'font-small-4 mr-50'
                            }) + 'تصدير',
                            buttons: [{
                                    extend: 'print',
                                    text: feather.icons['printer'].toSvg({
                                        class: 'font-small-4 mr-50'
                                    }) + 'طباعة',
                                    className: 'dropdown-item',
                                    exportOptions: {
                                        columns: [0, 1, 2, 3, 4, 6]
                                    },
                                    customize: function(win) {
                                        $(win.document.body).prepend(
                                            '<h3 style="text-align:center;">سجل  المبيعات</h3>'
                                        );
                                        $(win.document.body).find('table')
                                            .addClass('compact')
                                            .css('font-size', '12px');
                                    }
                                },
                                {
                                    extend: 'excelHtml5',
                                    text: feather.icons['file'].toSvg({
                                        class: 'font-small-4 mr-50'
                                    }) + 'Excel',
                                    className: 'dropdown-item',
                                    exportOptions: {
                                        columns: [0, 1, 2, 3, 4, 6]
                                    }
                                }
                            ],
                        }],
                    });

                    $('.order-list-table').DataTable().on('xhr.dt', function(e, settings, json, xhr) {
                        if (json) {
                            $('#total_paid_amount').text(
                                json.total_paid_amount.toLocaleString('en-US', {
                                    minimumFractionDigits: 2
                                })
                            );
                            $('#total_amount').text(
                                json.total_amount.toLocaleString('en-US', {
                                    minimumFractionDigits: 2
                                })
                            );
                        }
                    });
                }
                $('#filter').click(function() {
                    var type = $('#type').val();
                    var pay_type = $('#pay_type').val();
                    var from = $('#from').val();
                    var to = $('#to').val();
                    loadData(type, pay_type, from, to);
                });
            });
        </script>
        <script>
            // === 🗑 تأكيد الحذف ===
            function confirmDeletesale(saleId) {
                const form = document.getElementById('deletesaleForm');
                form.action = "{{ route('user.sale.destroy', ':id') }}".replace(':id', saleId);
                const modal = new bootstrap.Modal(document.getElementById('deletesaleModal'));
                modal.show();
            }

            // === ✏️ فتح نموذج التعديل عبر AJAX ===
            $(document).on('click', '#sale-edit', function(e) {
                e.preventDefault();
                var saleId = $(this).data('id');
                $.ajax({
                    url: "{{ route('user.sale.edit', ':id') }}".replace(':id', saleId),
                    method: 'GET',
                    success: function(response) {
                        $('#ceratModal .modal-content').html(response.modalContent);
                        $('#ceratModal').modal('show');
                    },
                    error: function() {
                        toastr.warning('حدث خطأ أثناء جلب بيانات الطلب.');
                    }
                });
            });

            // === 💾 حفظ التعديل عبر AJAX ===
            $(document).on('submit', '.saleEditForm', function(e) {
                e.preventDefault();
                var saleId = $(this).data('id');
                $('.text-danger').text(''); // مسح الأخطاء السابقة

                let form = $(this)[0];
                let formData = new FormData(form);
                formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

                $.ajax({
                    url: "{{ route('user.sale.update', ':id') }}".replace(':id', saleId),
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        $('#save').prop('disabled', true).text('جارِ الارسال...');
                    },
                    success: function(response) {
                        toastr.success(response.notification.messege || 'تم التحديث بنجاح');
                        $('#ceratModal').modal('hide');
                        $('.order-list-table').DataTable().ajax.reload(null,
                            false); // تحديث الجدول بدون إعادة تحميل الصفحة
                    },
                    error: function(xhr) {
                        toastr.error('تأكد من البيانات');
                        let errors = xhr.responseJSON.errors;
                        if (errors) {
                            $.each(errors, function(key, value) {
                                $('.error-' + key).text(value[0]);
                            });
                        }
                    }
                });
            });
        </script>
        <script>
            $(document).ready(function() {
                $('.create_sale').on('click', function() {
                    $.ajax({
                        url: "{{ route('user.sale.create') }}",
                        method: 'GET',
                        success: function(response) {
                            // تعيين المحتوى إلى المودال
                            $('#ceratModal .modal-content').html(response.modalContent);
                            $('#ceratModal').modal('show');
                        },
                        error: function() {
                            alert('حدث خطأ أثناء جلب بيانات الطلب.');
                        }
                    });
                });
            });
            //saleForm submit
            $(document).on('submit', '.saleForm', function(e) {
                e.preventDefault();
                // مسح الأخطاء السابقة
                $('.text-danger').text('');

                let form = $(this)[0];
                let formData = new FormData(form); // يدعم الصور والملفات

                $.ajax({
                    url: "{{ route('user.sale.store') }}",
                    method: 'POST',
                    data: formData,
                    processData: false, // مهم جداً
                    contentType: false, // مهم جداً
                    beforeSend: function() {
                        $('#save').prop('disabled', true).text('جارِ الارسال...');
                    },
                    success: function(response) {
                        toastr.success(response.notification.messege || 'تم الانشاء بنجاح');
                        $('#ceratModal').modal('hide');
                        if ($('#print_invoice').is(':checked')) {
                            let invoiceId = response.id;
                            if (invoiceId) {
                                let printInvoiceUrl = "{{ route('user.sale.print', ':id') }}";
                                let url = printInvoiceUrl.replace(':id', invoiceId);
                                window.open(url, '_blank');
                            } else {
                                console.warn('⚠️ لم يتم استلام معرف الفاتورة من السيرفر.');
                            }
                        }
                        $('.order-list-table').DataTable().ajax.reload(null,
                            false); // تحديث الجدول بدون إعادة تحميل الصفحة
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON.errors;
                        if (errors) {
                            toastr.error('تاكد من البيانات');

                            // // عرض الأخطاء لكل حقل
                            // if (errors.phone) {
                            //     $('.error-phone').text(errors.phone[0]);
                            // }
                            // if (errors.name) {
                            //     $('.error-name').text(errors.name[0]);
                            // }
                        }
                    }
                });
            });
            // ✅ عند الضغط على checkbox حالة السداد
            $(document).on('change', '.sale-status-checkbox', function() {
                const saleId = $(this).data('id');

                // في حال المستخدم فعّل التشيك (دفع)
                if ($(this).is(':checked')) {
                    $.ajax({
                        url: "{{ route('user.pay.sale', ':id') }}".replace(':id', saleId),
                        method: 'POST',
                        data: {
                            _token: "{{ csrf_token() }}",
                        },
                        success: function(response) {
                            toastr.success(response.notification || 'تم السداد بنجاح');
                            $('.order-list-table').DataTable().ajax.reload(null, false);
                        },
                        error: function() {
                            toastr.error('حدث خطأ أثناء عملية السداد.');
                            $('.order-list-table').DataTable().ajax.reload(null, false);
                        }
                    });
                } else {
                    // في حال ألغى التشيك (نادرًا ما تحتاجها لكن نحافظ على الاتساق)
                    toastr.info('تم إلغاء تحديد السداد — لم يتم تغيير البيانات.');
                }
            });
        </script>
    @endpush
